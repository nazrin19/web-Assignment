document.addEventListener("DOMContentLoaded", function () {

    const form        = document.getElementById("loginForm");
    const emailInput  = document.getElementById("email");
    const passInput   = document.getElementById("password");
    const successMsg  = document.getElementById("successMsg");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const email    = emailInput.value.trim();
        const password = passInput.value.trim();

        // ── Validation rules ──
        const emailPattern = /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i;
        let errors = [];

        if (!email) {
            errors.push("Email is required.");
        } else if (!emailPattern.test(email)) {
            errors.push("Email must be in a valid format (e.g. example@gmail.com).");
        }

        if (!password) {
            errors.push("Password is required.");
        } else if (password.length !== 8) {
            errors.push("Password must be exactly 8 characters long.");
        }

        // ── Show errors or success ──
        if (errors.length > 0) {
            alert(errors.join("\n"));
            return;
        }

        // ── Success ──
        successMsg.style.display = "block";

        setTimeout(() => {
            successMsg.style.display = "none";
            form.reset();
            // Replace with your actual redirect:
            // window.location.href = "products.php";
        }, 3000);
    });

});