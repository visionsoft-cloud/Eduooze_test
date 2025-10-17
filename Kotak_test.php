<?php
$servername = "localhost";
$username = "root"; // your DB username
$password = "";     // your DB password
$database = "eduooze_test"; // your DB name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sponsor_id = $_GET['id'];
// ================== FORM SUBMISSION HANDLER ==================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $test = $_POST['test'];
  $name = $_POST['name'];
  $state = $_POST['state'];
  $city = $_POST['city'];
  $dob = $_POST['dob'];
  $mobile = $_POST['mobile'];
  $email = $_POST['email'];
  

  // Basic validation
  if (!empty($name) && !empty($dob) && !empty($mobile) && !empty($email)) {
      
      // Insert into database
      $sql = "INSERT INTO users (test, name, state, city, dob, mobile, email, created_at, sponsor_id)
              VALUES ('$test','$name', '$state', '$city', '$dob', '$mobile', '$email', NOW(), '$sponsor_id')";

      if ($conn->query($sql) === TRUE) {
          // Store user ID in session
          session_start();
          $_SESSION['user_id'] = $conn->insert_id;

          // Redirect to payment page
          header("Location: payments/checkout.php");
          exit();
      } else {
          echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
      }
  } else {
      echo "<div class='alert alert-warning'>Please fill all required fields.</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    /* Custom Styles */
    .navbar {
      background: white; /* Bootstrap primary color */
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
     body {
      background: url('test_bg.jpg') no-repeat center center/cover;
      background-size: cover;
      height: 100vh;
      color: white;
      font-family: 'Poppins', sans-serif;
    }
    .overlay {
      background: rgba(0, 0, 0, 0.6);
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 110vh;
      z-index: 1;
    }
    .content {
      position: relative;
      z-index: 2;
      padding: 50px 0;
    }
    .info-box {
      background-color: #004aad;
      color: #fff;
      border-radius: 10px;
      padding: 15px;
      text-align: center;
      font-weight: 500;
    }
    .register-card {
      background-color: #fff;
      border-radius: 10px;
      color: #000;
      padding: 30px;
      box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
    }
    .register-card input, .register-card select {
      border-radius: 8px;
    }
    .register-card .btn-primary {
      background-color: #004aad;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      width: 100%;
    }
    .register-card .btn-primary:hover {
      background-color: #00398a;
    }
    footer a{
        color: white !important;
    }
     section {
      padding: 70px 0;
      color: black;
    }
    .section-title {
      text-align: center;
      margin-bottom: 50px;
      font-weight: 700;
      color: #e63946;
    }
    .feature-box {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 25px;
      transition: all 0.3s ease;
    }
    .feature-box:hover {
      transform: translateY(-5px);
    }
    .faq-item {
      margin-bottom: 15px;
    }
    .login-card {
width: 100%;
max-width: 420px;
border-radius: 12px;
box-shadow: 0 8px 30px rgba(34, 41, 47, 0.15);
overflow: hidden;
background: blue !important;
    }
    .modal-title, .form-label{
      color: #004aad;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">MockTestPro</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav me-3">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Tests</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
        <a href="#" class="btn btn-login"  data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
      </div>
    </div>
  </nav>

  <!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="loginModalLabel">Login to your account</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<form id="loginForm" novalidate>
<div class="mb-3">
<label for="inputEmail" class="form-label">Email address</label>
<input type="email" class="form-control" id="inputEmail" placeholder="you@example.com" required>
<div class="invalid-feedback">Please enter a valid email.</div>
</div>
<div class="mb-3 position-relative">
<label for="inputPassword" class="form-label">Password</label>
<div class="input-group">
<input type="password" class="form-control" id="inputPassword" placeholder="Enter your password" required aria-describedby="togglePassword">
<button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Toggle password visibility">
</button>
</div>
<div class="invalid-feedback">Please enter your password.</div>
</div>
<div class="mb-3 d-flex justify-content-between align-items-center">
</div>
<div class="d-grid gap-2">
<button type="submit" class="btn btn-primary">Login</button>
<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
</div>
</form>
</div>
</div>
</div>
</div>

  <!-- Hero Section -->
     <div class="overlay"></div>

  <div class="container content">
    <div class="row align-items-center">
      <!-- Left Section -->
      <div class="col-lg-7 mb-5 mb-lg-0">
        <h1 class="fw-bold display-5">KICKSTART YOUR <span class="text-warning">BANKING JOURNEY</span></h1>
        <p class="lead mt-3"> Prepare for your dream job with the <strong>Kotak Bank Test Series</strong> — a structured online practice program 
          designed to help candidates crack Kotak Bank’s recruitment exams with confidence. 
          Gain access to mock tests, sectional quizzes, and detailed performance analytics curated by banking experts.</p>

        <div class="row mt-4 g-3">
          <div class="col-md-6">
            <div class="info-box">
             50+ Full-Length Mock Tests <br><small>*Latest Pattern Based</small>
            </div>
          </div>
          <div class="col-md-6">
            <div class="info-box">
            Detailed Performance Analysis
            </div>
          </div>
          <div class="col-md-6">
            <div class="info-box">
              Covers Quant, Reasoning, English & GK
            </div>
          </div>
          <div class="col-md-6">
            <div class="info-box">
              Validity: 6 Months Access
            </div>
          </div>
        </div>

        <p class="mt-4 text-danger fw-bold">
          Available for All India Location**
        </p>
        <p class="small">**You can practice anytime, anywhere from any device using your registered email ID.</p>
      </div>

      <!-- Right Form Section -->
      <div class="col-lg-5">
        <div class="register-card">
             <h4 class="mb-3 text-center fw-bold">Register for Kotak Bank Test Series</h4>
          <form>
        

            <div class="mb-3">
              <label class="form-label">Enter Your Name*</label>
              <input type="text" class="form-control" placeholder="Enter your first name" name="name">
            </div>


            <div class="mb-3">
              <label class="form-label">Select State</label>
              <select class="form-select" name="state">
                <option>Select State</option>
                <option>Bihar</option>
                <option>Delhi</option>
                <option>Maharashtra</option>
                <option>Tamil Nadu</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Select City</label>
              <select class="form-select" name="city">
                <option>Select City</option>
                <option>Patna</option>
                <option>Mumbai</option>
                <option>Chennai</option>
                <option>Delhi</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Date of Birth*</label>
              <input type="date" class="form-control" name="dob">
            </div>

            <div class="mb-3">
              <label class="form-label">Mobile Number*</label>
              <div class="input-group">
                <span class="input-group-text">+91</span>
                <input type="tel" class="form-control" placeholder="Mobile Number" name="mobile">
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label">Email*</label>
              <input type="email" class="form-control" placeholder="Enter your email" name="email">
            </div>

            <button class="btn btn-primary">Register</button>
          </form>
        </div>
      </div>
    </div>
  </div>
   <section>
    <div class="container">
      <h2 class="section-title">About the Kotak Bank Test Series</h2>
      <p class="text-center text-muted mx-auto" style="max-width: 800px;">
        The Kotak Bank Test Series is a specialized online assessment program created to help aspirants 
        excel in Kotak Bank’s recruitment exams. Each mock test is designed according to the latest exam 
        pattern and difficulty level, helping candidates improve speed, accuracy, and confidence.
      </p>
    </div>
  </section>

  <!-- Key Features -->
  <section class="bg-light">
    <div class="container">
      <h2 class="section-title">Key Features</h2>
      <div class="row g-4">
        <div class="col-md-4"><div class="feature-box"><h5>Real Exam Simulation</h5><p>Experience the exact format and timing of the actual Kotak Bank recruitment exam.</p></div></div>
        <div class="col-md-4"><div class="feature-box"><h5>Detailed Reports</h5><p>Analyze your performance with topic-wise and percentile-based analytics.</p></div></div>
        <div class="col-md-4"><div class="feature-box"><h5>Adaptive Practice</h5><p>AI-based difficulty adjustment helps you improve steadily.</p></div></div>
        <div class="col-md-4"><div class="feature-box"><h5>Instant Solutions</h5><p>Get detailed explanations for every question immediately after submission.</p></div></div>
        <div class="col-md-4"><div class="feature-box"><h5>Mobile Friendly</h5><p>Attempt tests anytime, anywhere from mobile, tablet, or laptop.</p></div></div>
        <div class="col-md-4"><div class="feature-box"><h5>Regular Updates</h5><p>Stay updated with the latest Kotak exam pattern & question trends.</p></div></div>
      </div>
    </div>
  </section>

  <!-- Syllabus Section -->
  <section>
    <div class="container">
      <h2 class="section-title">Test Syllabus & Coverage</h2>
      <div class="row">
        <div class="col-md-6">
          <ul>
            <li>Quantitative Aptitude – Arithmetic, Data Interpretation, Simplification</li>
            <li>Reasoning Ability – Puzzles, Coding-Decoding, Logical Reasoning</li>
            <li>English Language – Grammar, Comprehension, Vocabulary</li>
          </ul>
        </div>
        <div class="col-md-6">
          <ul>
            <li>General Awareness – Banking Awareness, Current Affairs</li>
            <li>Computer Knowledge – Basic IT & Internet Concepts</li>
            <li>Mock Interview Guidance – Personality Test Tips</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- How to Enroll -->
  <section class="bg-light">
    <div class="container text-center">
      <h2 class="section-title">How to Enroll</h2>
      <div class="row justify-content-center">
        <div class="col-md-8">
          <ol class="text-start">
            <li>Fill the registration form above with your details.</li>
            <li>Verify your email and mobile number.</li>
            <li>Receive your login credentials via email.</li>
            <li>Access your dashboard and start attempting mock tests.</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section>
    <div class="container">
      <h2 class="section-title">Frequently Asked Questions</h2>
      <div class="accordion" id="faqAccordion">
        <div class="accordion-item faq-item">
          <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">Is this test series based on the latest Kotak exam pattern?</button></h2>
          <div id="q1" class="accordion-collapse collapse show"><div class="accordion-body">Yes, all mock tests are designed following the latest Kotak Bank exam syllabus and pattern.</div></div>
        </div>
        <div class="accordion-item faq-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">Can I attempt tests on mobile?</button></h2>
          <div id="q2" class="accordion-collapse collapse"><div class="accordion-body">Yes, the platform is fully mobile-optimized. You can attempt tests anytime, anywhere.</div></div>
        </div>
        <div class="accordion-item faq-item">
          <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">Will I get instant results?</button></h2>
          <div id="q3" class="accordion-collapse collapse"><div class="accordion-body">Yes, you’ll receive your score, rank, and detailed solutions immediately after submission.</div></div>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-dark text-light pt-5 pb-4">
  <div class="container">
    <div class="row">
      <!-- Logo and Description -->
      <div class="col-md-4 mb-4">
        <h4 class="fw-bold text-uppercase">Eduooze Skill</h4>
        <p class="text-muted small" style="color: white !important;;">
          Your trusted platform to prepare for top bank exams like ICICI PO, HDFC Assistant Manager, Axis RM, and more.
          Practice with real exam-level mock tests and analytics to boost your confidence.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-semibold mb-3">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#home" class="footer-link text-decoration-none">Home</a></li>
          <li><a href="#tests" class="footer-link text-decoration-none">Mock Tests</a></li>
          <li><a href="#about" class="footer-link text-decoration-none">About Us</a></li>
          <li><a href="#contact" class="footer-link text-decoration-none">Contact</a></li>
          <li><a href="#" class="footer-link text-decoration-none">Privacy Policy</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-semibold mb-3">Contact</h5>
        <ul class="list-unstyled">
          <li><i class="bi bi-geo-alt-fill me-2"></i> Patna, Bihar, India</li>
          <li><i class="bi bi-envelope-fill me-2"></i> support@mocktest.in</li>
          <li><i class="bi bi-telephone-fill me-2"></i> +91 98765 43210</li>
        </ul>
      </div>

      <!-- Social Media -->
      <div class="col-md-2 mb-4">
        <h5 class="fw-semibold mb-3">Follow Us</h5>
        <div class="d-flex gap-3">
          <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>

    <hr class="border-secondary">

    <!-- Copyright -->
    <div class="text-center text-muted small color-white" style="color: white !important;;">
      © 2025 Eduooze Skill. All Rights Reserved. | Designed with ❤️ by Vikash Singh
    </div>
  </div>
</footer>

 

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
     window.addEventListener("scroll", function() {
      const navbar = document.querySelector(".navbar");
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
    });
  </script>
</body>
</html>