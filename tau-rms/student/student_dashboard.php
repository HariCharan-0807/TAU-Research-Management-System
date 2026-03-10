<?php
session_start();
include "../config/db.php"; // Correct Path

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- 1. FETCH USER NAME ---
$user_sql = "SELECT full_name FROM users WHERE id = $user_id";
$user_result = $conn->query($user_sql);
$user_name = ($user_result->num_rows > 0) ? $user_result->fetch_assoc()['full_name'] : "Student";

// --- 2. ROBUST COUNTING LOGIC (Sums all 7 tables) ---
function getCount($conn, $userId, $status = null)
{
    $statusSql = $status ? "AND status='$status'" : "";

    // Using UNION ALL is faster and safer than subqueries for counts
    $sql = "
        SELECT SUM(cnt) as total FROM (
            SELECT COUNT(*) as cnt FROM paper_publications WHERE user_id=$userId $statusSql
            UNION ALL SELECT COUNT(*) FROM achievement_conferences WHERE user_id=$userId $statusSql
            UNION ALL SELECT COUNT(*) FROM achievement_books WHERE user_id=$userId $statusSql
            UNION ALL SELECT COUNT(*) FROM achievement_book_chapters WHERE user_id=$userId $statusSql
            UNION ALL SELECT COUNT(*) FROM achievement_patents WHERE user_id=$userId $statusSql
            UNION ALL SELECT COUNT(*) FROM achievement_awards WHERE user_id=$userId $statusSql
            UNION ALL SELECT COUNT(*) FROM achievement_custom WHERE user_id=$userId $statusSql
        ) as t
    ";

    $result = $conn->query($sql);
    return ($result && $row = $result->fetch_assoc()) ? $row['total'] : 0;
}

// Get the real counts
$total = getCount($conn, $user_id);             // All records
$approved = getCount($conn, $user_id, 'Approved'); // Only Approved
$pending = getCount($conn, $user_id, 'Pending');   // Only Pending
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Dashboard | TAU RMS</title>
    <style>
        /* DASHBOARD STYLES */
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
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            border: none;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            font-size: 36px;
            font-weight: 800;
            margin: 10px 0 5px 0;
            color: #111827;
        }

        .card p {
            color: #6b7280;
            font-size: 15px;
            font-weight: 500;
            margin: 0;
        }

        .card.total {
            border-left: 5px solid #4f46e5;
        }

        .card.total h3 {
            color: #4f46e5;
        }

        .card.approved {
            border-left: 5px solid #10b981;
        }

        .card.approved h3 {
            color: #10b981;
        }

        .card.pending {
            border-left: 5px solid #f59e0b;
        }

        .card.pending h3 {
            color: #f59e0b;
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
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .action-btn i {
            font-size: 22px;
            color: #4f46e5;
        }
    </style>
</head>

<body>

    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <?php if (isset($_SESSION['msg'])): ?>
            <div class="alert alert-info"
                style="background:#dbeafe; padding:15px; border-radius:8px; margin-bottom:20px; color:#1e40af;">
                <?= $_SESSION['msg'];
                unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <h2>Welcome back, <?= htmlspecialchars($user_name) ?>!</h2>

        <div class="dashboard-cards">
            <div class="card total">
                <h3><?= $total ?></h3>
                <p>Total Achievements</p>
            </div>

            <div class="card approved">
                <h3><?= $approved ?></h3>
                <p>Approved</p>
            </div>

            <div class="card pending">
                <h3><?= $pending ?></h3>
                <p>Pending Review</p>
            </div>
        </div>

        <h4 style="color:#111827; margin-bottom:20px; font-weight: 700;">Quick Actions</h4>
        <div class="actions-grid">
            <a href="submit_achievement.php" class="action-btn">
                <i class="fas fa-plus-circle"></i>
                Submit New Project
            </a>
            <a href="manage_submissions.php" class="action-btn">
                <i class="fas fa-list-ul"></i>
                View My History
            </a>
            <a href="update_profile.php" class="action-btn">
                <i class="fas fa-user-cog"></i>
                Edit Profile
            </a>
        </div>
    </div>

</body>

</html>