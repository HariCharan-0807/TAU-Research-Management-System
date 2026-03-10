<?php
session_start();
include "../config/db.php"; // FIXED PATH
include "sidebar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- COUNTS LOGIC ---
// Using UNION ALL for speed. Table names match your GoogieHost DB.
$sql_total = "SELECT SUM(cnt) as total FROM (
    SELECT COUNT(*) as cnt FROM paper_publications WHERE user_id=$user_id
    UNION ALL SELECT COUNT(*) FROM achievement_conferences WHERE user_id=$user_id
    UNION ALL SELECT COUNT(*) FROM achievement_books WHERE user_id=$user_id
    UNION ALL SELECT COUNT(*) FROM achievement_book_chapters WHERE user_id=$user_id
    UNION ALL SELECT COUNT(*) FROM achievement_patents WHERE user_id=$user_id
    UNION ALL SELECT COUNT(*) FROM achievement_awards WHERE user_id=$user_id
    UNION ALL SELECT COUNT(*) FROM achievement_custom WHERE user_id=$user_id
) as t";
$total = $conn->query($sql_total)->fetch_assoc()['total'];
$total = $total ? $total : 0;

$sql_approved = "SELECT SUM(cnt) as total FROM (
    SELECT COUNT(*) as cnt FROM paper_publications WHERE user_id=$user_id AND status='Approved'
    UNION ALL SELECT COUNT(*) FROM achievement_conferences WHERE user_id=$user_id AND status='Approved'
    UNION ALL SELECT COUNT(*) FROM achievement_books WHERE user_id=$user_id AND status='Approved'
    UNION ALL SELECT COUNT(*) FROM achievement_book_chapters WHERE user_id=$user_id AND status='Approved'
    UNION ALL SELECT COUNT(*) FROM achievement_patents WHERE user_id=$user_id AND status='Approved'
    UNION ALL SELECT COUNT(*) FROM achievement_awards WHERE user_id=$user_id AND status='Approved'
    UNION ALL SELECT COUNT(*) FROM achievement_custom WHERE user_id=$user_id AND status='Approved'
) as t";
$approved = $conn->query($sql_approved)->fetch_assoc()['total'];
$approved = $approved ? $approved : 0;

$sql_pending = "SELECT SUM(cnt) as total FROM (
    SELECT COUNT(*) as cnt FROM paper_publications WHERE user_id=$user_id AND status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_conferences WHERE user_id=$user_id AND status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_books WHERE user_id=$user_id AND status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_book_chapters WHERE user_id=$user_id AND status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_patents WHERE user_id=$user_id AND status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_awards WHERE user_id=$user_id AND status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_custom WHERE user_id=$user_id AND status='Pending'
) as t";
$pending = $conn->query($sql_pending)->fetch_assoc()['total'];
$pending = $pending ? $pending : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | TAU RMS</title>
    <style>
        h2 {
            font-weight: 700;
            color: #111827;
            margin-bottom: 30px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .card.total::before {
            background: #4f46e5;
        }

        .card.approved::before {
            background: #10b981;
        }

        .card.pending::before {
            background: #f59e0b;
        }

        .card h3 {
            font-size: 36px;
            font-weight: 800;
            margin: 10px 0 5px 0;
            color: #111827;
        }

        .card.total h3 {
            color: #4f46e5;
        }

        .card.approved h3 {
            color: #10b981;
        }

        .card.pending h3 {
            color: #f59e0b;
        }

        .card p {
            color: #6b7280;
            font-size: 15px;
            font-weight: 500;
            margin: 0;
        }

        .card i {
            position: absolute;
            right: 25px;
            top: 25px;
            font-size: 40px;
            opacity: 0.1;
        }

        .actions-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .action-btn {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-decoration: none;
            color: #111827;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .action-btn i {
            font-size: 20px;
            color: #4f46e5;
        }
    </style>
</head>

<body>

    <div class="main-content">
        <h2>Faculty Dashboard</h2>

        <div class="dashboard-cards">
            <div class="card total">
                <i class="fas fa-file-alt"></i>
                <h3><?= $total ?></h3>
                <p>Total Submissions</p>
            </div>

            <div class="card approved">
                <i class="fas fa-check-circle"></i>
                <h3><?= $approved ?></h3>
                <p>Approved</p>
            </div>

            <div class="card pending">
                <i class="fas fa-hourglass-half"></i>
                <h3><?= $pending ?></h3>
                <p>Pending</p>
            </div>
        </div>

        <h4 style="color:#111827; margin-bottom:20px; font-weight: 700;">Quick Actions</h4>
        <div class="actions-grid">
            <a href="submit_achievement.php" class="action-btn">
                <i class="fas fa-plus-circle"></i>
                Submit New Achievement
            </a>
            <a href="view_submissions.php" class="action-btn">
                <i class="fas fa-list"></i>
                View History
            </a>
            <a href="profile.php" class="action-btn">
                <i class="fas fa-user-cog"></i>
                Profile Settings
            </a>
        </div>
    </div>

</body>

</html>