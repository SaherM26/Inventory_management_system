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
            <h1>RETURN ITEM</h1>
            
            <!-- Item search form -->
            <form id="item-form" method="post" action="process_return.php">
                P.O#: <input type="text" id="po-number" name="po_number" required> &nbsp;
                Item Code: <input type="text" id="item-code" name="item_code" required> &nbsp;&nbsp;
                Part#: <input type="text" id="part" name="part" required> &nbsp;&nbsp;
                <button type="submit">Search Item</button>
            </form><br>

            <!-- Display the message if set in session -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo (strpos($_SESSION['message'], 'Error') !== false) ? 'danger' : 'success'; ?>">
                    <?php echo $_SESSION['message']; ?>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <!-- If item details are found, show the return form -->
            <?php if (isset($_SESSION['item_details'])): ?>
                <form id="return-form" method="post" action="test.php">
                    <input type="hidden" name="po_number" value="<?php echo htmlspecialchars($_SESSION['item_details']['po-number']); ?>">
                    <input type="hidden" name="item_code" value="<?php echo htmlspecialchars($_SESSION['item_details']['item-code']); ?>">
                    <input type="hidden" name="part" value="<?php echo htmlspecialchars($_SESSION['item_details']['part']); ?>">
                    
                    Reason for returning the item: <input type="text" id="return-reason" name="returnitem" size="50" required> &nbsp;
                    Date of return: <input type="date" id="return-date" name="return_date" required> &nbsp;
                    <button type="submit">Return Item</button>
                </form>
            <?php endif; ?>

            <br>

            <!-- Table to display return item transactions -->
            <div class="tablestyle">
                <table id="inventory-table">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>P.O#</th>
                            <th>Item Code</th>
                            <th>Location</th>
                            <th>Part#</th>
                            <th>Item Description</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Machine Vendor</th>
                            <th>Supplier</th>
                            <th>Date of return</th>
                            <th>Reason for returning item</th>
                            <th>Unit Price</th>
                            <th>Total Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch and display data from the return_item table
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "aiic";

                        $conn = new mysqli($servername, $username, $password, $dbname);

                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        // Fetch data from the return_item table
                        $sql = "SELECT * FROM return_item";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            $sr_no = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$sr_no}</td>
                                    <td>{$row['po-number']}</td>
                                    <td>{$row['item-code']}</td>
                                    <td>{$row['location']}</td>
                                    <td>{$row['part']}</td>
                                    <td>{$row['item-name']}</td>
                                    <td>{$row['quantity']}</td>
                                    <td>{$row['unit']}</td>
                                    <td>{$row['machine-vendor']}</td>
                                    <td>{$row['supplier']}</td>
                                    <td>{$row['date-of-return']}</td>
                                    <td>{$row['reason-of-return']}</td>
                                    <td>{$row['unit-price']}</td>
                                    <td>" . number_format($row['total-price'], 2) . "</td>
                                </tr>";
                                $sr_no++;
                            }
                        } else {
                            echo "<tr><td colspan='14'>No return items found.</td></tr>";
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