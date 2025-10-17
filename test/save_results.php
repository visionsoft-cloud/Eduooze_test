<?php
// Database configuration
$servername = "localhost";  // Change to your MySQL server
$username = "root";  // Change to your MySQL username
$password = "";  // Change to your MySQL password
$dbname = "eduooze_test";  // Change to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assume data is received via POST from the frontend (e.g., after submitTest())
$username = $_POST['username'] ?? 'vikashsingh';  // Default or from form
$test_id = $_POST['test_id'] ?? 4;
$score = $_POST['score'] ?? 7;
$correct = $_POST['correct'] ?? 7;
$incorrect = $_POST['incorrect'] ?? 13;
$unanswered = $_POST['unanswered'] ?? 0;
$percentage = $_POST['percentage'] ?? 35;
$date_taken = date('Y-m-d H:i:s');  // Current date/time, e.g., 2025-10-13 00:00:00

// SQL query to insert into test_results table
// Assumes table structure: id (auto), username, test_id, score, correct, incorrect, unanswered, percentage, date_taken
$sql = "INSERT INTO test_results (username, test_id, score, correct, incorrect, unanswered, percentage, date_taken) 
        VALUES ('$username', $test_id, $score, $correct, $incorrect, $unanswered, $percentage, '$date_taken')";

if ($conn->query($sql) === TRUE) {
    echo "Results added successfully to the database.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>