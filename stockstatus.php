<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link rel="stylesheet" href="itemoperate.css">
</head>
<body>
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
    <div class="container">
        <br>
        <h1 style="color:chocolate;"><center>STOCK STATUS</center></h1>
        <form id="stockstatus">
            <center>
                P.O#: <input type="text" id="po-number" name="po-number"> &nbsp;
                Item Code: <input type="text" id="item-code" name="item-code"> &nbsp;&nbsp;
                Part#: <input type="text" id="part" name="part"> &nbsp;&nbsp;
                <button type="button" onclick="fetchStock()">Search Item</button>
            </center>
        </form>
        <br>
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
                        <th>Status</th>
                        <th>Unit Price</th>
                        <th>Total Value</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Rows will be dynamically populated -->
                </tbody>
            </table>
        </div>
    </div>
    <script>
        let allItems = [];

        document.addEventListener('DOMContentLoaded', async () => {
            await fetchStock(); // Fetch all items initially
        });

        async function fetchStock() {
            const poNumber = document.getElementById("po-number").value;
            const itemCode = document.getElementById("item-code").value;
            const part = document.getElementById("part").value;

            try {
                // Fetch data from the backend
                const response = await fetch(`get_stock.php?po_number=${poNumber}&item_code=${itemCode}&part=${part}`);
                const data = await response.json();
                allItems = data; // Store fetched data
                displayItems(data);
            } catch (error) {
                console.error("Error fetching stock:", error);
                alert("An error occurred while fetching stock. Please try again.");
            }
        }

        function displayItems(items) {
            const tableBody = document.querySelector("#inventory-table tbody");
            tableBody.innerHTML = ""; // Clear previous results

            items.forEach((item, index) => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${item['po-number'] || 'N/A'}</td>
                    <td>${item['item-code'] || 'N/A'}</td>
                    <td>${item['location'] || 'N/A'}</td>
                    <td>${item['part'] || 'N/A'}</td>
                    <td>${item['item-name'] || 'N/A'}</td>
                    <td>${item['quantity'] || 0}</td>
                    <td>${item['unit'] || 'N/A'}</td>
                    <td>${item['machine-vendor'] || 'N/A'}</td>
                    <td>${item['supplier'] || 'N/A'}</td>
                    <td>${item['status'] || 'N/A'}</td>
                    <td>${item['unit-price'] || 0}</td>
                    <td>${(item['unit-price'] * item['quantity']).toFixed(2) || 0}</td>
                `;
                tableBody.appendChild(row);
            });
        }

        function filterItems() {
            const poNumber = document.getElementById("po-number").value.toLowerCase();
            const itemCode = document.getElementById("item-code").value.toLowerCase();
            const part = document.getElementById("part").value.toLowerCase();

            const filteredItems = allItems.filter(item => {
                return (poNumber ? item['po-number'].toLowerCase().includes(poNumber) : true) &&
                       (itemCode ? item['item-code'].toLowerCase().includes(itemCode) : true) &&
                       (part ? item['part'].toLowerCase().includes(part) : true);
            });

            displayItems(filteredItems);
        }
    </script>
</body>
</html>
