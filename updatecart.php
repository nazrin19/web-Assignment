<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: loginpage.html");
    exit();
}

$user_id    = $_SESSION["user_id"];
$product_id = isset($_GET["product_id"]) ? intval($_GET["product_id"]) : 0;
$action     = isset($_GET["action"]) ? $_GET["action"] : '';

if (!$product_id || !in_array($action, ["increase", "decrease"])) {
    header("Location: cartpage.php");
    exit();
}

if ($action === "increase") {
    $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $stmt->close();

} elseif ($action === "decrease") {
    // Get current quantity
    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row    = $result->fetch_assoc();
    $stmt->close();

    if ($row && $row["quantity"] > 1) {
        // Decrease by 1
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity - 1 WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Quantity is 1 — remove item completely
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();
header("Location: cartpage.php");
exit();
?>