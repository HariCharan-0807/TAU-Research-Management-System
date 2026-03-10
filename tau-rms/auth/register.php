<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TAU RMS | Register</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    margin:0;
    background:url('../assets/images/logo5.webp') no-repeat center/cover;
    min-height:100vh;
}
.overlay{
    background:rgba(0,0,0,0.65);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.register-box{
    width:420px;
    background:rgba(255,255,255,0.18);
    backdrop-filter:blur(16px);
    border-radius:18px;
    padding:35px;
    color:#fff;
    box-shadow:0 15px 40px rgba(0,0,0,.4);
}
.register-box h2{
    text-align:center;
    margin-bottom:20px;
}
input,select{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:none;
    border-radius:8px;
}
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:30px;
    background:#00c9ff;
    color:#000;
    font-weight:600;
    cursor:pointer;
    margin-top:15px;
}
button:hover{
    background:#00b4e6;
}
.footer-text{
    text-align:center;
    margin-top:15px;
    font-size:14px;
}
.footer-text a{
    color:#00c9ff;
    text-decoration:none;
}
</style>
</head>

<body>
<div class="overlay">


<div class="register-box">
    <h2>Create RMS Account</h2>

    <form action="register_process.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="University Email" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="student">Student</option>
            <option value="faculty">Faculty</option>
        </select>

        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>

    <div class="footer-text">
        Already registered?
        <a href="login.php">Login</a>
    </div>
</div>

</div>
</body>
</html>
