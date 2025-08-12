<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link rel="stylesheet" href="additemcss.css">
</head>
<body>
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
            <h1>ADD / EDIT ITEM</h1>
            <form id="item-form" action="process_item.php" method="POST">    
                <label for="po-number">P.O#:</label>
                <input type="text" id="po-number" name="po-number">
                
                <label for="item-code">Item Code:</label>
                <input type="text" id="item-code" name="item-code">
                
                <label for="location">Location:</label>
                <input type="text" id="location" name="location">
                
                <label for="part">Part#:</label>
                <input type="text" id="part" name="part">
                
                <label for="item-name">Item Description:</label>
                <input type="text" id="item-name" name="item-name">
                
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="0">
                
                <label for="unit">Unit:</label>
                <input type="text" id="unit" name="unit">
                
                <label for="machine-vendor">Machine Vendor:</label>
                <input type="text" id="machine-vendor" name="machine-vendor">
                
                <label for="supplier">Supplier:</label>
                <input type="text" id="supplier" name="supplier">
                
                <label for="purchase-order-no">Purchase Department order number:</label>
                <input type="text" id="purchase-order-no" name="purchase-order-no">
                
                <label for="po-request-date">P.O Request Date:</label>
                <input type="date" id="po-request-date" name="po-request-date">
                
                <label for="po-confirm-date">P.O Confirm Date:</label>
                <input type="date" id="po-confirm-date" name="po-confirm-date">
                
                <label for="delivery-time">Delivery Time (weeks):</label>
                <input type="text" id="delivery-time" name="delivery-time">
                
                <label for="days">Days:</label>
                <input type="text" id="days" name="days">
                
                <label for="expected-delivery">Expected Delivery (date):</label>
                <input type="date" id="expected-delivery" name="expected-delivery">
                
                <label for="received-date">Received Date:</label>
                <input type="date" id="received-date" name="received-date">
                
                <label for="status">Status:</label>
                <input type="text" id="status" name="status">
                
                <label for="unit-price">Unit Price:</label>
                <input type="decimal" id="unit-price" name="unit-price" >
            </form>
        </div>

        <!-- Buttons outside container -->
        <div class="form-buttons">
            <button type="submit" form="item-form" name="action" value="add">Add Item</button>
            <button type="submit" form="item-form" name="action" value="edit">Edit Item</button>
            <button type="button" onclick="showAllItems()">Show All Items</button>
        </div>
    </center>

    <!-- Custom Popup -->
    <div id="custom-popup" class="popup">
        <div class="popup-content">
            <p id="popup-message"></p>
        </div>
    </div>

    <script>
        function showPopupMessage(message) {
            document.getElementById('popup-message').innerText = message;
            document.getElementById('custom-popup').style.display = 'block';
            setTimeout(() => {
                document.getElementById('custom-popup').style.display = 'none';
                window.location.href = 'additem.php'; // Redirect to additem.php
            }, 3000); // Display message for 3 seconds
            document.getElementById('item-form').reset();
        }

        // JavaScript function for "Show All Items" button
        function showAllItems() {
            window.location.href = "stockstatus.php"; // Replace with your actual URL
        }
    </script>
</body>
</html>
