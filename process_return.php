<?php
session_start();
// Include database connection
require 'db.php'; 

$error = ""; // Initialize error message

// Handle Item Search
if (isset($_POST['po_number'], $_POST['item_code'], $_POST['part'])) {
    $po_number = trim($_POST['po_number']);
    $item_code = trim($_POST['item_code']);
    $part = trim($_POST['part']);

    $stmt = $conn->prepare("SELECT * FROM item_details WHERE `po-number`=? AND `item-code`=? AND `part`=?");
    $stmt->bind_param("sss", $po_number, $item_code, $part);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['item_details'] = $result->fetch_assoc();
        $_SESSION['message'] = "Item found. Enter return details.";
    } else {
        $_SESSION['message'] = "Item not found.";
    }
}

// Handle Item Return
if (isset($_POST['returnitem'], $_POST['return_date'])) {
    $item = $_SESSION['item_details'];
    $return_reason = trim($_POST['returnitem']);
    $return_date = $_POST['return_date'];

    // Insert into return_item
    $stmt = $conn->prepare("INSERT INTO return_item (`po-number`, `item-code`, `location`, `part`, `item-name`, `quantity`, `unit`, `machine-vendor`, `supplier`, `date-of-return`, `reason-of-return`, `unit-price`, `total-price`) 
                           VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $total_price = $item['unit-price'] * $item['quantity'];
    $stmt->bind_param("sssssisssssdd", 
        $item['po-number'], 
        $item['item-code'],
        $item['location'],
        $item['part'],
        $item['item-name'],
        $item['quantity'],
        $item['unit'],
        $item['machine-vendor'],
        $item['supplier'],
        $return_date,
        $return_reason,
        $item['unit-price'],
        $total_price
    );
    $stmt->execute();

    // Delete from item_details
    $stmt = $conn->prepare("DELETE FROM item_details WHERE `po-number`=? AND `item-code`=? AND `part`=?");
    $stmt->bind_param("sss", $item['po-number'], $item['item-code'], $item['part']);
    $stmt->execute();

    $_SESSION['message'] = "Item returned successfully!";
    unset($_SESSION['item_details']);
}

header("Location: returnitem.php");
exit;
?>