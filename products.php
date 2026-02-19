<?php
require "database.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; 
    $_SESSION['name'] = 'Guest';
}

$imageMap = [
    1 => "Asus ROG.jpg",
    2 => "Asus VivoBook.jpg",
    3 => "Lenovo.jpg",
    4 => "MacBook Air M3.jpg",
    5 => "Xiaomi Book pro 16.jpg",
    6 => "iphone 17pro Max.jpg",
    7 => "OPPO Reno13pro.jpg",
    8 => "Redmi Note 13pro.jpg",
    9 => "Samsung Galaxy S25 Ultra.jpg",
    10 => "Vivo V40.jpg",
    11 => "JBL.jpg",
    12 => "keyboard.jpg",
    13 => "jbl headphone.jpg",
    14 => "Red LED Gaming Mouse.jpg",
    15 => "TWS F9-5.jpg",
    16 => "CD.jpg",
    17 => "HDD.jpg",
    18 => "SSD.jpg",
    19 => "Wansenda.jpg"
];

$imageFolder = "images/"; 

$result = $conn->query("SELECT * FROM products");

if (!$result) {
    die("Query failed: " . $conn->error);
}


while ($row = $result->fetch_assoc()) {
    $id = $row['product_id'];             
    $name = $row['product_name'];        
    $price = $row['price'];
    $description = $row['description'];

    $imageUrl = $imageFolder . rawurlencode($imageMap[$id]);

    echo "<div style='margin-bottom:30px;'>";
    echo "<img src='$imageUrl' alt='$name' width='150'><br>";
    echo "<strong>ID:</strong> $id<br>";
    echo "<strong>Name:</strong> $name<br>";
    echo "<strong>Price:</strong> $price<br>";
    echo "<strong>Description:</strong> $description<br>";
    echo "</div>";
}
?>
