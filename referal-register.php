<?php
// Database connection
$host = 'localhost';
$dbname = 'your_database_name';
$username = 'your_mysql_username';
$password = 'your_mysql_password';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get form data (example)
    $username = $_POST['username'];
    $income = 0;
    $withdraw = 0;
    $balance = 0;

      // Step 1: Check if username exists in user2 table
    $checkUser = $conn->prepare("SELECT * FROM user2 WHERE username = :username");
    $checkUser->bindParam(':username', $username);
    $checkUser->execute();

    if ($checkUser->rowCount() == 0) {
        // Username not found
        echo "<script>alert('Invalid username'); window.history.back();</script>";
        exit;
    }

    // Prepare SQL query
    $sql = "INSERT INTO wallet (username, income, withdraw, balance) 
            VALUES (:username, :income, :withdraw, :balance)";
    
    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':income', $income);
    $stmt->bindParam(':withdraw', $withdraw);
    $stmt->bindParam(':balance', $balance);

    // Execute query
    $stmt->execute();

    echo "✅ Data inserted successfully!";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MockTestPro - Refer and Earn</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --accent-orange: #f97316;
      --accent-purple: #8b5cf6;
      --text-light: #fff;
      --bg-light: #f8f9fa;
    }
    body {
      font-family: 'Arial', sans-serif;
      background: var(--bg-light);
      color: #333;
    }
    .hero {
      background: var(--accent-orange);
      color: var(--text-light);
      padding: 100px 0;
    }
    .hero h1 {
      font-size: 3.5rem;
      font-weight: bold;
    }
    .btn-custom {
      background: rgba(255,255,255,0.2);
      border: 2px solid var(--text-light);
      color: var(--text-light);
      padding: 15px 30px;
      border-radius: 50px;
      transition: all 0.3s;
    }
    .btn-custom:hover {
      background: rgba(255,255,255,0.3);
      text-decoration: none;
    }
    .test-section {
      padding: 80px 0;
      background-color: #ffffff;
    }
    .test-title {
      font-weight: 700;
      font-size: 36px;
      color: #0f172a;
      text-align: center;
      margin-bottom: 50px;
    }
    .test-card {
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      padding: 25px;
      transition: all 0.3s ease;
      height: 100%;
    }
    .test-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .test-header {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }
    .test-icon {
      background: #eef4ff;
      color: #2563eb;
      font-size: 28px;
      border-radius: 12px;
      padding: 12px;
      margin-right: 15px;
    }
    .btn-test {
      background: #2563eb;
      color: white;
      border: none;
      border-radius: 50px;
      padding: 8px 20px;
      transition: all 0.3s ease;
      font-size: 15px;
    }
    .btn-test:hover {
      background: #1e40af;
    }
    .navbar li a {
      font-size: 18px;
    }
    .navbar.scrolled {
      background-color: #ffffff !important;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .refer-steps {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
    }
    .step {
      flex: 1 1 200px;
      margin: 20px;
      text-align: center;
    }
    .step i {
      font-size: 3rem;
      color: var(--accent-orange);
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#"><i class="fas fa-graduation-cap me-2"></i>MockTestPro</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>

        <?php if ($id): ?>
          <li class="nav-item">
            <a class="nav-link btn btn-outline-danger ms-2" href="logout.php">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero text-center">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1>Refer and Earn with MockTestPro</h1>
        <p>Buy affordable mock tests and earn money by referring friends!</p>

        <?php if ($id): ?>
          <a href="#test" class="btn btn-warning">View Tests</a>
        <?php else: ?>
          <a class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#registerModal">Join Now</a>
        <?php endif; ?>
      </div>

      <div class="col-md-6">
        <img src="images/refer.jpg" alt="Refer" class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="registerModalLabel">Referral Registration</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <!-- Optional success/error messages -->
        <?php if (!empty($register_error)) echo "<div class='alert alert-danger'>$register_error</div>"; ?>
        <?php if (!empty($register_success)) echo "<div class='alert alert-success'>$register_success</div>"; ?>

        <form method="POST" action="register.php">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="password" name="password" class="form-control" placeholder="Create a password" required>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-success">Register</button>
          </div>
        </form>

        <div class="text-center mt-3">
          <p class="mb-0">Already have an account? 
            <a href="#" class="text-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Login here</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($id): ?>
<!-- Tests Section -->
<section class="test-section" id="test">
  <div class="container">
    <h2 class="test-title">Share Our Mock Tests</h2>

    <div class="row g-4">
      <?php
      $tests = [
        ['ICICI Bank Test', 'icici_test.php'],
        ['HDFC Assistant Manager Test', 'hdfc_test.php'],
        ['Axis Bank RM Test', 'axis_test.php'],
        ['Kotak Assistant Manager Test', 'kotak_test.php'],
        ['SBI Test', 'sbi_test.php'],
        ['IDFC Test', 'idfc_test.php']
      ];
      $i = 1;
      foreach ($tests as $test):
      ?>
      <div class="col-md-6 col-lg-4">
        <div class="test-card">
          <div class="test-header">
            <div class="test-icon"><i class="bi bi-bank2"></i></div>
            <h5><?= $test[0] ?></h5>
          </div>
          <p>Share this test with your friends and earn rewards.</p>
          <button id="copyBtn<?= $i ?>" class="btn-test w-100">Copy Link</button>
        </div>
      </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>
<?php else: ?>
<div class="alert alert-warning mt-4 text-center">
  Please <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">login</a> to view available tests.
</div>
<?php endif; ?>

<!-- Refer & Earn Section -->
<section id="refer" class="section-padding" style="background: var(--primary-gradient); color: var(--text-light);">
  <div class="container">
    <h2 class="text-center mb-5">Refer and Earn</h2>
    <div class="refer-steps">
      <div class="step"><i class="fas fa-share-alt"></i><h5>Share Link</h5><p>Generate and share your referral link.</p></div>
      <div class="step"><i class="fas fa-user-plus"></i><h5>Friend Joins</h5><p>Your friend signs up and purchases.</p></div>
      <div class="step"><i class="fas fa-dollar-sign"></i><h5>Earn Money</h5><p>Get paid instantly to your wallet.</p></div>
    </div>
    <div class="text-center mt-5">
      <h5>Your Coupon Code</h5>
      <div class="refer-link bg-white text-dark p-3 rounded-3 d-inline-block">
        <strong id="couponCode"><?= strtoupper($id ?: 'REFER20') ?></strong>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4">
  <p>&copy; 2025 MockTestPro. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if ($id): ?>
  const userId = "<?= $id ?>";
  const tests = ["icici_test.php", "hdfc_test.php", "axis_test.php", "kotak_test.php", "sbi_test.php", "idfc_test.php"];

  tests.forEach((test, index) => {
    const btn = document.getElementById(`copyBtn${index + 1}`);
    if (btn) {
      btn.addEventListener("click", () => {
        const link = `http://localhost/Eduooze_test/${test}?ref=${userId}`;
        navigator.clipboard.writeText(link)
          .then(() => alert("Referral link copied to clipboard!"))
          .catch(err => alert("Failed to copy link: " + err));
      });
    }
  });
<?php endif; ?>

  window.addEventListener("scroll", function() {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) navbar.classList.add("scrolled");
    else navbar.classList.remove("scrolled");
  });
</script>
</body>
</html>
