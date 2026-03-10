<?php
session_start();

// FIXED: Correct path to your config folder
include "../config/db.php";

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // FIXED: 'users' table must be lowercase
    $query = "SELECT * FROM users WHERE email='$email' AND status='Active'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verify Password (Hash or Plain Text fallback)
        $check_password = password_verify($password, $user['password']);

        if (!$check_password && $password === $user['password']) {
            $check_password = true;
        }

        if ($check_password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // FIXED: Ensure folder names are lowercase in redirects
            if ($user['role'] == 'admin') {
                header("Location: ../admin/admin_dashboard.php");
            } elseif ($user['role'] == 'student') {
                header("Location: ../student/student_dashboard.php");
            } elseif ($user['role'] == 'faculty') {
                header("Location: ../faculty/faculty_dashboard.php");
            } else {
                header("Location: login.php?error=Unknown Role");
            }
            exit();
        } else {
            header("Location: login.php?error=Invalid Password");
            exit();
        }
    } else {
        header("Location: login.php?error=User not found or Inactive");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>