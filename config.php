<?php
$host = "localhost";
$user = "root";       // default in XAMPP
$pass = "";           // default is empty
$db   = "shopping_bd";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
