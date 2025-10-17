<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users2 WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mock Test Website</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    /* Custom Styles */
    body{
        background-image: url("bg.jpg");
    }
     /* Section:nth-child(3){
            background: url("bg.jpg");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        } */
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
    footer a{
        color: white !important;
    }
    .navbar-brand{
      color: blue !important;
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
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#test">Tests</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
        <a href="#" class="btn btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
      </div>
    </div>
  </nav>
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="loginModalLabel">Student Login</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">

        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST" action="">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-primary">Login</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


  <!-- Hero Section -->
     <section class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <!-- Left content -->
        <div class="col-lg-6">
          <h1 class="hero-title">Welcome to <span>MockTestPro</span>. <br>Prepare with Confidence.</h1>
          <p class="hero-subtext">Excel in every exam with our high-yield MCQs and expert-curated mock tests.</p>

         

          <div class="stats">
            <div class="stat-box">
              <div class="stat-number">500+</div>
              <div class="stat-text">Banking Tests</div>
            </div>
            <div class="stat-box">
              <div class="stat-number">100K+</div>
              <div class="stat-text">Online Students</div>
            </div>
            <div class="stat-box">
              <div class="stat-number">100+</div>
              <div class="stat-text">Satisfied Students</div>
            </div>
          </div>
        </div>

        <!-- Right Image -->
        <div class="col-lg-6 text-center mt-5 mt-lg-0">
          <img src="hero.png" alt="student" class="hero-img img-fluid">
        </div>
      </div>
    </div>
  </section>
  <section id="refer" class="bg-light py-5">
    <div class="container text-center">
      <h2>Refer & Earn Rewards 🎁</h2>
      <p>Invite your friends to join and earn <b>commission</b> for every successful signup!</p>
        <a href="referal-register.php" class="btn btn-primary">Know More</a>
    </div>
  </section>

   <section class="offer-section">
    <div class="container">
      <h2 class="offer-title">What We Offer</h2>

      <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="offer-card text-center">
            <div class="offer-icon">
              <i class="bi bi-flask"></i>
            </div>
            <h5>Live Tests</h5>
            <p>Register for the exam you want to appear. You can register in a single click for the exam of your choice from the dashboard.</p>
          </div>
        </div>

        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="offer-card text-center">
            <div class="offer-icon">
              <i class="bi bi-question-circle"></i>
            </div>
            <h5>High Yield Questions</h5>
            <p>Take live tests on time or attempt missed tests from your dashboard. Exam links appear only when they’re live.</p>
          </div>
        </div>

        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="offer-card text-center">
            <div class="offer-icon">
              <i class="bi bi-graph-up"></i>
            </div>
            <h5>Insightful Analytics</h5>
            <p>Dashboard insights help you analyze your performance. Everything you do is tracked to improve your preparation.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
   <section class="test-section" id="test">
    <div class="container">
      <h2 class="test-title">Explore Our Mock Tests</h2>

      <div class="row g-4">
        <!-- ICICI PO Test -->
        <div class="col-md-6 col-lg-3">
          <div class="test-card">
            <div class="test-header">
              <div class="test-icon"><i class="bi bi-bank2"></i></div>
              <h5>ICICI Bank Test</h5>
            </div>
            <p>Prepare for the ICICI Probationary Officer program with aptitude, reasoning, and personality test modules.</p>
            <div class="test-details">
              <p><i class="bi bi-clock"></i>Duration: 60 min</p>
              <p><i class="bi bi-question-circle"></i>Questions: 80</p>
              <p><i class="bi bi-bar-chart"></i>Level: Moderate</p>
            </div>
            <a href="icici_test.php" class="btn-test w-100">Explore Now</a>
          </div>
        </div>

        <!-- HDFC Assistant Manager Test -->
        <div class="col-md-6 col-lg-3">
          <div class="test-card">
            <div class="test-header">
              <div class="test-icon"><i class="bi bi-briefcase"></i></div>
              <h5>HDFC Assistant Manager Test</h5>
            </div>
            <p>Evaluate your skills in English, quantitative aptitude, and general awareness for HDFC Bank’s entry programs.</p>
            <div class="test-details">
              <p><i class="bi bi-clock"></i>Duration: 45 min</p>
              <p><i class="bi bi-question-circle"></i>Questions: 60</p>
              <p><i class="bi bi-bar-chart"></i>Level: Easy–Moderate</p>
            </div>
            <a href="hdfc_test.php" class="btn-test w-100">Explore Now</a>
          </div>
        </div>

        <!-- Axis RM Test -->
        <div class="col-md-6 col-lg-3">
          <div class="test-card">
            <div class="test-header">
              <div class="test-icon"><i class="bi bi-diagram-3"></i></div>
              <h5>Axis Bank RM Test</h5>
            </div>
            <p>Test your knowledge of customer relationship management, banking awareness, and communication skills.</p>
            <div class="test-details">
              <p><i class="bi bi-clock"></i>Duration: 50 min</p>
              <p><i class="bi bi-question-circle"></i>Questions: 70</p>
              <p><i class="bi bi-bar-chart"></i>Level: Moderate–Hard</p>
            </div>
            <a href="axis_test.php" class="btn-test w-100">Explore Now</a>
          </div>
        </div>

        <!-- Kotak Assistant Manager Test -->
        <div class="col-md-6 col-lg-3">
          <div class="test-card">
            <div class="test-header">
              <div class="test-icon"><i class="bi bi-person-badge"></i></div>
              <h5>Kotak Assistant Manager Test</h5>
            </div>
            <p>Assess your logical reasoning, English comprehension, and customer-handling scenarios for Kotak roles.</p>
            <div class="test-details">
              <p><i class="bi bi-clock"></i>Duration: 40 min</p>
              <p><i class="bi bi-question-circle"></i>Questions: 50</p>
              <p><i class="bi bi-bar-chart"></i>Level: Moderate</p>
            </div>
            <a href="Kotak_test.php" class="btn-test w-100">Explore Now</a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="test-card">
            <div class="test-header">
              <div class="test-icon"><i class="bi bi-person-badge"></i></div>
              <h5>SBI Test</h5>
            </div>
            <p>Assess your logical reasoning, English comprehension, and customer-handling scenarios for SBI roles.</p>
            <div class="test-details">
              <p><i class="bi bi-clock"></i>Duration: 40 min</p>
              <p><i class="bi bi-question-circle"></i>Questions: 50</p>
              <p><i class="bi bi-bar-chart"></i>Level: Moderate</p>
            </div>
            <a href="sbi_test.php" class="btn-test w-100">Explore Now</a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="test-card">
            <div class="test-header">
              <div class="test-icon"><i class="bi bi-person-badge"></i></div>
              <h5>IDFC Test</h5>
            </div>
            <p>Assess your logical reasoning, English comprehension, and customer-handling scenarios for IDFC roles.</p>
            <div class="test-details">
              <p><i class="bi bi-clock"></i>Duration: 40 min</p>
              <p><i class="bi bi-question-circle"></i>Questions: 50</p>
              <p><i class="bi bi-bar-chart"></i>Level: Moderate</p>
            </div>
            <a href="idfc_test.php" class="btn-test w-100">Explore Now</a>
          </div>
        </div>
      </div>
    </div>
  </section>
<section id="testimonials" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">What Our Students Say</h2>
      <p class="text-muted">Hear from candidates who have successfully prepared with us.</p>
    </div>

    <div class="row g-4">
      <!-- Testimonial 1 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100 text-center">
          <img src="https://i.pravatar.cc/100?img=1" class="rounded-circle mx-auto mb-3" alt="Student 1">
          <h5 class="fw-bold">Riya Sharma</h5>
          <p class="text-primary mb-1">ICICI PO Candidate</p>
          <p class="text-muted mt-3">“The mock tests are very realistic and detailed. I gained confidence and improved my accuracy before my actual exam.”</p>
          <div class="text-warning">
            ★★★★★
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100 text-center">
          <img src="https://i.pravatar.cc/100?img=2" class="rounded-circle mx-auto mb-3" alt="Student 2">
          <h5 class="fw-bold">Aman Gupta</h5>
          <p class="text-primary mb-1">HDFC Assistant Manager</p>
          <p class="text-muted mt-3">“The analytics dashboard helped me identify my weak areas. The test format feels exactly like the real exam.”</p>
          <div class="text-warning">
            ★★★★★
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100 text-center">
          <img src="https://i.pravatar.cc/100?img=3" class="rounded-circle mx-auto mb-3" alt="Student 3">
          <h5 class="fw-bold">Neha Verma</h5>
          <p class="text-primary mb-1">Axis RM Test Taker</p>
          <p class="text-muted mt-3">“The platform is super easy to use. I loved the live tests feature that simulates real exam pressure.”</p>
          <div class="text-warning">
            ★★★★☆
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
     <!-- <section class="ads-section" style="height: 400px;">
    <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-6 text-center mt-5 mt-lg-0">
         <div class="box1">
            <div class="cirle">
                100%
            </div>
            <h1>Satisfaction</h1>
         </div>
         <div class="box2">
            1000+ Test
         </div>
         <div class="box3">
            <div class="profile">
                <img src="profile.jpg" alt="">
                <div>
                <h5>Raushan</h5>
                <p>Counsellor</p>
                </div>
                
            </div>
             <div class="profile">
                <img src="" alt="">
                <div>
                <h5>Raushan</h5>
                <p>Counsellor</p>
                </div>
                
            </div>
             <div class="profile">
                <img src="" alt="">
                <div>
                <h5>Raushan</h5>
                <p>Counsellor</p>
                </div>
                
            </div>
             <div class="profile">
                <img src="" alt="">
                <div>
                <h5>Raushan</h5>
                <p>Counsellor</p>
                </div>
                
            </div>
         </div>
        </div>
        <!-- Left content -->
        <!-- <div class="col-lg-6 right">
            <div class="container flex justify-content-center align-items-center">
<h1 class="mt-5">Let us handle the best</h1>
          <p class="hero-subtext">Excel in every exam with our high-yield MCQs and expert-curated mock tests.</p>
            </div>
          
        </div>
       
      </div>
    </div>
  </section> -->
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
          <li><a href="affiliate.php" class="footer-link text-decoration-none">Become Affiliate</a></li>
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
      const testimonialCarousel = document.querySelector('#testimonialCarousel');
  const carousel = new bootstrap.Carousel(testimonialCarousel, {
    interval: 1000,  // auto-slide every 4 seconds
    ride: 'carousel'
  });
  </script>
</body>
</html>

</body>
</html> 