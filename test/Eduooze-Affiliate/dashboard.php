<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT referral_code FROM users WHERE id=?");
$stmt->execute([$user_id]);
$code = $stmt->fetchColumn();

$products = $pdo->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php foreach ($products as $product): ?>
    <p>
        <?php echo $product['name']; ?> - ₹<?php echo $product['price']; ?><br>
        <input type="text" value="https://yourdomain.com/product.php?id=<?php echo $product['id']; ?>&ref=<?php echo $code; ?>" readonly style="width:100%;">
    </p>
<?php endforeach; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
      .navbar {
      background: transparent; /* Bootstrap primary color */
    }
     .nav-link {
      color: black !important;
      font-size: 18px;
      font-weight: 600;
    }
    .navbar-brand{
        color: #165db9;
        font-size: 32px;
    }
    .nav-link:hover {
      color: #165db9 !important; /* Light blue hover */
    }
     .navbar.scrolled {
      background-color: #ffffff !important;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .navbar.scrolled .btn-login{
      background: #0d6efd;
      color: white;
    } 
    .btn-login {
      background-color: white;
      color: #0d6efd;
      border-radius: 20px;
      padding: 5px 15px;
      transition: all 0.3s ease;
    }
    .btn-login:hover {
      background-color: #e2e6ea;
    }
     .hero-section {
      padding: 80px 0;
    }

    .hero-title {
      font-size: 48px;
      font-weight: 700;
      color: #0f172a;
    }

    .hero-title span {
      color: #2563eb;
    }

    .hero-subtext {
      color: #475569;
      font-size: 18px;
      margin-top: 15px;
      margin-bottom: 30px;
    }

    .search-bar {
      display: flex;
      align-items: center;
      background: white;
      border-radius: 50px;
      padding: 5px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      max-width: 450px;
    }

    .search-bar input {
      border: none;
      outline: none;
      flex: 1;
      padding: 10px 20px;
      border-radius: 50px;
    }

    .search-bar button {
      background: #2563eb;
      border: none;
      color: white;
      border-radius: 50px;
      padding: 10px 25px;
      transition: background 0.3s ease;
    }

    .search-bar button:hover {
      background: #1e40af;
    }

    .stats {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 40px;
    }

    .stat-box {
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      border-radius: 15px;
      padding: 15px 25px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .stat-box:hover {
      transform: translateY(-5px);
    }

    .stat-number {
      color: #2563eb;
      font-weight: 700;
      font-size: 20px;
    }

    .stat-text {
      color: #475569;
      font-size: 14px;
    }

    .hero-img {
      max-width: 100%;
      border-radius: 50%;
      background: #e2e8f0;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    @media (max-width: 992px) {
      .hero-title {
        font-size: 36px;
      }
      .hero-section {
        text-align: center;
      }
      .search-bar {
        margin: 0 auto;
      }
      .stats {
        justify-content: center;
      }
    }
     .offer-section {
      padding: 80px 0;
      background: #f9fbff;
    }

    .offer-title {
      font-weight: 700;
      font-size: 36px;
      color: #0f172a;
      text-align: center;
      margin-bottom: 50px;
    }

    .offer-card {
      background: #ffffff;
      border-radius: 16px;
      padding: 30px 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      height: 100%;
    }

    .offer-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .offer-icon {
      font-size: 40px;
      color: #2563eb;
      background: #eef4ff;
      padding: 15px;
      border-radius: 12px;
      display: inline-block;
      margin-bottom: 20px;
    }

    .offer-card h5 {
      font-weight: 600;
      color: #0f172a;
    }

    .offer-card p {
      color: #475569;
      font-size: 15px;
      margin-top: 10px;
    }

    @media (max-width: 768px) {
      .offer-card {
        margin-bottom: 25px;
      }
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

    .test-card h5 {
      font-weight: 600;
      color: #0f172a;
      margin: 0;
    }

    .test-card p {
      color: #475569;
      font-size: 15px;
      margin-bottom: 15px;
    }

    .test-details {
      font-size: 14px;
      color: #64748b;
      margin-bottom: 15px;
    }

    .test-details i {
      color: #2563eb;
      margin-right: 5px;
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
  </style>
</head>
<body>
      <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">MockTestPro</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav me-3">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#test">Tests</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
        <a href="#" class="btn btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
      </div>
    </div>
  </nav>
    <!-- Tests Section -->
<section class="test-section" id="test">
  <div class="container">
    <h2 class="test-title">Your Refferal Links</h2>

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if ($code): ?>
  const userId = "<?= $code ?>";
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




