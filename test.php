<?php
// Start the session to pass data between pages
session_start();

// Regenerate session ID to prevent session fixation attacks
session_regenerate_id(true);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aiic";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Error logging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Handle the form submission for item search
if (isset($_POST['po_number'], $_POST['item_code'], $_POST['part'])) {
    $po_number = trim($_POST['po_number']);
    $item_code = trim($_POST['item_code']);
    $part = trim($_POST['part']);

    // Input validation (basic)
    if (empty($po_number) || empty($item_code) || empty($part)) {
        $_SESSION['message'] = "All fields are required.";
        header("Location: returnitem.php");
        exit;
    }

    // Fetch item details
    $sql = "SELECT `po-number`, `item-code`, `location`, `part`, `item-name`, `quantity`, `unit`, `machine-vendor`, `supplier`, `unit-price` 
            FROM item_details WHERE `po-number` = ? AND `item-code` = ? AND `part` = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $po_number, $item_code, $part);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Item found
        $item_details = $result->fetch_assoc();
        $_SESSION['item_details'] = $item_details;
        $_SESSION['message'] = "Item found. Please enter the return details.";
    } else {
        // Item not found
        $_SESSION['message'] = "Item not found.";
    }
}

// Handle the return form submission
if (isset($_POST['returnitem'], $_POST['return_date'], $_POST['po_number'], $_POST['item_code'], $_POST['part'])) {
    $po_number = $_POST['po_number'];
    $item_code = $_POST['item_code'];
    $part = $_POST['part'];
    $return_reason = trim($_POST['returnitem']);
    $return_date = $_POST['return_date'];

    // Input validation (basic)
    if (empty($return_reason) || empty($return_date)) {
        $_SESSION['message'] = "Return reason and return date are required.";
        header("Location: returnitem.php");
        exit;
    }

    // Fetch item details for insertion
    $sql = "SELECT `po-number`, `item-code`, `location`, `part`, `item-name`, `quantity`, `unit`, `machine-vendor`, `supplier`, `unit-price` 
            FROM item_details WHERE `po-number` = ? AND `item-code` = ? AND `part` = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $po_number, $item_code, $part);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $item_details = $result->fetch_assoc();

        // Insert into the return_item table
        $insert_sql = "INSERT INTO return_item (`po-number`, `item-code`, `location`, `part`, `item-name`, `quantity`, `unit`, 
                        `machine-vendor`, `supplier`, `date-of-return`, `reason-of-return`, `unit-price`, `total-price`) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($insert_sql);
        $total_price = $item_details['unit-price'] * $item_details['quantity'];
        $stmt_insert->bind_param("sssssiissssdd", $po_number, $item_code, $item_details['location'], $part, 
            $item_details['item-name'], $item_details['quantity'], $item_details['unit'], $item_details['machine-vendor'], 
            $item_details['supplier'], $return_date, $return_reason, $item_details['unit-price'], $total_price);
        $stmt_insert->execute();

        // Delete the item from the item_details table
        $delete_sql = "DELETE FROM item_details WHERE `po-number` = ? AND `item-code` = ? AND `part` = ?";
        $stmt_delete = $conn->prepare($delete_sql);
        $stmt_delete->bind_param("sss", $po_number, $item_code, $part);
        $stmt_delete->execute();

        // Success message
        $_SESSION['message'] = "Item returned and removed from inventory.";

        // Prepare the table row for displaying
        $_SESSION['table_rows'] = "
        <tr>
            <td>1</td>
            <td>{$po_number}</td>
            <td>{$item_code}</td>
            <td>{$item_details['location']}</td>
            <td>{$part}</td>
            <td>{$item_details['item-name']}</td>
            <td>{$item_details['quantity']}</td>
            <td>{$item_details['unit']}</td>
            <td>{$item_details['machine-vendor']}</td>
            <td>{$item_details['supplier']}</td>
            <td>{$return_date}</td>
            <td>{$return_reason}</td>
            <td>{$item_details['unit-price']}</td>
            <td>" . number_format($total_price, 2) . "</td>
        </tr>";
    } else {
        $_SESSION['message'] = "Error occurred while processing the return.";
    }
}

$conn->close();

// Redirect back to the returnitem.php page
header("Location: returnitem.php");
exit;
?>
