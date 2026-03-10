<?php
session_start();
include "../config/db.php"; // Make sure this path points to your db.php

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

// 1. Check if the form was actually submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    // Default password is '123456'
    $password = password_hash("123456", PASSWORD_DEFAULT);

    // 2. Prepare the statement with the CORRECT column name 'full_name'
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, role, status, password) VALUES (?, ?, ?, 'Active', ?)");
    
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("ssss", $name, $email, $role, $password);

    if ($stmt->execute()) {
        header("Location: manage_users.php?success=1");
    } else {
        echo "Error adding user: " . $stmt->error;
    }
}
?>
