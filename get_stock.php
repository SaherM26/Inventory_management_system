<?php
// get_stock.php

// Enable error reporting for debugging purposes during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection settings
$servername = "localhost";
$username = "root";
$password = ""; // Replace with your database password
$dbname = "aiic"; // Replace with your database name

// Establish a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Retrieve query parameters
$po_number = isset($_GET['po_number']) ? trim($_GET['po_number']) : '';
$item_code = isset($_GET['item_code']) ? trim($_GET['item_code']) : '';
$part = isset($_GET['part']) ? trim($_GET['part']) : '';

// Prepare the SQL query with parameterized statements to prevent SQL injection
$sql = "SELECT * FROM item_details WHERE 1=1";
$params = [];
$types = '';

if (!empty($po_number)) {
    $sql .= " AND `po-number` LIKE ?";
    $params[] = "%$po_number%";
    $types .= 's';
}

if (!empty($item_code)) {
    $sql .= " AND `item-code` LIKE ?";
    $params[] = "%$item_code%";
    $types .= 's';
}

if (!empty($part)) {
    $sql .= " AND `part` LIKE ?";
    $params[] = "%$part%";
    $types .= 's';
}

// Prepare and execute the statement
$stmt = $conn->prepare($sql);

if ($types) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Fetch results and return as JSON
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

// Return the data as a JSON response
header('Content-Type: application/json');
echo json_encode($items);

// Close the statement and connection
$stmt->close();
$conn->close();
?>
