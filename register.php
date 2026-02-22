<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Lumini Store</title>
    <link rel="stylesheet" href="register_form.css"/>
</head>
<body>

<div class="bg-grid"></div>

<header>
    <a href="Homepage.html" class="logo">
        <div class="logo-icon">L</div>
        <span>Lumini Store</span>
    </a>
</header>

<main>
    <div class="card">

        <!-- Left Panel -->
        <div class="card-left">
            <div class="brand-tag">New here?</div>
            <h1>Create your <br><span class="green">account</span></h1>
            <p>Join thousands of tech lovers getting the best deals on laptops, phones, and accessories.</p>

            <div class="perks">
                <div class="perk"><span class="perk-icon">⚡</span>Exclusive member deals</div>
                <div class="perk"><span class="perk-icon">🚚</span>Free shipping on orders over RS.5000</div>
                <div class="perk"><span class="perk-icon">🛡️</span>Secure & private account</div>
            </div>

            <div class="already">
                Already have an account? <a href="loginpage.php">Sign in</a>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="card-right">
            <h2>Get started</h2>
            <p class="sub">Fill in your details below</p>

            <!-- Error Messages -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert">
                    <?php if ($_GET['error'] === 'empty'): ?>
                        ⚠️ Please fill in all fields.
                    <?php elseif ($_GET['error'] === 'invalid_email'): ?>
                        ⚠️ Please enter a valid email address.
                    <?php elseif ($_GET['error'] === 'exists'): ?>
                        ⚠️ An account with this email already exists.
                    <?php elseif ($_GET['error'] === 'server'): ?>
                        ⚠️ Something went wrong. Please try again.
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form action="register_form.php" method="POST" novalidate>

                <div class="field">
                    <label for="name">Full Name</label>
                    <div class="input-wrap">
                        <span class="input-icon">👤</span>
                        <input type="text" id="name" name="name"
                               placeholder="John Doe" required autocomplete="name"
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                </div>

                <div class="field">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <span class="input-icon">✉️</span>
                        <input type="email" id="email" name="email"
                               placeholder="john@example.com" required autocomplete="email"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon">🔒</span>
                        <input type="password" id="password" name="password"
                               placeholder="Min. 8 characters" required autocomplete="new-password">
                        <button type="button" id="toggle-pw" class="toggle-pw">👁</button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Create Account <span class="btn-arrow">→</span>
                </button>

            </form>

            <p class="terms">
                By registering you agree to our
                <a href="#">Terms of Service</a> and
                <a href="#">Privacy Policy</a>.
            </p>
        </div>

    </div>
</main>

<script>
document.getElementById("toggle-pw").addEventListener("click", function () {
    const pw = document.getElementById("password");
    pw.type = pw.type === "password" ? "text" : "password";
    this.textContent = pw.type === "password" ? "👁" : "🙈";
});
</script>

</body>
</html>
