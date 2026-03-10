<?php
session_start();
include "../config/db.php"; // FIXED PATH

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];

/* Fetch current email */
$stmt = $conn->prepare("SELECT email FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Profile</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f7fb
        }

        .box {
            max-width: 420px;
            margin: 60px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px
        }

        input,
        button {
            width: 100%;
            padding: 10px;
            margin: 8px 0
        }

        button {
            background: #0f2c44;
            color: #fff;
            border: none
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Update Profile</h2>

        <form method="POST" action="update_profile.php">

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

            <hr>

            <label>New Password</label>
            <input type="password" name="password">

            <label>Confirm New Password</label>
            <input type="password" name="confirm_password">

            <button type="submit">Update</button>

        </form>
    </div>

</body>

</html>