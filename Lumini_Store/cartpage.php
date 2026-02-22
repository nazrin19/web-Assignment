<?php
session_start();
require "database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: loginpage.html");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT c.cart_id, c.quantity, p.product_name, p.price, p.product_id
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart - Lumini Store</title>
    <link rel="stylesheet" href="cartpage.css"/>
    <style>
        body { background: #0a0a0a; color: #f0f0f0; font-family: 'Syne', sans-serif; padding: 2rem; }
        h1 { color: #4ade80; margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; border-bottom: 1px solid rgba(255,255,255,0.07); text-align: left; }
        th { color: #4ade80; }
        .total { color: #4ade80; font-size: 1.2rem; margin-top: 1rem; }
        .btn-remove { background: transparent; border: 1px solid red; color: red; padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; }
        .btn-checkout { background: #4ade80; color: #000; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 700; cursor: pointer; margin-top: 1.5rem; font-size: 1rem; }
        .btn-checkout:hover { background: #6ee7a0; }
        .empty { color: #888; font-size: 1.1rem; margin-top: 2rem; }
    </style>
</head>
<body>

<h1>🛒 Your Cart</h1>

<?php if ($result->num_rows > 0): ?>
<table>
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Remove</th>
    </tr>
    <?php
    $total = 0;
    while ($row = $result->fetch_assoc()):
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
    ?>
    <tr>
        <td><?= htmlspecialchars($row['product_name']) ?></td>
        <td>RS. <?= number_format($row['price'], 2) ?></td>
        <td><?= $row['quantity'] ?></td>
        <td>RS. <?= number_format($subtotal, 2) ?></td>
        <td><a href="remove_cart.php?id=<?= $row['product_id'] ?>"><button class="btn-remove">Remove</button></a></td>
    </tr>
    <?php endwhile; ?>
</table>

<p class="total">Total: RS. <?= number_format($total, 2) ?></p>
<a href="orders.php"><button class="btn-checkout">Proceed to Checkout</button></a>

<?php else: ?>
    <p class="empty">Your cart is empty! <a href="Homepage.html" style="color:#4ade80">Continue Shopping</a></p>
<?php endif; ?>

</body>
</html>
<?php $conn->close(); ?>