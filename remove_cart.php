<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: loginpage.html");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: cartpage.php");
    exit();
}

$user_id    = $_SESSION["user_id"];
$product_id = intval($_GET["id"]);

$stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: cartpage.php");
exit();
?>
