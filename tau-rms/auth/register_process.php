<?php
// FIXED: Correct path to db.php
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match'); window.location='register.php';</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format'); window.location='register.php';</script>";
        exit;
    }

    // FIXED: 'users' table lowercase
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email=?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        echo "<script>alert('Email already registered'); window.location='register.php';</script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // FIXED: 'users' table lowercase
    // Note: We are setting default status to 'Active' implicitly? 
    // If your DB requires a status column, change the query below to include 'status'.
    // For now, I kept it as provided.
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (full_name, email, role, password, status) VALUES (?,?,?,?, 'Active')"
    );
    // Note: I added 'status'='Active' above to prevent login issues.
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $role, $hashed_password);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Registration successful! Please login.');
            window.location='login.php';
        </script>";
    } else {
        echo "<script>alert('Registration failed. Try again'); window.location='register.php';</script>";
    }
}
?>