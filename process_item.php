<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
require 'db.php'; 

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required fields are empty
    if (empty($_POST['item-code']) || empty($_POST['item-name']) || empty($_POST['quantity'])) {
        echo "<script>
                alert('Form is empty!!!!');
                window.history.back();
              </script>";
        exit();
    }
    
    // Collect form data and allow null for optional fields
    $po_number = $_POST['po-number'] ?? null;
    $item_code = $_POST['item-code'] ?? null;
    $location = $_POST['location'] ?? null;
    $part = $_POST['part'] ?? null;
    $item_name = $_POST['item-name'] ?? null;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : null;
    $unit = $_POST['unit'] ?? null;
    $machine_vendor = $_POST['machine-vendor'] ?? null;
    $supplier = $_POST['supplier'] ?? null;
    $purchase_order_no = $_POST['purchase-order-no'] ?? null;
    
    // Handle empty date fields properly
    $po_request_date = !empty($_POST['po-request-date']) ? $_POST['po-request-date'] : null;
    $po_confirm_date = !empty($_POST['po-confirm-date']) ? $_POST['po-confirm-date'] : null;
    $expected_delivery = !empty($_POST['expected-delivery']) ? $_POST['expected-delivery'] : null;
    $received_date = !empty($_POST['received-date']) ? $_POST['received-date'] : null;
    
    $delivery_time = $_POST['delivery-time'] ?? null;
    $days = $_POST['days'] ?? null;
    $status = $_POST['status'] ?? null;
    $unit_price = isset($_POST['unit-price']) && is_numeric($_POST['unit-price']) ? (float)$_POST['unit-price'] : null;

    // Calculate total price if quantity and unit price are not null
    $total_price = ($quantity !== null && $unit_price !== null) ? $quantity * $unit_price : null;

    // Check for duplicate item code
    $check_duplicate_sql = "SELECT * FROM item_details WHERE `item-code` = ?";
    $check_duplicate_stmt = $conn->prepare($check_duplicate_sql);
    $check_duplicate_stmt->bind_param('s', $item_code);
    $check_duplicate_stmt->execute();
    $duplicate_result = $check_duplicate_stmt->get_result();
    
    if ($duplicate_result->num_rows > 0 && $_POST['action'] == 'add') {
        echo "<script>
                alert('Item already exists!!!!');
                window.history.back();
              </script>";
        exit();
    }

    // Check which button was clicked
    if ($_POST['action'] == 'add') {
        // Insert new item (Add Item)
        $sql = "INSERT INTO item_details 
                (`po-number`, `item-code`, `location`, `part`, `item-name`, `quantity`, `unit`, `machine-vendor`, `supplier`, 
                 `purchase-order-no`, `po-request-date`, `po-confirm-date`, `delivery-time`, `days`, `expected-delivery`, 
                 `received-date`, `status`, `unit-price`, `total-price`)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssssssssssssssssd', $po_number, $item_code, $location, $part, $item_name, $quantity, $unit, 
                           $machine_vendor, $supplier, $purchase_order_no, $po_request_date, $po_confirm_date, $delivery_time, 
                           $days, $expected_delivery, $received_date, $status, $unit_price, $total_price);

        if ($stmt->execute()) {
            echo "<script>
                    alert('New item added successfully!!!!');
                    window.location.href = 'additem.php';
                  </script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        
        $stmt->close();
    }

    if ($_POST['action'] == 'edit') {
        // Check if item exists before updating
        $check_sql = "SELECT * FROM item_details WHERE `item-code` = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param('s', $item_code);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows == 0) {
            echo "<script>
                    alert('The item does not exist!!!!');
                    window.history.back();
                  </script>";
            exit();
        }
        
        // Update existing item (Edit Item)
        $sql = "UPDATE item_details 
                SET `po-number` = ?, `location` = ?, `part` = ?, `item-name` = ?, `quantity` = ?, `unit` = ?, `machine-vendor` = ?, 
                    `supplier` = ?, `purchase-order-no` = ?, `po-request-date` = ?, `po-confirm-date` = ?, `delivery-time` = ?, 
                    `days` = ?, `expected-delivery` = ?, `received-date` = ?, `status` = ?, `unit-price` = ?, `total-price` = ?
                WHERE `item-code` = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssssssssssssssssds', $po_number, $location, $part, $item_name, $quantity, $unit, $machine_vendor, 
                           $supplier, $purchase_order_no, $po_request_date, $po_confirm_date, $delivery_time, $days, 
                           $expected_delivery, $received_date, $status, $unit_price, $total_price, $item_code);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Item updated successfully!!!!');
                    window.location.href = 'additem.php';
                  </script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        
        $stmt->close();
    }
}

$conn->close();
?>
