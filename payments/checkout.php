<?php
// checkout.php
// Simple page; you can integrate into your dashboard UI
session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Razorpay Checkout Example</title>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="p-4">
  <div class="container">
    <h3>Pay with Razorpay</h3>
    <div class="mb-3">
      <label>Amount (INR)</label>
      <input id="amount" class="form-control" value="499.00" />
    </div>

    <button id="payBtn" class="btn btn-primary">Pay Now</button>

    <div id="result" class="mt-3"></div>
  </div>

  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
 <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('payBtn').addEventListener('click', async function () {
  const amount = parseFloat(document.getElementById('amount').value);
  if (!amount || amount <= 0) { 
    alert('Enter valid amount'); 
    return; 
  }

  // Step 1: Create Razorpay order on server
  const res = await fetch('create_order.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ amount: amount })
  });

  const data = await res.json();
  if (!res.ok) {
    alert('Order creation failed: ' + JSON.stringify(data));
    return;
  }

  // Step 2: Open Razorpay Checkout
  const options = {
    key: data.key,
    amount: data.amount, // in paise
    currency: data.currency,
    name: 'Your Company / Test System',
    description: 'Test Payment',
    order_id: data.order_id,
    handler: async function (response) {
      // Step 3: Verify payment on server
      const verify = await fetch('verify_payment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(response)
      });

      const verifyRes = await verify.json();

      if (verify.ok && verifyRes.success) {
        // ✅ Payment verified successfully
        alert("Payment Successful!");
        window.location.href = "../register.php";  // ✅ Redirect here
      } else {
        alert("Payment verification failed. Please contact support.");
      }
    },
    prefill: {
      name: "Test User",
      email: "test@example.com",
      contact: "9999999999"
    },
    theme: {
      color: "#0a79df"
    }
  };

  const rzp = new Razorpay(options);

  rzp.on('payment.failed', function (response) {
    alert("Payment failed: " + response.error.description);
  });

  rzp.open();
});
</script>
</body>
</html>
