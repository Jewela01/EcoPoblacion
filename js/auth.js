
// RESIDENT REGISTRATION
const registerForm = document.getElementById("registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const message = document.getElementById("registerMessage");
        const button = registerForm.querySelector('button[type="submit"]');

        const password = document.getElementById("password").value;
        const confirmPassword =
            document.getElementById("confirmPassword").value;

        if (password !== confirmPassword) {
            message.textContent = "Passwords do not match.";
            message.style.color = "red";
            return;
        }

        button.disabled = true;
        button.textContent = "Creating Account...";

        try {
            const formData = new FormData(registerForm);

            const response = await fetch("php/register.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            message.textContent = result.message;
            message.style.color = result.success ? "green" : "red";

            if (result.success) {
                registerForm.reset();

                setTimeout(() => {
                    window.location.href = "login.html";
                }, 2000);
            }

        } catch (error) {
            message.textContent = "Unable to connect to server.";
            message.style.color = "red";

        } finally {
            button.disabled = false;
            button.textContent = "Create My Account";
        }
    });
}


// RESIDENT / ADMIN / DRIVER LOGIN
const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const message = document.getElementById("loginMessage");
        const button = loginForm.querySelector('button[type="submit"]');

        button.disabled = true;
        button.textContent = "Signing In...";
        message.textContent = "";

        try {
            const formData = new FormData(loginForm);

            const response = await fetch("php/login.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                message.textContent = result.message;
                message.style.color = "green";

                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 800);

            } else {
                message.textContent = result.message;
                message.style.color = "red";
            }

        } catch (error) {
            message.textContent = "Unable to connect to server.";
            message.style.color = "red";

        } finally {
            button.disabled = false;
            button.textContent = "Sign In";
        }
    });
}
