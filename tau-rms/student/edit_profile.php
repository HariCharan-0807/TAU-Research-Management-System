<?php
session_start();
include_once __DIR__ . "/../db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<style>
body{font-family:Arial;background:#f4f7fb;padding:20px}
.container{max-width:500px;margin:auto;background:#fff;padding:20px;border-radius:8px}
input,button{width:100%;padding:10px;margin:8px 0}
button{background:#0f2c44;color:#fff;border:none}
</style>
</head>

<body>

<div class="container">
<h2>Edit Profile</h2>

<form method="POST" action="update_profile.php">

<label>Name</label>
<input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

<hr>

<label>New Password (leave blank if not changing)</label>
<input type="password" name="password">

<label>Confirm New Password</label>
<input type="password" name="confirm_password">

<button type="submit">Update Profile</button>
</form>

</div>

</body>
</html>

<?php if(isset($_GET['success'])){ ?>
<script>alert("Profile updated successfully");</script>
<?php } ?>
