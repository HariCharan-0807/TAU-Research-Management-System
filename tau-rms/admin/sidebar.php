<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="sidebar">
    <div class="logo">
        <h3>TAU RMS</h3>
        <p>Admin Portal</p>
    </div>
    
    <ul class="nav-links">
        <li>
            <a href="admin_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-line"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="manage_users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> <span>Manage Users</span>
            </a>
        </li>
        <li>
            <a href="manage_submissions.php" class="<?= basename($_SERVER['PHP_SELF']) == 'manage_submissions.php' ? 'active' : '' ?>">
                <i class="fas fa-file-alt"></i> <span>Submissions</span>
            </a>
        </li>
        <li>
            <a href="reports.php" class="<?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i> <span>Reports</span>
            </a>
        </li>
        <li style="margin-top: auto;">
            <a href="../auth/logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </li>
    </ul>
</div>

<style>
/* --- GLOBAL RESET --- */
* { font-family: 'Poppins', sans-serif; box-sizing: border_box; }
body { background-color: #f4f7fb; margin: 0; padding: 0; }

/* --- SIDEBAR STYLING (Fixed & Constant) --- */
.sidebar {
    width: 260px;
    height: 100vh;
    background: #111827; /* Dark Navy */
    position: fixed;
    top: 0; left: 0;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    z-index: 9999;
}

.logo {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    text-align: center;
    /* FORCE FIXED HEIGHT to prevent jumping */
    min-height: 80px;
}

.logo h3 {
    color: #fff;
    font-weight: 700;
    font-size: 24px; /* Fixed Size */
    margin: 0;
    line-height: 1.2;
}

.logo p {
    color: #9ca3af;
    font-size: 14px;
    margin: 5px 0 0 0;
}

.nav-links {
    list-style: none;
    padding: 0; margin: 0;
    display: flex; flex-direction: column; gap: 10px;
    height: 100%;
}

.nav-links a {
    text-decoration: none;
    color: #9ca3af;
    font-size: 15px;
    font-weight: 500;
    display: flex; align-items: center;
    padding: 14px 20px;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.nav-links a:hover, .nav-links a.active {
    background: #1f2937;
    color: #fff;
}
.nav-links a.active i { color: #3b82f6; }
.nav-links i { width: 25px; margin-right: 15px; font-size: 18px; text-align: center; }

.logout-btn { color: #ef4444 !important; margin-top: auto; }
.logout-btn:hover { background: #fee2e2 !important; color: #dc2626 !important; }

/* --- CONTENT WRAPPER --- */
.main-content {
    margin-left: 260px;
    padding: 40px;
    width: calc(100% - 260px);
    min-height: 100vh;
}
</style>
