<?php
// Include database connection
include 'db.php';

// Initialize counts
$totalItems = 0;
$issuedItems = 0;
$returnedItems = 0;
$inStockItems = 0;

// Fetch Issued Items from 'issue_item' (column: 'quantity-issued')
$sqlIssued = "SELECT SUM(`quantity-issued`) AS total_issued FROM issue_item";
$resultIssued = $conn->query($sqlIssued);
$issuedItems = ($resultIssued && $resultIssued->num_rows > 0) ? (int)$resultIssued->fetch_assoc()['total_issued'] : 0;

// Fetch Returned Items from 'return_item' (column: 'quantity')
$sqlReturned = "SELECT SUM(`quantity`) AS total_returned FROM return_item";
$resultReturned = $conn->query($sqlReturned);
$returnedItems = ($resultReturned && $resultReturned->num_rows > 0) ? (int)$resultReturned->fetch_assoc()['total_returned'] : 0;

// Fetch In-Stock Items from 'item_details' (column: 'quantity')
$sqlStock = "SELECT SUM(`quantity`) AS total_stock FROM item_details";
$resultStock = $conn->query($sqlStock);
$inStockItems = ($resultStock && $resultStock->num_rows > 0) ? (int)$resultStock->fetch_assoc()['total_stock'] : 0;

// Calculate Total Items
$totalItems = $issuedItems + $returnedItems + $inStockItems;

// Close database connection
$conn->close();
?>

<!-- Displaying Data in HTML -->
<div class="col-md-2 summary-card">
    <h5>Total Items</h5>
    <div id="total-items"><?php echo $totalItems; ?></div>
</div>
<div class="col-md-2 summary-card">
    <h5>Issued Items</h5>
    <div id="issued-items"><?php echo $issuedItems; ?></div>
</div>
<div class="col-md-2 summary-card">
    <h5>Returned Items</h5>
    <div id="returned-items"><?php echo $returnedItems; ?></div>
</div>
<div class="col-md-2 summary-card">
    <h5>Items in Stock</h5>
    <div id="items-in-stock"><?php echo $inStockItems; ?></div>
</div>

<!-- JavaScript Variables for Chart -->
<script>
    var totalItems = <?php echo $totalItems; ?>;
    var issuedItems = <?php echo $issuedItems; ?>;
    var returnedItems = <?php echo $returnedItems; ?>;
    var inStockItems = <?php echo $inStockItems; ?>;
</script>
