<?php
session_start();
include "../config/db.php"; // FIXED
include "sidebar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password_query = "";
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_query = ", password='$password'";
    }
    $sql = "UPDATE users SET full_name='$name', email='$email' $password_query WHERE id='$user_id'";
    if ($conn->query($sql))
        $message = "Profile updated successfully!";
}

$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Profile | Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            max-width: 800px;
        }

        .avatar-circle {
            width: 80px;
            height: 80px;
            background: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #0f2c44;
            font-weight: bold;
        }

        .btn-save {
            background-color: #0f2c44;
            color: white;
            padding: 10px 30px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="main-content">
        <h2 style="color: #0f2c44; font-weight: 700; margin-bottom: 20px;">Profile Settings</h2>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div> <?php endif; ?>

        <div class="profile-card">
            <div class="d-flex align-items-center mb-4">
                <div class="avatar-circle"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></div>
                <div class="ms-3">
                    <h4 class="mb-0"><?= $user['full_name'] ?></h4>
                    <p class="text-muted mb-0">Faculty Member</p>
                </div>
            </div>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= $user['full_name'] ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Department</label>
                        <input type="text" class="form-control" value="CSE" disabled style="background-color: #f8f9fa;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">New Password</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Leave blank to keep current">
                    </div>
                </div>
                <button type="submit" class="btn-save">Save Changes</button>
            </form>
        </div>
    </div>

</body>

</html>