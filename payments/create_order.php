<?php
// create_order.php
require 'config.php';
session_start(); // ✅ Ensure session is started

header('Content-Type: application/json');

// Example: get user email from session (adjust as per your system)
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'guest@example.com';

// Get amount from POST data
$input = json_decode(file_get_contents('php://input'), true);
$amount_rupees = isset($input['amount']) ? (float)$input['amount'] : 0.00;

if ($amount_rupees <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid amount']);
    exit;
}

// Convert rupees to paise
$amount_paise = (int) round($amount_rupees * 100);

// Razorpay order data
$orderData = [
    'amount' => $amount_paise,
    'currency' => 'INR',
    'receipt' => 'rcpt_' . time(),
    'payment_capture' => 1
];

// Create Razorpay order via API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.razorpay.com/v1/orders");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_status !== 200 && $http_status !== 201) {
    http_response_code(500);
    echo json_encode(['error' => 'Razorpay order creation failed']);
    exit;
}

$order = json_decode($response, true);

// ✅ Save order to database (include email)
$stmt = $pdo->prepare("INSERT INTO payments (order_id, email, amount, currency, status) VALUES (:order_id, :email, :amount, :currency, :status)");
$stmt->execute([
    ':order_id' => $order['id'],
    ':email' => $email,
    ':amount' => $order['amount'],
    ':currency' => $order['currency'],
    ':status' => 'created'
]);

// Return order details to JS
echo json_encode([
    'order_id' => $order['id'],
    'amount' => $order['amount'],
    'currency' => $order['currency'],
    'key' => RAZORPAY_KEY_ID
]);
?>
