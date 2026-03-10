<?php
session_start();
include "../config/db.php"; // FIXED PATH

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT status FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    $new = ($row['status'] == 'Active') ? 'Inactive' : 'Active';

    $update = $conn->prepare("UPDATE users SET status=? WHERE id=?");
    $update->bind_param("si", $new, $id);
    $update->execute();
}

header("Location: manage_users.php");
exit();
?>