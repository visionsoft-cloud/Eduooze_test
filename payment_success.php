<?php
session_start();

// ================== DATABASE CONNECTION ==================
$servername = "localhost";
$username = "root";
$password = "";
$database = "eduooze_test";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// ================== SIMULATED PAYMENT DATA ==================
// In real payment integration, these values come from Razorpay or another gateway.
$user_id = $_SESSION['user_id'] ?? null;
$transaction_id = strtoupper("TXN" . rand(100000, 999999));
$amount = 499.00; // Example price
$payment_mode = "UPI";
$payment_status = "success";

// If user is logged in, store payment details
if ($user_id) {
  $sql = "INSERT INTO payments (user_id, series_id, amount, payment_status, payment_mode, transaction_id, created_at)
          VALUES ('$user_id', 1, '$amount', '$payment_status', '$payment_mode', '$transaction_id', NOW())";
  $conn->query($sql);
  //join user table and wallet table and update income of sponsor
  $sponsor_id = "SELECT sponsor_id  FROM users WHERE email = '$email';";
  $conn->query("UPDATE wallet SET income = 100 WHERE id = '$sponsor_id';");
}

// Auto redirect after 5 seconds
header("refresh:5;url=register.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment Success - ICICI Test Series</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .success-icon {
      font-size: 70px;
      color: #28a745;
    }
  </style>
</head>
<body>

  <div class="container text-center mt-5">
    <div class="card shadow p-5 mx-auto" style="max-width: 500px;">
      <div class="success-icon mb-3">✅</div>
      <h3 class="text-success mb-2">Payment Successful!</h3>
      <p class="text-muted">Thank you for purchasing the ICICI Test Series.</p>
      

      <hr>

      <div class="text-start mt-3">
        <p><strong>Transaction ID:</strong> <?= $transaction_id; ?></p>
        <p><strong>Amount Paid:</strong> ₹<?= number_format($amount, 2); ?></p>
        <p><strong>Payment Mode:</strong> <?= $payment_mode; ?></p>
        <p><strong>Status:</strong> <span class="text-success"><?= ucfirst($payment_status); ?></span></p>
      </div>

      <div class="mt-4">
        <a href="register.php" class="btn btn-success">Create Username & Password</a>
      </div>

      <div class="mt-3">
        <small class="text-muted">Redirecting automatically in 5 seconds...</small>
      </div>
    </div>
  </div>

</body>
</html>
