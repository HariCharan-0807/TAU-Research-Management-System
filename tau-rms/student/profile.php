<?php
session_start();
include "db_config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(!empty($password)){
        if($password != $confirm_password){
            $_SESSION['msg'] = "Passwords do not match!";
            header("Location: student_dashboard.php");
            exit();
        }
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $password_hash, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $user_id);
    }

    if($stmt->execute()){
        $_SESSION['name'] = $name; // update session name
        $_SESSION['msg'] = "Profile updated successfully!";
    } else {
        $_SESSION['msg'] = "Error: ".$conn->error;
    }

    header("Location: student_dashboard.php");
    exit();
}
?>
