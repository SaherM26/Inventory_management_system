<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link rel="stylesheet" href="itemoperate.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script> <!-- Chart.js -->
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <span>AL-ABDULLATIF INDUSTRIAL INVESTMENT CO.</span>
        <div>
            <a href="homepage.php">Home</a>
            <a href="homepage.php#boxes">Manage Item</a>
            <a href="stockstatus">Stock Status</a>
            <a href="homepage.php#stock-status-card2">Report Analysis</a>
            <a href="login.php">Log Out</a>
        </div>
    </div>

    <center>
        <div class="container">
            <h1 style="color:chocolate;"> REPORT ANALYSIS</h1>

            <div class="box-container">
                <div class="row">
                    <?php include 'reportbck.php'; ?> <!-- Include Data -->
                </div>
            </div>

            <br>

            <!-- Chart Canvas -->
            <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var xValues = ["Total Items", "Issued Items", "Returned Items", "Items in Stock"];
                    var yValues = [totalItems, issuedItems, returnedItems, inStockItems];
                    var barColors = ["red", "green", "blue", "orange"];

                    new Chart("myChart", {
                        type: "bar",
                        data: {
                            labels: xValues,
                            datasets: [{
                                backgroundColor: barColors,
                                data: yValues
                            }]
                        },
                        options: {
                            legend: { display: false },
                            title: {
                                display: true,
                                text: "Inventory Report Analysis"
                            }
                        }
                    });
                });
            </script>
        </div>
    </center>
</body>
</html>
