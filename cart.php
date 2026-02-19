<?php
require "database.php";

$search = isset($_GET['search']) ? $_GET['search'] : "";

$sql = "SELECT * FROM products WHERE product_name LIKE ?";
$stmt = $conn->prepare($sql);
$likeSearch = "%$search%";
$stmt->bind_param("s", $likeSearch);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "product_name: " . htmlspecialchars($row['product_name']) . "<br>";
        echo "price: Rs. " . number_format($row['price'], 2) . "<br>";
        echo "description: " . htmlspecialchars($row['description']) . "<br>";
        echo "--------------------<br>";
    }
} else {
    echo "No products found.";
}

$stmt->close();
$conn->close();
?>
