<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment Page - Bootstrap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem;
    }
    .payment-card {
      max-width: 650px;
      width: 100%;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }
    .card-header {
      background: #0d6efd;
      color: white;
      font-weight: 500;
      text-align: center;
      font-size: 1.25rem;
      padding: 1rem;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #0d6efd;
    }
  </style>
</head>
<body>

  <div class="payment-card">
    <div class="card-header">Secure Payment</div>
    <div class="card-body p-4">
      <form id="paymentForm">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" placeholder="Enter your name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" placeholder="you@example.com" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Select Payment Method</label>
          <select class="form-select" id="paymentMethod" required>
            <option value="card">Debit/Credit Card</option>
            <option value="upi">UPI Payment</option>
            <option value="bank">Bank Transfer</option>
          </select>
        </div>

        <!-- Card Payment Section -->
        <div id="cardSection">
          <div class="mb-3">
            <label class="form-label">Card Number</label>
            <input type="text" class="form-control" maxlength="16" placeholder="1234 5678 9012 3456">
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Expiry Date</label>
              <input type="text" class="form-control" placeholder="MM/YY" maxlength="5">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">CVV</label>
              <input type="password" class="form-control" maxlength="3" placeholder="123">
            </div>
          </div>
        </div>

        <!-- UPI Payment Section -->
        <div id="upiSection" class="d-none">
          <div class="mb-3">
            <label class="form-label">UPI ID</label>
            <input type="text" class="form-control" placeholder="example@upi">
          </div>
          <p class="small text-muted">You will receive a UPI collect request on your app.</p>
        </div>

        <!-- Bank Transfer Section -->
        <div id="bankSection" class="d-none">
          <div class="mb-3">
            <label class="form-label">Account Number</label>
            <input type="text" class="form-control" placeholder="Enter your account number">
          </div>
          <div class="mb-3">
            <label class="form-label">IFSC Code</label>
            <input type="text" class="form-control" placeholder="Enter IFSC code">
          </div>
          <p class="small text-muted">Please ensure the account details are correct for successful transfer.</p>
        </div>

        <div class="mb-3">
          <label class="form-label">Amount</label>
          <div class="input-group">
            <span class="input-group-text">₹</span>
            <input type="number" class="form-control" placeholder="₹699" value="₹699" disabled required>
          </div>
        </div>

        <div class="d-grid gap-2">
          <button class="btn btn-primary" id="rzp-button1">Pay</button>
          <button type="reset" class="btn btn-outline-secondary">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    const form = document.getElementById('paymentForm');
    const method = document.getElementById('paymentMethod');
    const card = document.getElementById('cardSection');
    const upi = document.getElementById('upiSection');
    const bank = document.getElementById('bankSection');

    method.addEventListener('change', () => {
      card.classList.add('d-none');
      upi.classList.add('d-none');
      bank.classList.add('d-none');

      if (method.value === 'card') card.classList.remove('d-none');
      else if (method.value === 'upi') upi.classList.remove('d-none');
      else if (method.value === 'bank') bank.classList.remove('d-none');
    });

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const alertBox = document.createElement('div');
      alertBox.className = 'alert alert-success position-fixed top-0 end-0 m-3';
      alertBox.style.zIndex = 1080;
      alertBox.textContent = 'Payment processed successfully (demo)';
      document.body.appendChild(alertBox);
      setTimeout(() => alertBox.remove(), 2500);
      form.reset();
    });
var options = {
    "key": "rzp_test_RTeTF7mpOuZCjH", // Enter the Key ID generated from the Dashboard
    "amount": "500", // Amount is in currency subunits. 
    "currency": "INR",
    "name": "Acme Corp", //your business name
    "description": "Test Transaction",
    "image": "https://example.com/your_logo",
    "order_id": "rzp_test_RTeTF7mpOuZCjH", // This is a sample Order ID. Pass the `id` obtained in the response of Step 1
    "callback_url": "https://eneqd3r9zrjok.x.pipedream.net/",
    "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
        "name": "Gaurav Kumar", //your customer's name
        "email": "gaurav.kumar@example.com",
        "contact": "+919876543210" //Provide the customer's phone number for better conversion rates 
    },
    "notes": {
        "address": "Eduooze Office"
    },
    "theme": {
        "color": "#3399cc"
    }
};
var rzp1 = new Razorpay(options);
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>
</body>
</html>
