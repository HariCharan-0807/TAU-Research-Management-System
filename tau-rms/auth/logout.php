<?php
session_start();

/* Unset all session variables */
$_SESSION = [];

/* Destroy the session */
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<title>Logged Out</title>
<style>
body{
    font-family:Arial, sans-serif;
    background:#f4f7fb;
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
}
.box{
    background:#fff;
    padding:30px 40px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}
h2{color:#0f2c44;margin-bottom:10px}
p{color:#555}
a{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#fff;
    background:#0f2c44;
    padding:10px 20px;
    border-radius:20px;
}
</style>
</head>

<body>

<div class="box">
    <h2>You have logged out</h2>
    <p>Thank you for using TAURMS.</p>
    <p>Your session has ended successfully.</p>
    <a href="login.php">Login Again</a>
</div>

</body>
</html>
