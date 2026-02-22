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
        WHERE c.user_id = ?
        ORDER BY c.cart_id ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $row['subtotal'] = $subtotal;
    $items[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart — Lumini Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0a; --sur: #111; --card: #141414;
            --green: #4ade80; --gdim: rgba(74,222,128,0.1); --gglow: rgba(74,222,128,0.25);
            --bdr: rgba(255,255,255,0.07); --bdrh: rgba(74,222,128,0.35);
            --txt: #f0f0f0; --mut: #888; --red: #f87171;
            --ff: 'Syne', sans-serif; --fm: 'Space Mono', monospace;
            --r: 8px; --rm: 14px; --tr: 0.25s ease;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg); color: var(--txt); font-family: var(--ff); min-height: 100vh; }
        a { text-decoration: none; color: inherit; }

        /* NAV */
        nav {
            background: rgba(10,10,10,0.95); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--bdr); padding: 0 2rem; height: 64px;
            display: flex; align-items: center; gap: 1rem; position: sticky; top: 0; z-index: 100;
        }
        .logo { display: flex; align-items: center; gap: 0.6rem; font-weight: 800; font-size: 1rem; }
        .logo-icon { width: 32px; height: 32px; background: var(--green); color: #000; border-radius: var(--r); display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .nav-back { margin-left: auto; padding: 0.45rem 1rem; border: 1px solid var(--bdr); border-radius: var(--r); font-size: 0.85rem; color: var(--mut); transition: var(--tr); }
        .nav-back:hover { border-color: var(--green); color: var(--green); }

        /* MAIN */
        .container { max-width: 1000px; margin: 0 auto; padding: 3rem 2rem; }
        h1 { font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem; }
        .sub { color: var(--mut); font-size: 0.9rem; margin-bottom: 2.5rem; }

        /* ERROR */
        .error-banner { background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.3); color: var(--red); border-radius: var(--r); padding: 0.85rem 1.25rem; margin-bottom: 1.5rem; font-size: 0.9rem; }

        /* CART LAYOUT */
        .cart-layout { display: grid; grid-template-columns: 1fr 320px; gap: 2rem; align-items: start; }

        /* ITEMS */
        .cart-items { display: flex; flex-direction: column; gap: 1rem; }
        .cart-item {
            background: var(--card); border: 1px solid var(--bdr); border-radius: var(--rm);
            padding: 1.25rem; display: flex; gap: 1.25rem; align-items: center;
            transition: var(--tr);
        }
        .cart-item:hover { border-color: var(--bdrh); }
        .item-img { width: 80px; height: 80px; background: var(--sur); border-radius: var(--r); object-fit: cover; flex-shrink: 0; }
        .item-img-placeholder { width: 80px; height: 80px; background: var(--sur); border-radius: var(--r); display: flex; align-items: center; justify-content: center; font-size: 2rem; flex-shrink: 0; }
        .item-info { flex: 1; }
        .item-name { font-size: 0.95rem; font-weight: 700; margin-bottom: 0.35rem; }
        .item-price { font-family: var(--fm); font-size: 0.82rem; color: var(--green); }
        .item-subtotal { font-family: var(--fm); font-size: 0.78rem; color: var(--mut); margin-top: 0.25rem; }
        .item-right { display: flex; flex-direction: column; align-items: flex-end; gap: 0.75rem; }
        .qty-controls { display: flex; align-items: center; gap: 0.5rem; }
        .qty-btn {
            width: 32px; height: 32px; background: var(--sur); border: 1px solid var(--bdr);
            border-radius: var(--r); color: var(--txt); font-size: 1.1rem; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: var(--tr);
            text-decoration: none; line-height: 1;
        }
        .qty-btn:hover { border-color: var(--green); background: var(--gdim); color: var(--green); }
        .qty-num { font-family: var(--fm); font-size: 0.95rem; font-weight: 700; min-width: 24px; text-align: center; }
        .btn-remove {
            background: transparent; border: 1px solid rgba(248,113,113,0.3);
            color: var(--red); border-radius: var(--r); padding: 0.35rem 0.75rem;
            font-size: 0.78rem; cursor: pointer; font-family: var(--ff);
            transition: var(--tr); text-decoration: none;
        }
        .btn-remove:hover { background: rgba(248,113,113,0.1); border-color: var(--red); }

        /* SUMMARY */
        .cart-summary {
            background: var(--card); border: 1px solid var(--bdr); border-radius: var(--rm);
            padding: 1.75rem; position: sticky; top: 80px;
        }
        .summary-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 1.5rem; }
        .summary-row { display: flex; justify-content: space-between; font-size: 0.88rem; color: var(--mut); margin-bottom: 0.85rem; }
        .summary-row span:last-child { font-family: var(--fm); color: var(--txt); }
        .summary-divider { border: none; border-top: 1px solid var(--bdr); margin: 1.25rem 0; }
        .summary-total { display: flex; justify-content: space-between; font-weight: 800; font-size: 1rem; margin-bottom: 1.5rem; }
        .summary-total span:last-child { font-family: var(--fm); color: var(--green); }
        .btn-checkout {
            display: block; width: 100%; padding: 0.9rem;
            background: var(--green); color: #000; border: none;
            border-radius: var(--r); font-family: var(--ff); font-size: 0.95rem;
            font-weight: 700; cursor: pointer; text-align: center;
            transition: var(--tr); box-shadow: 0 0 20px var(--gglow);
        }
        .btn-checkout:hover { background: #6ee7a0; transform: translateY(-2px); }
        .btn-continue { display: block; text-align: center; color: var(--mut); font-size: 0.83rem; margin-top: 1rem; transition: var(--tr); }
        .btn-continue:hover { color: var(--green); }

        /* EMPTY */
        .empty-state { text-align: center; padding: 5rem 2rem; }
        .empty-icon { font-size: 4rem; margin-bottom: 1rem; }
        .empty-state h2 { font-size: 1.5rem; margin-bottom: 0.5rem; }
        .empty-state p { color: var(--mut); margin-bottom: 2rem; }
        .btn-shop { display: inline-block; padding: 0.75rem 2rem; background: var(--green); color: #000; border-radius: var(--r); font-weight: 700; font-size: 0.9rem; transition: var(--tr); }
        .btn-shop:hover { background: #6ee7a0; }

        @media (max-width: 768px) {
            .cart-layout { grid-template-columns: 1fr; }
            .cart-summary { position: static; }
            .item-img, .item-img-placeholder { width: 60px; height: 60px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="Homepage.html" class="logo">
        <div class="logo-icon">L</div>
        <span>Lumini Store</span>
    </a>
    <a href="Homepage.html" class="nav-back">← Continue Shopping</a>
</nav>

<div class="container">
    <h1>🛒 Your Cart</h1>
    <p class="sub"><?= count($items) ?> item<?= count($items) !== 1 ? 's' : '' ?> in your cart</p>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-banner">⚠️ <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php if (!empty($items)): ?>
    <div class="cart-layout">

        <!-- Items -->
        <div class="cart-items">
            <?php foreach ($items as $item): ?>
            <div class="cart-item">
                <div class="item-img-placeholder">🛍️</div>
                <div class="item-info">
                    <div class="item-name"><?= htmlspecialchars($item['product_name']) ?></div>
                    <div class="item-price">RS. <?= number_format($item['price'], 2) ?> each</div>
                    <div class="item-subtotal">Subtotal: RS. <?= number_format($item['subtotal'], 2) ?></div>
                </div>
                <div class="item-right">
                    <div class="qty-controls">
                        <a href="updatecart.php?product_id=<?= $item['product_id'] ?>&action=decrease" class="qty-btn">−</a>
                        <span class="qty-num"><?= $item['quantity'] ?></span>
                        <a href="updatecart.php?product_id=<?= $item['product_id'] ?>&action=increase" class="qty-btn">+</a>
                    </div>
                    <a href="remove_cart.php?id=<?= $item['product_id'] ?>" class="btn-remove">Remove</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Summary -->
        <div class="cart-summary">
            <div class="summary-title">Order Summary</div>
            <?php foreach ($items as $item): ?>
            <div class="summary-row">
                <span><?= htmlspecialchars($item['product_name']) ?> ×<?= $item['quantity'] ?></span>
                <span>RS. <?= number_format($item['subtotal'], 2) ?></span>
            </div>
            <?php endforeach; ?>
            <hr class="summary-divider">
            <div class="summary-row"><span>Shipping</span><span>Free</span></div>
            <div class="summary-total">
                <span>Grand Total</span>
                <span>RS. <?= number_format($total, 2) ?></span>
            </div>
            <a href="orders.php" class="btn-checkout">Proceed to Checkout →</a>
            <a href="Homepage.html" class="btn-continue">← Continue Shopping</a>
        </div>

    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="empty-icon">🛒</div>
        <h2>Your cart is empty</h2>
        <p>Looks like you haven't added anything yet.</p>
        <a href="Homepage.html" class="btn-shop">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<script>sessionStorage.setItem("cartCount", "<?= count($items) ?>");</script>
</body>
</html>
