<?php
// Start the session to get any session messages
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link rel="stylesheet" href="itemoperate.css">
    <style>
        .alert {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }
        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <span>AL-ABDULLATIF INDUSTRIAL INVESTMENT CO.</span>
        <div>
            <a href="homepage.php">Home</a>
            <a href="homepage.php#boxes">Manage Item</a>
            <a href="stockstatus.php">Stock Status</a>
            <a href="homepage.php#stock-status-card2">Report Analysis</a>
            <a href="login.php">Log Out</a>
        </div>
    </div>

    <center>
        <div class="container">
            <h1>ISSUE ITEM</h1>
            
            <!-- Item search form with only Item Code -->
            <form id="item-form" method="post" action="issue.php">
                Item Code: <input type="text" id="item-code" name="item_code" required> &nbsp;&nbsp;
                <button type="submit" name="search_item">Search Item</button>
            </form><br>

            <!-- Display the message if set in session -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo (strpos($_SESSION['message'], 'Error') !== false) ? 'danger' : 'success'; ?>">
                    <?php echo $_SESSION['message']; ?>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <!-- If item details are found, show the issue form -->
            <?php if (isset($_SESSION['item_details'])): ?>
                <form id="issue-form" method="post" action="issue.php">
                    <input type="hidden" name="item_code" value="<?php echo htmlspecialchars($_SESSION['item_details']['item-code']); ?>">
                    <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($_SESSION['item_details']['item-name']); ?>">
                    <input type="hidden" name="unit" value="<?php echo htmlspecialchars($_SESSION['item_details']['unit']); ?>">

                    Quantity Requested: <input type="number" id="quantity-req" name="quantity_req" required> &nbsp;
                    Quantity Issued: <input type="number" id="quantity-issued" name="quantity_issued" required> &nbsp;
                    Issue Date: <input type="date" id="issue-date" name="issue_date" required> &nbsp;
                    <button type="submit" name="submit_issue">Issue Item</button>
                </form>
            <?php endif; ?>

            <br>

            <!-- Table to display issued item transactions -->
            <div class="tablestyle">
                <table id="inventory-table">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>Item Code</th>
                            <th>Item Name</th>
                            <th>Quantity Requested</th>
                            <th>Quantity Issued</th>
                            <th>Unit</th>
                            <th>Issue Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch and display data from the issue_item table
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "aiic";

                        $conn = new mysqli($servername, $username, $password, $dbname);

                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        // Fetch data from the issue_item table
                        $sql = "SELECT * FROM issue_item";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            $sr_no = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$sr_no}</td>
                                    <td>{$row['item-code']}</td>
                                    <td>{$row['item-name']}</td>
                                    <td>{$row['quantity-req']}</td>
                                    <td>{$row['quantity-issued']}</td>
                                    <td>{$row['unit']}</td>
                                    <td>{$row['issue-date']}</td>
                                </tr>";
                                $sr_no++;
                            }
                        } else {
                            echo "<tr><td colspan='7'>No issued items found.</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </center>
</body>
</html>
