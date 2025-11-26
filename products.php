<?php
require_once __DIR__ . '/../config.php';


header('Content-Type: application/json; charset=utf-8');


$sql = "SELECT id, name, price, image, category FROM products";
$result = $conn->query($sql);


$products = [];
if ($result) {
while ($row = $result->fetch_assoc()) {
$products[] = $row;
}
}


echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);