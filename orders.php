<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    die("User not logged in.");
}

$user_id = $_SESSION["user_id"];

$conn->begin_transaction();

try {

    $sql = "SELECT c.product_id, c.quantity, p.price, p.stock
            FROM cart c
            JOIN products p ON c.product_id = p.product_id
            WHERE c.user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $total = 0;
    $items = [];

    while ($row = $result->fetch_assoc()) {

        if ($row["quantity"] > $row["stock"]) {
            throw new Exception("Not enough stock for product ID " . $row["product_id"]);
        }

        $total += $row["price"] * $row["quantity"];
        $items[] = $row;
    }
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();

    $order_id = $stmt->insert_id;

    foreach ($items as $item) {

        $stmt = $conn->prepare("INSERT INTO order_iteams (order_id, product_id, quantity, price)
                                VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item["product_id"], $item["quantity"], $item["price"]);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
        $stmt->bind_param("ii", $item["quantity"], $item["product_id"]);
        $stmt->execute();
    }

    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $conn->commit();

    echo "Order placed successfully!";

} catch (Exception $e) {

    $conn->rollback();
    echo "Order failed: " . $e->getMessage();
}

$conn->close();
?>
