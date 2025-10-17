<?php
// verify_payment.php
session_start();
require 'db.php';
require 'razorpay_config.php';

// read JSON body
$input = json_decode(file_get_contents('php://input'), true);
header('Content-Type: application/json');

if (!$input) {
    echo json_encode(['success'=>false,'message'=>'Invalid request']); exit;
}

$razorpay_payment_id = $input['razorpay_payment_id'] ?? null;
$razorpay_order_id = $input['razorpay_order_id'] ?? null;
$razorpay_signature = $input['razorpay_signature'] ?? null;
$payment_db_id = (int)($input['payment_db_id'] ?? 0);

if (!$razorpay_payment_id || !$razorpay_order_id || !$razorpay_signature || !$payment_db_id) {
    echo json_encode(['success'=>false,'message'=>'Missing parameters']); exit;
}

// verify signature: HMAC_SHA256( order_id + "|" + payment_id , secret )
$payload = $razorpay_order_id . '|' . $razorpay_payment_id;
$generated_signature = hash_hmac('sha256', $payload, RAZORPAY_KEY_SECRET);

if (hash_equals($generated_signature, $razorpay_signature)) {
    // Mark payment as paid in DB and store razorpay ids/signature
    $up = $pdo->prepare("UPDATE payments SET razorpay_payment_id=?, razorpay_signature=?, status='paid' WHERE id=? AND razorpay_order_id=?");
    $up->execute([$razorpay_payment_id, $razorpay_signature, $payment_db_id, $razorpay_order_id]);

    // fetch payment row to compute commission
    $s = $pdo->prepare("SELECT * FROM payments WHERE id = ?");
    $s->execute([$payment_db_id]);
    $payment = $s->fetch();

    if ($payment) {
        // Only credit commission if sponsor exists and commission not already created
        if ($payment['sponsor_id']) {
            // check if commission already exists for this payment
            $c = $pdo->prepare("SELECT id FROM commissions WHERE payment_id = ?");
            $c->execute([$payment_db_id]);
            if (!$c->fetch()) {
                // 10% commission example
                $commission_amount = round($payment['amount'] * 0.10, 2);
                $ins = $pdo->prepare("INSERT INTO commissions (sponsor_id, payment_id, commission_amount, status) VALUES (?,?,?, 'pending')");
                $ins->execute([$payment['sponsor_id'], $payment_db_id, $commission_amount]);
            }
        }
    }

    echo json_encode(['success'=>true,'message'=>'Payment verified', 'payment_db_id'=>$payment_db_id]);
    exit;
} else {
    // signature mismatch: possible tampering
    // mark payment failed
    $up = $pdo->prepare("UPDATE payments SET status='failed' WHERE id=?");
    $up->execute([$payment_db_id]);
    echo json_encode(['success'=>false,'message'=>'Invalid signature']);
    exit;
}
