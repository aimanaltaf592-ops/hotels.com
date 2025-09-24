<?php
ini_set('display_errors', 1); error_reporting(E_ALL);
require_once 'config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$result = $conn->query("SELECT * FROM cars ORDER BY id DESC");

echo "<h1>Available Cars</h1>";
while ($car = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>
        <img src='{$car['image_url']}' width='200'><br>
        <strong>{$car['brand']} {$car['model']}</strong><br>
        Fuel: {$car['fuel_type']}<br>
        Type: {$car['car_type']}<br>
        Price: <b>{$car['price_per_day']} PKR/day</b><br>
        <a href='book.php?car_id={$car['id']}'>Book Now</a>
    </div>";
}
?>
