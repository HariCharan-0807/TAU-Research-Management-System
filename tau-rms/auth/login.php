<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login | TAU RMS</title>
    <link rel="stylesheet" href="auth.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="auth-body">
    <div class="auth-box">
        <a href="../index.php">
            <img src="../assets/images/logo6.jpg" alt="Logo" class="auth-logo"
                style="width:80px; border-radius:50%; margin-bottom:12px;">
        </a>

        <h2>Welcome Back</h2>

        <form action="login_process.php" method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="login_btn" class="btn-auth">Login</button>
        </form>

        <p class="switch-auth">
            No account? <a href="register.php">Register here</a>
        </p>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top', /* Positions it at the top center */
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#ffe6e6', /* Light red background */
                color: '#721c24', /* Dark red text */
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'error',
                title: '<?php echo htmlspecialchars($_GET['error']); ?>'
            });

            // Clean the URL
            window.history.replaceState(null, null, window.location.pathname);
        </script>
    <?php endif; ?>

</body>

</html>