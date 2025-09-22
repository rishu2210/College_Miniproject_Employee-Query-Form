<?php
session_start();

$correctUsername = "rishu2210";
$correctPassword = "123456";

// Get submitted data
$username = $_POST['username'];
$password = $_POST['password'];

// Check credentials
if ($username === $correctUsername && $password === $correctPassword) {
    $_SESSION['logged_in'] = true;

    // 🔄 Redirect to index.php, not index.html
    header("Location: index.php");
    exit;
} else {
    echo "<script>alert('Invalid credentials!'); window.location.href='login.html';</script>";
}
?>
