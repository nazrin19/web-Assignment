<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    die("Error: You must be logged in to checkout.");
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT product_id, quantity FROM cart WHERE user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();


$update = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id=?");

while($row = $result->fetch_assoc()) {
    $p_id = $row['product_id'];
    $qty = $row['quantity'];


    $update->bind_param("ii", $qty, $p_id);
    $update->execute();
}

$delete = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
$delete->bind_param("i", $user_id);
$delete->execute();

echo "Checkout Successful! Your stock has been updated.";

$update->close();
$delete->close();
$conn->close();
?>