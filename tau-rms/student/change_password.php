<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE users SET full_name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();

    $msg = "Profile updated successfully!";
}

$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Update Profile</title>
<style>
form{max-width:400px;margin:auto}
input,button{width:100%;padding:12px;margin:8px 0}
button{background:#00c9ff;border:none;font-weight:600}
</style>
</head>
<body>

<h2>Update Profile</h2>

<?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>

<form method="POST">
<input type="text" name="name" value="<?= $user['full_name'] ?>" required>
<input type="email" name="email" value="<?= $user['email'] ?>" required>
<button>Update</button>
</form>

</body>
</html>
