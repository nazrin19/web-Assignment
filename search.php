<?php
$search = isset($_GET['search']) ? $_GET['search'] : "";

$sql = "SELECT * FROM products WHERE Name LIKE ?";
$stmt = $conn->prepare($sql);
$likeSearch = "%$search%";
$stmt->bind_param("s", $likeSearch);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='product'>";
        echo "<h3>" . htmlspecialchars($row['product_name']) . "</h3>";
        echo "<p>Price: $" . number_format($row['price'], 2) . "</p>";
        echo "</div>";
    }
} else {
    echo "<p>No products found.</p>";
}

$stmt->close();
?>