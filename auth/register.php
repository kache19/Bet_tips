<?php
session_start();
include '../db/db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $conn->real_escape_string(trim($_POST['name']));
    $email    = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Validate input
    if (empty($name)) $errors['name'] = "Full Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Invalid email address.";
    if (!preg_match('/^[A-Za-z0-9]{6,}$/', $password)) 
        $errors['password'] = "Password must be at least 6 characters and contain only letters and numbers.";
    if ($password !== $confirm) $errors['confirm_password'] = "Passwords do not match.";

    // Check for errors and insert into database
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");

        if ($check->num_rows > 0) {
            $errors['email'] = "Email already registered.";
        } else {
            $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";
            if ($conn->query($sql)) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                header("Location: subscribe.php");
                exit();
            } else {
                $errors['form'] = "Registration failed: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Modern SaaS Form</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            overflow: hidden;
        }
        .bg-animation {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: url('../uploads/image.jpg') no-repeat center center;
            background-size: cover;
            animation: panZoom 30s ease-in-out infinite alternate;
            z-index: -2;
        }
        @keyframes panZoom {
            0% { transform: scale(1) translate(0, 0); }
            50% { transform: scale(1.05) translate(-10px, -10px); }
            100% { transform: scale(1) translate(0, 0); }
        }
        .form-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            border-radius: 2rem;
            max-width: 500px;
            width: 90%;
            padding: 3rem 2rem;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }
        .form-container:hover { transform: translateY(-5px); }
        .form-container h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            color: #fff;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.4);
        }
        .input-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
       input, .relative input {
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: 1rem;
    border: none;
    outline: none;
    margin-top: 0.5rem;
    background: rgba(255, 255, 255, 0.35);
    color: #4f46e5; /* Text color */
    font-weight: 500;
    transition: all 0.3s;
}

input::placeholder {
    color: #aaa; /* Placeholder color */
    opacity: 1;  /* Ensures the color is fully opaque */
}
    
        input:focus {
            background: rgba(255, 255, 255, 0.6);
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.5);
        }
        button {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 1rem;
            border: none;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(90deg, #4f46e5, #4338ca);
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            margin-top: 1rem;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        .error-msg { color: #f87171; font-size: 0.875rem; margin-bottom: 0.75rem; font-weight: 500; }
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #4f46e5;
            font-weight: 600;
        }
        .relative { position: relative; }
        a { color: #4f46e5; font-weight: 600; text-decoration: underline; }
        @media (max-width: 768px) {
            .form-container { padding: 2rem; }
            .form-container h2 { font-size: 1.75rem; }
            .input-grid { grid-template-columns: 1fr; gap: 0.75rem; }
        }
    </style>
</head>
<body>

<div class="bg-animation"></div>

<div class="form-container">
    <h2>Create Account</h2>

    <?php if (!empty($errors['form'])) echo "<p class='error-msg'>{$errors['form']}</p>"; ?>

    <form method="POST" id="registerForm">
        <div class="input-grid">
            <div>
                <input type="text" name="name" placeholder="Full Name" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required>
                <?php if (!empty($errors['name'])) echo "<p class='error-msg'>{$errors['name']}</p>"; ?>
            </div>
            <div>
                <input type="email" name="email" placeholder="Email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
                <?php if (!empty($errors['email'])) echo "<p class='error-msg'>{$errors['email']}</p>"; ?>
            </div>
        </div>

        <div class="relative">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <span class="password-toggle" id="togglePassword">Show</span>
        </div>
        <?php if (!empty($errors['password'])) echo "<p class='error-msg'>{$errors['password']}</p>"; ?>

        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
        <?php if (!empty($errors['confirm_password'])) echo "<p class='error-msg'>{$errors['confirm_password']}</p>"; ?>

        <button type="submit">Register</button>
    </form>

    <p style="text-align:center; margin-top:1rem;">Already have an account? <a href="login.php">Login</a></p>
</div>

<script>
// Show/Hide password
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    this.textContent = isPassword ? 'Hide' : 'Show';
});

// Client-side inline validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    let hasError = false;
    document.querySelectorAll('.error-msg').forEach(el => {
        if (!el.closest('.input-grid') && el.previousElementSibling.tagName !== 'INPUT') {
            el.remove();
        }
    });

    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');

    if (!/^[A-Za-z0-9]{6,}$/.test(password.value)) {
        const p = document.createElement('p');
        p.className = 'error-msg';
        p.textContent = 'Password must be at least 6 characters and contain only letters and numbers.';
        password.insertAdjacentElement('afterend', p);
        hasError = true;
    }

    if (password.value !== confirmPassword.value) {
        const p = document.createElement('p');
        p.className = 'error-msg';
        p.textContent = 'Passwords do not match.';
        confirmPassword.insertAdjacentElement('afterend', p);
        hasError = true;
    }

    if (hasError) e.preventDefault();
});
</script>

</body>
</html>