<?php
include("config.php");

// Get raw POST data
$raw = file_get_contents("php://input");
$order = json_decode($raw, true);

if(!$order){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid JSON"]);
    exit;
}

// Sanitize input
$name = mysqli_real_escape_string($conn, $order['name']);
$address = mysqli_real_escape_string($conn, $order['address']);
$phone = mysqli_real_escape_string($conn, $order['phone']);
$items = mysqli_real_escape_string($conn, json_encode($order['items']));
$total = floatval($order['total']);

// Insert into database
$sql = "INSERT INTO orders (name, address, phone, items, total) 
        VALUES ('$name', '$address', '$phone', '$items', $total)";

if(mysqli_query($conn, $sql)){
    echo json_encode(["status" => "success", "message" => "Order created"]);
}else{
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>
