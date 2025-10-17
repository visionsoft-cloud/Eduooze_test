<?php
include('db.php');
function sayHello() {
    echo "Hello, World!";
}

function checkLogin($email, $password) {
    global $conn;

    // Prevent SQL Injection
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Start session and store user info
            session_start();
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            return true; // ✅ Login success
        } else {
            return false; // ❌ Wrong password
        }
    } else {
        return false; // ❌ No user found
    }

    $stmt->close();
} 
?>


register user 


check result 



