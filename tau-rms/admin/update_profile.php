<?php
session_start();
include "../config/db.php"; // FIXED PATH

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

/* Update email */
$stmt = $conn->prepare("UPDATE users SET email=? WHERE id=?");
$stmt->bind_param("si", $email, $user_id);
$stmt->execute();

/* Update password if provided */
if (!empty($password)) {

    if ($password !== $confirm) {
        die("Passwords do not match");
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $hashed, $user_id);
    $stmt->execute();
}

header("Location: edit_profile.php?success=1");
exit();
?>