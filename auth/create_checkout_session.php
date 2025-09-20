<?php
session_start();
include '../db/db.php';
require __DIR__ . '/../vendor/autoload.php'; // Stripe PHP SDK

\Stripe\Stripe::setApiKey('sk_test_YOUR_SECRET_KEY'); // Replace with your Stripe secret key

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$plan = $input['plan'];
$user_id = $input['user_id'];

// Define prices for plans in cents
$prices = [
    'Standard' => 2000, // $20
    'Premium'  => 5000  // $50
];

if (!isset($prices[$plan])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid plan']);
    exit();
}

// Create Stripe checkout session
$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'usd',
            'product_data' => [
                'name' => $plan . ' Plan Subscription'
            ],
            'unit_amount' => $prices[$plan],
        ],
        'quantity' => 1
    ]],
    'mode' => 'payment',
    'success_url' => 'https://yourdomain.com/subscription_success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url'  => 'https://yourdomain.com/subscribe.php'
]);

echo json_encode(['id' => $session->id]);
