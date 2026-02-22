document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("loginForm"); // or "signupForm"
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const successMsg = document.getElementById("successMsg");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i;

        let errors = [];

        // ── Email validation ──
        if (!email) {
            errors.push("Email is required.");
        } else if (!emailPattern.test(email)) {
            errors.push("Email must be in a valid format (e.g. example@gmail.com).");
        }

        // ── Password validation ──
        if (!password) {
            errors.push("Password is required.");
        } else if (password.length !== 8) {
            errors.push("Password must be exactly 8 characters long.");
        }

        // ── Show errors if any ──
        if (errors.length > 0) {
            alert(errors.join("\n"));
            return;
        }

        // ── Success message ──
        successMsg.style.display = "block";

        setTimeout(() => {
            successMsg.style.display = "none";
            form.reset();
            // Redirect if needed:
            // window.location.href = "products.php";
        }, 3000);
    });
});