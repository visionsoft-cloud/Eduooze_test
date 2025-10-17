<?php
session_start();
include 'db.php';
require 'razorpay_config.php';

$product_id = 1;
$amount = 500;

// store payment attempt (pending)
$user_id = $_SESSION['user_id'] ?? 0;
$ref_code = $_SESSION['referral_code'] ?? null;
$sponsor_id = null;

if ($ref_code) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE referral_code=?");
    $stmt->execute([$ref_code]);
    $sponsor = $stmt->fetch();
    if ($sponsor) {
        $sponsor_id = $sponsor['id'];
    }
}

$stmt = $pdo->prepare("INSERT INTO payments (user_id, product_id, amount, sponsor_id, status) VALUES (?,?,?,?,?)");
$stmt->execute([$user_id, $product_id, $amount, $sponsor_id, 'pending']);
$payment_id = $pdo->lastInsertId();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Processing Payment...</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <h2>Redirecting to payment...</h2>

    <script>
    var options = {
        "key": "rzp_test_xxxxxxxxxx", // 🔹 Replace with your Razorpay Test Key
        "amount": "<?php echo $amount * 100; ?>", // amount in paise
        "currency": "INR",
        "name": "Eduooze Store",
        "description": "Product Purchase",
        "handler": function (response){
            // After successful payment, verify on server
            fetch("verify_payment.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    razorpay_payment_id: response.razorpay_payment_id,
                    local_payment_id: "<?php echo $payment_id; ?>"
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    alert("Payment successful!");
                    window.location.href = "success.php";
                } else {
                    alert("Payment verification failed!");
                    window.location.href = "failed.php";
                }
            });
        },
        "theme": { "color": "#3399cc" }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
    </script>
</body>
</html>
