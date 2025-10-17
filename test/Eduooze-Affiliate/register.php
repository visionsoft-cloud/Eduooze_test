<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $sponsor = isset($_GET['ref']) ? $_GET['ref'] : null;

    // Check sponsor id from referral code
    $sponsor_id = null;
    if ($sponsor) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE referral_code = ?");
        $stmt->execute([$sponsor]);
        $sponsor_user = $stmt->fetch();
        if ($sponsor_user) {
            $sponsor_id = $sponsor_user['id'];
        }
    }

    // Generate unique referral code
    $referral_code = substr(md5(uniqid($email, true)), 0, 8);

    $stmt = $pdo->prepare("INSERT INTO users (name,email,password,sponsor_id,referral_code) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$email,$password,$sponsor_id,$referral_code]);

    $_SESSION['user_id'] = $pdo->lastInsertId();
    header("Location: dashboard.php");
}
?>
