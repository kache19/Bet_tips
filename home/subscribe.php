<?php
session_start();
include '../db/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name    = $_SESSION['name'];
$email   = $_SESSION['email'];

// Fetch user's current subscription
$sub_result = $conn->query("SELECT * FROM subscriptions WHERE user_id='$user_id' LIMIT 1");
$currentPlan = $sub_result->num_rows ? $sub_result->fetch_assoc()['plan'] : null;

// Handle subscription submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plan = $conn->real_escape_string($_POST['plan']);
    $expiry = date('Y-m-d H:i:s', strtotime('+30 days')); // 1 month expiry

    if ($currentPlan) {
        // Update existing subscription
        $conn->query("UPDATE subscriptions SET plan='$plan', start_date=NOW(), expiry_date='$expiry' WHERE user_id='$user_id'");
    } else {
        // Insert new subscription
        $conn->query("INSERT INTO subscriptions (user_id, plan, start_date, expiry_date) VALUES ('$user_id','$plan',NOW(),'$expiry')");
    }

    $_SESSION['plan'] = $plan;
    header("Location: user_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subscribe - BettingOdds Revolution</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="container mx-auto px-6 py-12">

    <h2 class="text-3xl font-extrabold text-center mb-8">Choose Your Subscription Plan</h2>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- Free Plan -->
        <form method="POST" class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-2xl transition">
            <h3 class="text-2xl font-bold mb-2">Free</h3>
            <p class="text-gray-600 mb-4">Get a taste of our platform</p>
            <ul class="mb-6 space-y-2 text-gray-700">
                <li>🎯 2 betting codes/month</li>
                <li>📊 Basic market access</li>
                <li>📝 Email support</li>
            </ul>
            <input type="hidden" name="plan" value="Free">
            <button type="submit" class="w-full bg-gray-500 text-white py-2 rounded-xl font-semibold hover:bg-gray-400">
                Subscribe Free
            </button>
        </form>

        <!-- Standard Plan -->
        <form method="POST" class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-2xl transition">
            <h3 class="text-2xl font-bold mb-2">Standard</h3>
            <p class="text-gray-600 mb-4">For regular bettors who want more</p>
            <ul class="mb-6 space-y-2 text-gray-700">
                <li>🎯 5 betting codes/month</li>
                <li>📊 Full sports coverage</li>
                <li>💬 Priority support</li>
            </ul>
            <input type="hidden" name="plan" value="Standard">
            <button type="submit" class="w-full bg-green-500 text-white py-2 rounded-xl font-semibold hover:bg-green-400">
                Subscribe $20
            </button>
        </form>

        <!-- Premium Plan -->
        <form method="POST" class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-2xl transition">
            <h3 class="text-2xl font-bold mb-2">Premium</h3>
            <p class="text-gray-600 mb-4">For serious bettors seeking maximum advantage</p>
            <ul class="mb-6 space-y-2 text-gray-700">
                <li>🎯 10 betting codes/month</li>
                <li>📊 Real-time odds & advanced analytics</li>
                <li>💬 24/7 VIP support</li>
                <li>💎 Exclusive tips & bonuses</li>
            </ul>
            <input type="hidden" name="plan" value="Premium">
            <button type="submit" class="w-full bg-yellow-500 text-white py-2 rounded-xl font-semibold hover:bg-yellow-400">
                Subscribe $50
            </button>
        </form>

    </div>
</div>

</body>
</html>
