<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: loginpage.html");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM cart WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $product_id = $row['product_id'];
    $quantity = $row['quantity'];

    $update = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id=?");
    $update->bind_param("ii", $quantity, $product_id);
    $update->execute();
}

$conn->query("DELETE FROM cart WHERE user_id = $user_id");

header("Location: checkout.html");
exit();
?>