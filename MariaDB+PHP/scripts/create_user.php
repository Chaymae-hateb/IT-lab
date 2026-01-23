<?php
// Database connection
$conn = new mysqli("localhost", "CHAYMAE1", "123456789", "mydatabase");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get username & password from form
$username = $_POST['username'];
$password = $_POST['password'];

// Hash the password automatically
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    echo "User created successfully!";
} else {
    echo "Error creating user: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
