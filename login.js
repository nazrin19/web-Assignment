document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("signupForm");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const successMsg = document.getElementById("successMsg");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();

        const emailPattern = /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i;

        let errors = [];

     
        if (!emailPattern.test(email)) {
            errors.push("Email must be in the format example@gmail.com");
        }

        
        if (password.length !== 8) {
            errors.push("Password must be exactly 8 characters long");
        }

       
        if (errors.length > 0) {
            alert(errors.join("\n"));
            return;
        }

       
        successMsg.style.display = "block";

        
        setTimeout(() => {
            successMsg.style.display = "none";
            form.reset();
        }, 3000);
    });

});
