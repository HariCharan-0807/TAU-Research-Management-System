<?php
// 1. ENABLE ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// 2. Correct Database Path (Since we are in /student/, config is in ../config/)
include "../config/db.php";
include "sidebar.php"; // Keeps the sidebar working

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";
$msg_type = "";

// --- HANDLE FORM SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 3. Use 'full_name' to match your Database
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);

    // Update Profile Info
    $sql = "UPDATE users SET full_name='$full_name', email='$email' WHERE id=$user_id";
    if ($conn->query($sql)) {
        $_SESSION['msg'] = "Profile updated successfully!";

        // Update Password if provided
        if (!empty($_POST['new_password'])) {
            $new_pass = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];

            if ($new_pass === $confirm) {
                $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                $conn->query("UPDATE users SET password='$hashed' WHERE id=$user_id");
            } else {
                $_SESSION['msg'] = "Profile updated, but passwords did not match.";
            }
        }
        // Refresh page to show changes
        echo "<script>window.location.href='update_profile.php';</script>";
    } else {
        $msg = "Error: " . $conn->error;
    }
}

// Fetch current user data
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Profile | TAU RMS</title>
    <style>
        h2 {
            color: #111827;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .btn-save {
            background: #111827;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }

        .btn-save:hover {
            background: #374151;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #d1fae5;
            color: #065f46;
        }
    </style>
</head>

<body>

    <div class="main-content">
        <h2>My Profile</h2>

        <?php if (isset($_SESSION['msg'])): ?>
            <div class="alert">
                <?= $_SESSION['msg'];
                unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control"
                    value="<?= htmlspecialchars($user['full_name']) ?>" required>

                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>"
                    required>

                <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">
                <h4 style="margin-bottom: 20px; color: #111827;">Change Password (Optional)</h4>

                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control"
                    placeholder="Leave blank to keep current password">

                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">

                <button type="submit" class="btn-save">Save Changes</button>
            </form>
        </div>
    </div>

</body>

</html>