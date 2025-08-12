<?php
// Start session to store messages and item details
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include database connection
require 'db.php';

$error = ""; // Initialize error message

// Search based on Item Code
if (isset($_POST['search_item'])) {
    $item_code = $conn->real_escape_string($_POST['item_code']);

    // Query the item_details table for the given Item Code
    $sql = "SELECT * FROM item_details WHERE `item-code` = '$item_code'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Save the item details in session to pre-fill the form
        $_SESSION['item_details'] = $result->fetch_assoc();
        $_SESSION['message'] = "Item found successfully!";
    } else {
        $_SESSION['message'] = "Item not found!";
    }

    // Redirect back to the issue_item page to show item details
    header("Location: issueitem.php");
    exit();
}

// Handle item issuing
if (isset($_POST['submit_issue'])) {
    // Retrieve posted values and escape them for security
    $item_code       = $conn->real_escape_string($_POST['item_code']);
    $quantity_requested = $conn->real_escape_string($_POST['quantity_req']); 
    $quantity_issued = $conn->real_escape_string($_POST['quantity_issued']);
    $issue_date      = $conn->real_escape_string($_POST['issue_date']);

    // Fetch the existing item details from the session
    if (isset($_SESSION['item_details'])) {
        $item_name = $_SESSION['item_details']['item-name'];
        $unit      = $_SESSION['item_details']['unit'];
    } else {
        $_SESSION['message'] = "Error: Item details not found!";
        header("Location: issueitem.php");
        exit();
    }

    // Check available stock
    $check_stock_sql = "SELECT quantity FROM item_details WHERE `item-code` = '$item_code'";
    $stock_result = $conn->query($check_stock_sql);
    $stock_row = $stock_result->fetch_assoc();

    if (!$stock_row || $stock_row['quantity'] < $quantity_issued) {
        $_SESSION['message'] = "Error: Insufficient stock!";
        header("Location: issueitem.php");
        exit();
    }

    // Insert the issued item into the issue_item table (with quantity requested)
    $sql = "INSERT INTO issue_item (`item-code`, `item-name`, `unit`, `quantity-req`, `quantity-issued`, `issue-date`)
            VALUES ('$item_code', '$item_name', '$unit', '$quantity_requested', '$quantity_issued', '$issue_date')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Item issued successfully!";

        // Update the item quantity in the item_details table
        $update_sql = "UPDATE item_details 
                       SET quantity = quantity - $quantity_issued 
                       WHERE `item-code` = '$item_code'";

        if ($conn->query($update_sql) === TRUE) {
            // If quantity becomes zero, delete the item from item_details table
            $check_sql = "SELECT quantity FROM item_details WHERE `item-code` = '$item_code'";
            $check_result = $conn->query($check_sql);
            $row = $check_result->fetch_assoc();

            if ($row['quantity'] <= 0) {
                $delete_sql = "DELETE FROM item_details WHERE `item-code` = '$item_code'";
                $conn->query($delete_sql);
            }
        } else {
            $_SESSION['message'] = "Error updating item quantity: " . $conn->error;
        }
    } else {
        $_SESSION['message'] = "Error: " . $conn->error;
    }

    // Clear the item details from session after issuing
    unset($_SESSION['item_details']);
    header("Location: issueitem.php");
    exit();
}

// Fetch issued items from the database for display
$issued_items_sql = "SELECT * FROM issue_item ORDER BY `issue-date` DESC";
$issued_items_result = $conn->query($issued_items_sql);
?>
