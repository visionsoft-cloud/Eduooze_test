<?php
// config.php
// Keep this file outside webroot or protect it
define('RAZORPAY_KEY_ID', 'rzp_test_RTeTF7mpOuZCjH');
define('RAZORPAY_KEY_SECRET', 'MZOs81VmuGhJNobFaEabD1nO');

// DB (PDO) example
$dsn = "mysql:host=localhost;dbname=eduooze_affiliate;charset=utf8mb4";
$db_user = "root";
$db_pass = "";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo "DB Connection failed: " . $e->getMessage();
    exit;
}
