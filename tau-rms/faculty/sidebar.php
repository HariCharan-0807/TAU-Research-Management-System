<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="sidebar">
    <div class="logo">
        <h3>TAU RMS</h3>
        <p>Faculty Portal</p>
    </div>
    
    <ul class="nav-links">
        <li>
            <a href="faculty_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'faculty_dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="submit_achievement.php" class="<?= basename($_SERVER['PHP_SELF']) == 'submit_achievement.php' ? 'active' : '' ?>">
                <i class="fas fa-plus-circle"></i> <span>Submit Achievement</span>
            </a>
        </li>
        <li>
            <a href="view_submissions.php" class="<?= basename($_SERVER['PHP_SELF']) == 'view_submissions.php' ? 'active' : '' ?>">
                <i class="fas fa-list"></i> <span>My Submissions</span>
            </a>
        </li>
        <li>
            <a href="profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">
                <i class="fas fa-user"></i> <span>Profile</span>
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
/* --- 2. GLOBAL RESET (Forces all pages to look the same) --- */
* {
    font-family: 'Poppins', sans-serif;
    box-sizing: border_box;
}

body {
    background-color: #f4f7fb;
    margin: 0;
    padding: 0;
}

/* --- 3. SIDEBAR STYLING (Dark Navy - Picture 2 Style) --- */
.sidebar {
    width: 260px;
    height: 100vh;
    background: #111827; /* Darkest Navy */
    position: fixed;
    top: 0;
    left: 0;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    z-index: 9999; /* Always on top */
}

.logo {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    text-align: center;
}
.logo h3 { color: #fff; font-weight: 700; font-size: 24px; margin: 0; }
.logo p { color: #9ca3af; font-size: 14px; margin: 5px 0 0 0; }

.nav-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
    height: 100%;
}

.nav-links li { width: 100%; }

.nav-links a {
    text-decoration: none;
    color: #9ca3af; /* Gray Text */
    font-size: 15px;
    font-weight: 500;
    display: flex;
    align-items: center;
    padding: 14px 20px;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.nav-links i { width: 25px; margin-right: 15px; font-size: 18px; text-align: center; }

/* Active & Hover States */
.nav-links a:hover, .nav-links a.active {
    background: #1f2937; /* Lighter box */
    color: #fff; /* White text */
}
.nav-links a.active i { color: #3b82f6; /* Blue icon highlight */ }

.logout-btn { color: #ef4444 !important; /* Red text */ margin-top: auto; }
.logout-btn:hover { background: #fee2e2 !important; color: #dc2626 !important; }

/* --- 4. MAIN CONTENT WRAPPER (Prevents Overlap) --- */
.main-content {
    margin-left: 260px; /* Exact match to sidebar width */
    padding: 40px;
    width: calc(100% - 260px);
    min-height: 100vh;
}
</style>
