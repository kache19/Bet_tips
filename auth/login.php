<?php
session_start();
include '../db/db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Check user credentials
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Login successful, save session
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: subscribe.php");
            exit();
        } else {
            $error = "❌ Incorrect password.";
        }
    } else {
        $error = "❌ No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - BettingOdds Revolution</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
/* Animated Background */
body {
    margin: 0;
    height: 100vh;
    overflow: hidden;
}
.bg-animation {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('../uploads/image.jpg') no-repeat center center;
    background-size: cover;
    animation: panZoom 30s ease-in-out infinite alternate;
    z-index: -3;
}
@keyframes panZoom {
    0% { transform: scale(1) translate(0,0); }
    50% { transform: scale(1.1) translate(-10px,-10px); }
    100% { transform: scale(1) translate(0,0); }
}

/* Overlay */
.overlay {
    background: rgba(0, 0, 0, 0.5);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 0;
}

/* Form container */
.form-container {
    background: rgba(255, 255, 255, 0.35); /* transparent */
    backdrop-filter: blur(10px);
    padding: 2rem;
    border-radius: 1.5rem;
    max-width: 400px;
    width: 90%;
}

/* Ticker */
.ticker-container {
    position: absolute;
    top: 10px;
    width: 100%;
    overflow: hidden;
    white-space: nowrap;
    z-index: 10;
}
.ticker {
    display: inline-block;
    padding-left: 100%;
    animation: tickerAnim 20s linear infinite;
    font-weight: bold;
    color: #fff;
    font-size: 1.1rem;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.7);
}
@keyframes tickerAnim {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-100%); }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-container {
        width: 95%;
        padding: 1.5rem;
    }
    .form-container h2 {
        font-size: 2xl;
    }
    .ticker {
        font-size: 1rem;
    }
    .form-container input {
        padding: 0.5rem 0.75rem;
    }
}

/* Show/Hide password toggle button */
.password-toggle {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #4f46e5; /* Tailwind indigo-600 */
}
</style>
</head>
<body>

<div class="bg-animation"></div>

<!-- Horizontal ticker -->
<div class="ticker-container">
    <div class="ticker" id="ticker">🚚 Fast Delivery Across the Country! 💰 Exclusive Betting Odds Daily! 📢 Subscribe Now for Weekly Promotions!</div>
</div>

<div class="overlay">
    <div class="form-container">
        <h2 class="text-3xl font-extrabold mb-6 text-center text-indigo-600">Login</h2>

        <?php if(!empty($error)) echo "<p class='bg-red-100 text-red-700 p-3 rounded mb-4'>$error</p>"; ?>

        <form method="POST" class="space-y-4" id="loginForm">

            <!-- Email -->
            <div class="relative">
                <input type="email" name="email" required placeholder="Email" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <!-- Password -->
            <div class="relative">
                <input type="password" name="password" id="password" required placeholder="Password" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <span class="password-toggle" id="togglePassword">Show</span>
            </div>

            <!-- Login Button -->
            <button type="submit" id="loginBtn" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-500 transition-all duration-300 flex justify-center items-center">
                <span id="btnText">Login</span>
                <svg id="spinner" class="hidden animate-spin h-5 w-5 ml-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
            </button>
        </form>

        <p class="mt-6 text-center text-gray-700">Don't have an account? <a href="register.php" class="text-indigo-400 font-bold hover:underline">Register</a></p>
    </div>
</div>

<script>
// Show/Hide password
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');

togglePassword.addEventListener('click', () => {
    if (password.type === 'password') {
        password.type = 'text';
        togglePassword.textContent = 'Hide';
    } else {
        password.type = 'password';
        togglePassword.textContent = 'Show';
    }
});

// Button spinner
const form = document.getElementById('loginForm');
const btn = document.getElementById('loginBtn');
const spinner = document.getElementById('spinner');
const btnText = document.getElementById('btnText');

form.addEventListener('submit', () => {
    btn.disabled = true;
    spinner.classList.remove('hidden');
    btnText.textContent = 'Logging in...';
});
</script>

</body>
</html>
