<?php
session_start();
include '../db/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name    = $_SESSION['name'];
$email   = $_SESSION['email'];

// Fetch subscription

$sub = $conn->query("SELECT * FROM subscriptions WHERE user_id='$user_id' LIMIT 1");
if ($sub && $sub->num_rows) {
    $plan = $sub->fetch_assoc()['plan'];
} else {
    $plan = 'Free';
}

// Handle code generation per plan
$codes_per_plan = [
    "Free" => ["12345", "67890"],
    "Standard" => ["ST-11223","ST-44556","ST-77889"],
    "Premium" => ["PR-99999","PR-88888","PR-77777","PR-66666"]
];
$codes = $codes_per_plan[$plan];

// Transaction history
$transactions = $conn->query("SELECT * FROM transactions WHERE user_email='$email' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - BettingOdds Revolution</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-indigo-700 via-purple-700 to-pink-600 min-h-screen text-gray-900">

<!-- Navbar -->
<nav class="bg-white shadow-md p-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-indigo-600">BettingOdds Revolution</h1>
    <form action="../auth/logout.php" method="POST">
        <button class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600 transition">Logout</button>
    </form>
</nav>

<!-- Main content -->
<div class="container mx-auto px-6 py-10">

    <!-- Profile Card -->
    <div class="bg-white rounded-2xl shadow-lg p-6 max-w-3xl mx-auto mb-10 text-center">
        <h2 class="text-3xl font-extrabold mb-2">Welcome, <?php echo htmlspecialchars($name); ?> 👋</h2>
        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($email); ?></p>
        
        <span class="inline-block px-4 py-2 rounded-full text-white font-bold 
            <?php echo ($plan == 'Premium') ? 'bg-yellow-500' : (($plan == 'Standard') ? 'bg-green-500' : 'bg-gray-500'); ?>">
            <?php echo $plan; ?> Plan
        </span>

        <!-- Upgrade button -->
        <?php if ($plan != "Premium"): ?>
            <a href="subscribe.php" class="ml-4 bg-indigo-600 text-white px-6 py-2 rounded-xl hover:bg-indigo-500 transition">
                Upgrade Plan
            </a>
        <?php endif; ?>
    </div>

    <!-- Betting Codes -->
    <div class="grid md:grid-cols-2 gap-6 mb-10">
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold mb-4">🎲 Your Betting Codes</h3>
            <ul class="space-y-3">
                <?php foreach ($codes as $code): ?>
                    <li class="bg-indigo-50 text-indigo-700 p-3 rounded-lg font-mono text-lg shadow">
                        <?php echo $code; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Testimonials -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold mb-4">🌟 Testimonials</h3>
            <div class="space-y-4">
                <p class="italic text-gray-700">"I joined Premium and doubled my wins!" – <b>James</b></p>
                <p class="italic text-gray-700">"Standard plan is affordable & accurate." – <b>Aisha</b></p>
                <p class="italic text-gray-700">"Free plan gave me a taste, Premium made me stay." – <b>Michael</b></p>
            </div>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-2xl font-bold mb-6">💳 Transaction History</h3>
        <?php if ($transactions && $transactions->num_rows > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-indigo-600 text-white text-left">
                            <th class="p-3">Date</th>
                            <th class="p-3">Plan</th>
                            <th class="p-3">Method</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($tx = $transactions->fetch_assoc()): ?>
                            <tr class="border-b">
                                <td class="p-3"><?php echo $tx['created_at']; ?></td>
                                <td class="p-3 font-bold"><?php echo $tx['plan']; ?></td>
                                <td class="p-3"><?php echo $tx['payment_method']; ?></td>
                                <td class="p-3">$<?php echo number_format($tx['amount'],2); ?></td>
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded-full text-white text-sm 
                                        <?php echo ($tx['status']=='success')?'bg-green-500':'bg-red-500'; ?>">
                                        <?php echo ucfirst($tx['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-gray-600">No transactions yet.</p>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
