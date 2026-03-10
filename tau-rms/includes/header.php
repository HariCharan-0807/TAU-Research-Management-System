<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TAU RMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fb;
        }

        .navbar {
            background: #0f2c44;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 20px;
            color: #fff !important;
        }

        .nav-link {
            color: #fff !important;
            margin-right: 15px;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #00c9ff !important;
        }

        .logout-btn {
            background: #dc3545;
            color: #fff;
            border-radius: 20px;
            padding: 6px 18px;
            text-decoration: none;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #bb2d3b;
            color: #fff;
        }

        .role-badge {
            background: #00c9ff;
            color: #000;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-right: 15px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">TAU RMS</a>
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if (isset($_SESSION['role'])): ?>

                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="../admin/admin_dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="../admin/manage_users.php">Manage Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="../admin/manage_submissions.php">Submissions</a></li>
                            <li class="nav-item"><a class="nav-link" href="../admin/reports.php">Reports</a></li>

                        <?php elseif ($_SESSION['role'] == 'faculty'): ?>
                            <li class="nav-item"><a class="nav-link" href="../faculty/faculty_dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="../faculty/submit_achievement.php">Submit
                                    Achievement</a></li>
                            <li class="nav-item"><a class="nav-link" href="../faculty/view_submissions.php">My Submissions</a>
                            </li>

                        <?php elseif ($_SESSION['role'] == 'student'): ?>
                            <li class="nav-item"><a class="nav-link" href="../student/student_dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="../student/submit_achievement.php">Submit
                                    Achievement</a></li>
                            <li class="nav-item"><a class="nav-link" href="../student/manage_submissions.php">My Submissions</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <?php if (isset($_SESSION['role'])): ?>
                    <span class="role-badge"><?php echo ucfirst($_SESSION['role']); ?></span>
                    <a href="../auth/logout.php" class="logout-btn">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>