<?php
session_start();
include '../db/db.php';
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_YOUR_SECRET_KEY');

$session_id = $_GET['session_id'] ?? null;
if (!$session_id) {
    header('Location: subscribe.php');
    exit();
}

// Retrieve session from Stripe
$session = \Stripe\Checkout\Session::retrieve($session_id);
$customer = \Stripe\Customer::retrieve($session->customer);

// Get plan name from session line items
$line_items = \Stripe\Checkout\Session::allLineItems($session_id);
$plan_name = $line_items->data[0]->description;

// Update subscription in DB
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO subscriptions (user_id, name, email, plan, status) VALUES (?, ?, ?, ?, 'active') 
                        ON DUPLICATE KEY UPDATE plan=?, status='active'");
$stmt->bind_param('issss', $user_id, $_SESSION['user_name'], $_SESSION['user_email'], $plan_name, $plan_name);
$stmt->execute();
$stmt->close();

// Redirect to dashboard
header('Location: user_dashboard.php');
exit();
