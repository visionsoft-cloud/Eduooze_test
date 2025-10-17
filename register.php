<?php
require 'db.php';
session_start();
$sponsor_id = $_GET['id'];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];


    //check registration
    $is_registered = false;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);  // 

    if ($stmt->rowCount() < 1) {
        echo "<script>alert('User not Registered')</script>";
        header("Location: 404.php");
        exit;
    }


    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT * FROM users2 WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);  // ✅ two placeholders, two parameters

    if ($stmt->rowCount() > 0) {
        echo "Username or Email already exists!";
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users2 (username, email, password, sponsor_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $hashedPassword, $sponsor_id]);  // ✅ three placeholders, three parameters

    echo "Registration successful. <a href='login.php'>Login here</a>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Create your Username and Password</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" required class="form-control">
        </div>
        <button class="btn btn-primary">Submit</button>
    </form>
</div>
</body>
</html>
