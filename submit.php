<?php
// Database connection
$servername = "localhost";
$username = "root";  // default for XAMPP
$password = "";      // default is empty
$dbname = "employee_queries";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$name = htmlspecialchars(trim($_POST['name']));
$email = htmlspecialchars(trim($_POST['email']));
$department = htmlspecialchars(trim($_POST['department']));
$query = htmlspecialchars(trim($_POST['query']));

// Insert into database
$stmt = $conn->prepare("INSERT INTO queries (name, email, department, query) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $department, $query);

if ($stmt->execute()) {
    echo "<script>alert('Query submitted successfully!'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
