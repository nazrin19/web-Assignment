document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const email = document.querySelector("input[name='email']");
    const password = document.querySelector("input[name='password']");

    form.addEventListener("submit", function (e) {
        let errors = [];

        if (!email.value.includes("@")) {
            errors.push("Please enter a valid email");
        }
        if (password.value.length < 8) {
            errors.push("Password must be at least 8 characters");
        }
        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join("\n"));
        }
    });
});
