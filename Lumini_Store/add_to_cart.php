<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: loginpage.html");
    exit();
}

if (!isset($_GET["product_id"])) {
    die("Product ID missing.");
}

$user_id = $_SESSION["user_id"];
$product_id = $_GET["product_id"];
$quantity = 1;

$check = $conn->prepare("SELECT quantity FROM cart WHERE user_id=? AND product_id=?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id=? AND product_id=?");
    $update->bind_param("ii", $user_id, $product_id);
    $update->execute();
    $update->close();
} else {
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $user_id, $product_id, $quantity);
    $stmt->execute();
    $stmt->close();
}

$check->close();
$conn->close();

header("Location: cartpage.php");
exit();
?>