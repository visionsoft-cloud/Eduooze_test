<?php
include('auth.php');
include('db.php');

$user = $_SESSION['username']; 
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
     Section:nth-child(odd){
            background: url("bg.jpg");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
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
   .sidebar {
      height: 100vh;
      background-color: #e63946;
      color: white;
      padding-top: 20px;
      position: fixed;
      width: 250px;
    }
    .sidebar h4 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px 25px;
      border-radius: 8px;
      transition: background 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #bf2a34;
    }

    /* Main Content */
    .main-content {
      margin-left: 250px;
      padding: 30px;
    }

    /* Navbar */
    .topbar {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .progress-bar {
      background-color: #e63946;
    }

    footer {
      text-align: center;
      padding: 20px;
      margin-top: 30px;
    background: transparent;
    }

    @media (max-width: 992px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
      }
      .main-content {
        margin-left: 0;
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
          <li class="nav-item"><a class="nav-link" href="#">Test</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Income</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Profile</a></li>
        </ul>
        <a href="logout.php" class="btn btn-login">Logout</a>
      </div>
    </div>
  </nav>

 <div class="sidebar">
    <h4>ICICI Test Series</h4>
    <a href="#" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="mytest.php"><i class="bi bi-journal-text me-2"></i> My Tests</a>
    <a href="#"><i class="bi bi-bar-chart-line me-2"></i> Performance</a>
    <a href="#"><i class="bi bi-trophy me-2"></i>Leaderboard</a>
    <a href="#"><i class="bi bi-person-lines-fill me-2"></i>My Refferals</a>
    <a href="#"><i class="bi bi-gear me-2"></i> Settings</a>
    <a href="#" class="text-warning mt-4"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Top Navbar -->
    <div class="topbar">
      <h5>Welcome, <strong> <?php echo $user; ?> </strong></h5>
      <div class="d-flex align-items-center">
        <i class="bi bi-bell me-3 fs-5 text-secondary"></i>
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="40" height="40" class="rounded-circle">
      </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <h6>Total Tests</h6>
          <h3>25</h3>
          <p class="text-muted small mb-0">Mock + Sectional</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <h6>Completed</h6>
          <h3>18</h3>
          <p class="text-muted small mb-0">72% Completed</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <h6>Average Score</h6>
          <h3>78%</h3>
          <p class="text-muted small mb-0">Across all tests</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 text-center">
          <h6>Rank</h6>
          <h3>#15</h3>
          <p class="text-muted small mb-0">Among 1200 Students</p>
        </div>
      </div>
    </div>

    <!-- Progress & Upcoming Tests -->
    <div class="row mt-4 g-4">
      <div class="col-lg-8">
        <div class="card p-4">
          <h5 class="mb-3">Your Overall Progress</h5>
          <div class="mb-3">
            <label>Quantitative Aptitude</label>
            <div class="progress">
              <div class="progress-bar" style="width: 80%">80%</div>
            </div>
          </div>
          <div class="mb-3">
            <label>Reasoning Ability</label>
            <div class="progress">
              <div class="progress-bar" style="width: 75%">75%</div>
            </div>
          </div>
          <div class="mb-3">
            <label>English Language</label>
            <div class="progress">
              <div class="progress-bar" style="width: 68%">68%</div>
            </div>
          </div>
          <div class="mb-3">
            <label>General Awareness</label>
            <div class="progress">
              <div class="progress-bar" style="width: 60%">60%</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card p-4">
          <h5>Upcoming Tests</h5>
          <ul class="list-group list-group-flush mt-3">
            <li class="list-group-item">Mock Test #19 – <small>10 Oct, 2025</small></li>
            <li class="list-group-item">Quant Sectional Test – <small>12 Oct, 2025</small></li>
            <li class="list-group-item">Reasoning Practice – <small>14 Oct, 2025</small></li>
            <li class="list-group-item">English Mock – <small>16 Oct, 2025</small></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Recent Test Results -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card p-4">
          <h5>Recent Test Results</h5>
          <table class="table table-striped mt-3">
            <thead class="table-light">
              <tr>
                <th>Test Name</th>
                <th>Date</th>
                <th>Score</th>
                <th>Accuracy</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Mock Test #17</td>
                <td>03 Oct 2025</td>
                <td>82%</td>
                <td>88%</td>
                <td><span class="badge bg-success">Passed</span></td>
              </tr>
              <tr>
                <td>English Sectional</td>
                <td>01 Oct 2025</td>
                <td>74%</td>
                <td>80%</td>
                <td><span class="badge bg-success">Passed</span></td>
              </tr>
              <tr>
                <td>Reasoning Test #15</td>
                <td>28 Sep 2025</td>
                <td>69%</td>
                <td>75%</td>
                <td><span class="badge bg-warning text-dark">Average</span></td>
              </tr>
              <tr>
                <td>Quant Mock #14</td>
                <td>25 Sep 2025</td>
                <td>55%</td>
                <td>60%</td>
                <td><span class="badge bg-danger">Needs Work</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
<footer class="text-dark pt-5 pb-4">
  <div class="container">
    <div class="row">
      <!-- Logo and Description -->
      <div class="col-md-4 mb-4">
        <h4 class="fw-bold text-uppercase">Eduooze Skill</h4>
        <p class="text-muted">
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
    <div class="text-center text-muted">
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