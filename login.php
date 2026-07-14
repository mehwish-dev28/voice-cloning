<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HGV Labs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
     <link rel="icon" href="favicon.png" type="image/x-icon">
     <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="logo">HGV <small>LABS</small></h2>
        <p class="welcome-text">Welcome Back!</p>
    </div>

    <div id="errorMsg" class="alert alert-danger d-none"></div>

    <form id="loginForm">

        <!-- Email -->
        <div class="mb-3">
            <input type="email" id="email" class="form-control form-control-lg"
                   placeholder="Email" required>
        </div>

        <!-- Password -->
        <div class="mb-3 position-relative">
            <input type="password" id="password" class="form-control form-control-lg"
                   placeholder="Password" required>
            <i class="bi bi-eye eye-icon" onclick="togglePassword()"></i>
        </div>

        <!-- Captcha -->
        <div class="mb-3 d-flex align-items-center gap-2">
            <span id="captchaText" class="captcha-text"></span>
            <input type="number" id="captchaInput" class="form-control"
                   placeholder="Answer" required>
            <button type="button" class="btn btn-refresh" onclick="generateCaptcha()">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>

        <!-- Forgot password -->
        <div class="text-end mb-3">
            <a href="forgot_password.html" class="forgot-link">Forgot your password?
            </a>

        </div>

        <!-- Login Button -->
        <div class="d-grid mb-3">
            <button class="btn btn-login btn-lg">Login</button>
        </div>

        <!-- Register -->
        <div class="text-center register-text">
            Don’t have an account?
            <a href="registration.html">Register</a>
        </div>

    </form>
</div>

<script>
let a, b;

/* Captcha */
function generateCaptcha() {
    a = Math.floor(Math.random() * 9) + 1;
    b = Math.floor(Math.random() * 9) + 1;
    document.getElementById("captchaText").innerText = a + " + " + b + " = ?";
}
generateCaptcha();

/* Toggle password */
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}

/* REAL LOGIN */
document.getElementById("loginForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const emailValue = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const captchaAnswer = document.getElementById("captchaInput").value;
    const errorMsg = document.getElementById("errorMsg");

    /* Captcha check */
    if (parseInt(captchaAnswer) !== a + b) {
        errorMsg.textContent = "Incorrect captcha";
        errorMsg.classList.remove("d-none");
        generateCaptcha();
        return;
    }

    fetch("api/login.php", {
  method: "POST",
  headers: { "Content-Type": "application/x-www-form-urlencoded" },
  credentials: "include", // 🔴 REQUIRED
  body:
    `email=${encodeURIComponent(emailValue)}` +
    `&password=${encodeURIComponent(password)}`
})

    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = "home_dashboard.php";
        } else {
            errorMsg.textContent = data.error || "Login failed";
            errorMsg.classList.remove("d-none");
        }
    })
    .catch(() => {
        errorMsg.textContent = "Server error";
        errorMsg.classList.remove("d-none");
    });
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
