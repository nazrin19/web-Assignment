<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    die("User not logged in.");
}

if (!isset($_GET["id"])) {
    die("Product ID missing.");
}

$user_id = $_SESSION["user_id"];
$product_id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: cart.php");
exit();
?>
