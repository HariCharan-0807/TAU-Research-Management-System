<?php
session_start();
include "../config/db.php"; // FIXED PATH

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

$id = intval($_GET['id']); // Added security (intval)

// Prevent deleting yourself
if ($id == $_SESSION['user_id']) {
    die("Cannot delete your own account");
}

$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: manage_users.php");
exit();
?>