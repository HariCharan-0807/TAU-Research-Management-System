<?php
// SESSION CHECK
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Optional: Get user info
$user_name = $_SESSION['name'] ?? "User";
$role = $_SESSION['role'] ?? "student";
?>

<style>
header {
    background: #0f2c44;
    color: #fff;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

header .logo {
    font-size: 22px;
    font-weight: 700;
}

header .user-info {
    display: flex;
    align-items: center;
    gap: 20px;
}

header .user-info span {
    font-weight: 500;
    font-size: 14px;
}

header .logout-btn {
    background: #ff4d4d;
    color: #fff;
    padding: 8px 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
header .logout-btn:hover {
    background: #e60000;
}
</style>

<header>
    <div class="logo"><a href='index.php'>TAU RMS</a></div>
    <div class="user-info">
        <span><?php echo ucfirst($user_name) . " (" . ucfirst($role) . ")"; ?></span>
        <form action="../auth/logout.php" method="POST">
            <button class="logout-btn">Logout</button>
        </form>
    </div>
</header>
