<?php
session_start();
$order_id = isset($_SESSION["last_order_id"]) ? $_SESSION["last_order_id"] : null;
$total    = isset($_SESSION["last_order_total"]) ? $_SESSION["last_order_total"] : 0;
// Clear so refreshing doesn't re-show
unset($_SESSION["last_order_id"], $_SESSION["last_order_total"]);
if (!$order_id) {
    header("Location: Homepage.html");
    exit();
}
$order_ref = "LM-2026-" . str_pad($order_id, 5, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed — Lumini Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="checkoutpage.css"/>
    <style>
        body { background:#0a0a0a; color:#f0f0f0; font-family:'Syne',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .glow-orb-1,.glow-orb-2{position:fixed;border-radius:50%;pointer-events:none;filter:blur(80px);}
        .glow-orb-1{width:400px;height:400px;background:rgba(74,222,128,0.07);top:-100px;right:-100px;}
        .glow-orb-2{width:300px;height:300px;background:rgba(74,222,128,0.05);bottom:-80px;left:-80px;}
        .success-card{background:#141414;border:1px solid rgba(255,255,255,0.07);border-radius:20px;padding:3rem 2.5rem;max-width:480px;width:100%;text-align:center;position:relative;z-index:1;}
        .icon-wrap{width:72px;height:72px;background:rgba(74,222,128,0.1);border:2px solid rgba(74,222,128,0.4);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#4ade80;margin:0 auto 1.5rem;}
        .success-title{font-size:2rem;font-weight:800;line-height:1.1;margin-bottom:0.75rem;}
        .success-msg{color:#888;font-size:0.9rem;line-height:1.7;margin-bottom:1.5rem;}
        .order-badge{display:inline-block;background:rgba(74,222,128,0.1);border:1px solid rgba(74,222,128,0.3);color:#4ade80;border-radius:999px;padding:0.4rem 1.25rem;font-size:0.78rem;font-family:'Space Mono',monospace;font-weight:700;letter-spacing:.05em;margin-bottom:1.5rem;}
        .neon-divider{border:none;border-top:1px solid rgba(255,255,255,0.07);margin:1.5rem 0;}
        .info-rows{display:flex;flex-direction:column;gap:0.85rem;margin-bottom:2rem;text-align:left;}
        .info-row{display:flex;justify-content:space-between;font-size:0.88rem;}
        .info-label{color:#888;}
        .info-value{font-weight:600;}
        .info-value.cyan{color:#4ade80;}
        .info-value.pink{color:#4ade80;font-family:'Space Mono',monospace;}
        .cta-btn{display:block;padding:0.85rem;background:#4ade80;color:#000;border-radius:8px;font-weight:700;font-size:0.95rem;transition:.25s ease;margin-bottom:1rem;}
        .cta-btn:hover{background:#6ee7a0;transform:translateY(-2px);}
        .secondary-link{color:#888;font-size:0.83rem;}
        .secondary-link:hover{color:#4ade80;}
    </style>
</head>
<body>
<div class="glow-orb-1"></div>
<div class="glow-orb-2"></div>
<div class="success-card">
    <div class="icon-wrap">✓</div>
    <h2 class="success-title">Order<br>Confirmed!</h2>
    <p class="success-msg">Your order has been placed successfully.<br>A confirmation will be sent to your email.</p>
    <div class="order-badge">ORDER #<?= htmlspecialchars($order_ref) ?></div>
    <div class="neon-divider"></div>
    <div class="info-rows">
        <div class="info-row"><span class="info-label">Status</span><span class="info-value cyan">✦ Confirmed</span></div>
        <div class="info-row"><span class="info-label">Payment</span><span class="info-value">Completed</span></div>
        <div class="info-row"><span class="info-label">Est. Delivery</span><span class="info-value">3 – 5 Business Days</span></div>
        <div class="info-row"><span class="info-label">Total Paid</span><span class="info-value pink">RS. <?= number_format($total, 2) ?></span></div>
    </div>
    <a href="Homepage.html" class="cta-btn">Continue Shopping →</a>
    <a href="Homepage.html" class="secondary-link">← Back to Home</a>
</div>
<script>sessionStorage.setItem('cartCount','0');</script>
</body>
</html>
