<?php
session_start();
require "database.php";

$user_id = $_SESSION["user_id"];
$product_id = $_GET["product_id"];
$quantity = 1;

$sql = "SELECT * FROM cart WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {

    $product_id = $row['product_id'];
    $quantity = $row['quantity'];

    $update = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id=?");
    $update->bind_param("ii", $quantity, $product_id);
    $update->execute();
}

$conn->query("DELETE FROM cart WHERE user_id = $user_id");

echo "Checkout Successful!";
?>
