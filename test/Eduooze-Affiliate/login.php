<?php
// login.php
session_start();
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT id,name,password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($user = $stmt->fetch()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: dashboard.php'); exit;
        } else $err = "Invalid credentials.";
    } else $err = "No user found.";
}
?>
<form method="POST">
  <input name="email" type="email" required placeholder="Email">
  <input name="password" type="password" required placeholder="Password">
  <button>Login</button>
</form>
<?php if (!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
