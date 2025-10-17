<?php
// verify_payment.php
require 'config.php';

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

$razorpay_payment_id = $input['razorpay_payment_id'] ?? null;
$razorpay_order_id = $input['razorpay_order_id'] ?? null;
$razorpay_signature = $input['razorpay_signature'] ?? null;

if (!$razorpay_payment_id || !$razorpay_order_id || !$razorpay_signature) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}

// compute expected signature
$payload = $razorpay_order_id . '|' . $razorpay_payment_id;
$expected_signature = hash_hmac('sha256', $payload, RAZORPAY_KEY_SECRET);

if (hash_equals($expected_signature, $razorpay_signature)) {
    // Signature valid - update DB
    $stmt = $pdo->prepare("UPDATE payments SET payment_id = :pid, razorpay_signature = :sig, status = :status WHERE order_id = :order_id");

    $stmt->execute([
        ':pid' => $razorpay_payment_id,
        ':sig' => $razorpay_signature,
        ':status' => 'completed',
        ':order_id' => $razorpay_order_id
    ]);

    echo json_encode(['success' => true, 'message' => 'Payment verified and saved.']);
    
    exit;
} else {
    // Invalid signature
    // Optionally mark as failed
    $stmt = $pdo->prepare("UPDATE payments SET payment_id = :pid, razorpay_signature = :sig, status = :status WHERE order_id = :order_id");
    $stmt->execute([
        ':pid' => $razorpay_payment_id,
        ':sig' => $razorpay_signature,
        ':status' => 'failed_verification',
        ':order_id' => $razorpay_order_id
    ]);

    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid signature']);
    exit;
}
