 $check = $conn->query("SELECT * FROM results WHERE user_id = $user_id AND test_id = $test_id");
    if ($check->num_rows > 0) {
        echo "<script>alert('You have already attempted this test.'); window.location.href='dashboard.php';</script>";
        exit();
    }
