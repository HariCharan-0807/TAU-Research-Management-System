<?php
session_start();
// NOTE: Make sure db.php is actually inside a 'config' folder. 
// If db.php is in public_html, change this line to: include "../db.php";
include "../config/db.php";
include "sidebar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// 1. Total Users
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];

// 2. Total Submissions (Matches your DB table names exactly)
$sql_total = "SELECT SUM(cnt) as total FROM (
    SELECT COUNT(*) as cnt FROM paper_publications
    UNION ALL SELECT COUNT(*) FROM achievement_conferences
    UNION ALL SELECT COUNT(*) FROM achievement_books
    UNION ALL SELECT COUNT(*) FROM achievement_book_chapters
    UNION ALL SELECT COUNT(*) FROM achievement_patents
    UNION ALL SELECT COUNT(*) FROM achievement_awards
    UNION ALL SELECT COUNT(*) FROM achievement_custom
) as t";
$total_submissions = $conn->query($sql_total)->fetch_assoc()['total'];

// 3. Pending Submissions
$sql_pending = "SELECT SUM(cnt) as total FROM (
    SELECT COUNT(*) as cnt FROM paper_publications WHERE status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_conferences WHERE status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_books WHERE status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_book_chapters WHERE status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_patents WHERE status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_awards WHERE status='Pending'
    UNION ALL SELECT COUNT(*) FROM achievement_custom WHERE status='Pending'
) as t";
$pending_approvals = $conn->query($sql_pending)->fetch_assoc()['total'];
$pending_approvals = $pending_approvals ? $pending_approvals : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | TAU RMS</title>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-info h3 {
            font-size: 36px;
            font-weight: 700;
            margin: 0;
            color: #111827;
        }

        .stat-info p {
            margin: 0;
            color: #6b7280;
        }

        .stat-icon {
            font-size: 40px;
            opacity: 0.2;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .badge-pending {
            background-color: #fffbeb;
            color: #d97706;
            border: 1px solid #fcd34d;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-type {
            background-color: #eef2ff;
            color: #4f46e5;
            border: 1px solid #c7d2fe;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="main-content">
        <h2 class="mb-4 fw-bold" style="color: #111827;">Admin Dashboard</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $total_users ?></h3>
                    <p>Total Users</p>
                </div>
                <i class="fas fa-users stat-icon text-primary"></i>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $total_submissions ?></h3>
                    <p>Total Submissions</p>
                </div>
                <i class="fas fa-file-alt stat-icon text-success"></i>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $pending_approvals ?></h3>
                    <p>Pending Approval</p>
                </div>
                <i class="fas fa-clock stat-icon text-warning"></i>
            </div>
        </div>

        <div class="table-card">
            <h4 class="mb-4 fw-bold">Recent Activity Queue</h4>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Title</th>
                            <th>User ID</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Using 'UNION ALL' to combine all tables. 
                        // The column aliases (type, title, etc.) are taken from the FIRST Select statement.
                        $sql_recent = "
                    SELECT 'Paper' as type, paper_title as title, user_id, status, created_at FROM paper_publications
                    UNION ALL SELECT 'Conference', title, user_id, status, created_at FROM achievement_conferences
                    UNION ALL SELECT 'Book', book_title, user_id, status, created_at FROM achievement_books
                    UNION ALL SELECT 'Chapter', chapter_title, user_id, status, created_at FROM achievement_book_chapters
                    UNION ALL SELECT 'Patent', patent_name, user_id, status, created_at FROM achievement_patents
                    UNION ALL SELECT 'Award', award_name, user_id, status, created_at FROM achievement_awards
                    UNION ALL SELECT 'Custom', title, user_id, status, created_at FROM achievement_custom
                    ORDER BY created_at DESC LIMIT 10";

                        $result = $conn->query($sql_recent);

                        if ($result && $result->num_rows > 0) { // Added check for $result validity
                            while ($row = $result->fetch_assoc()) {
                                if ($row['status'] == 'Pending')
                                    $status = '<span class="badge-pending">Pending</span>';
                                elseif ($row['status'] == 'Approved')
                                    $status = '<span class="badge bg-success">Approved</span>';
                                elseif ($row['status'] == 'Rejected')
                                    $status = '<span class="badge bg-danger">Rejected</span>';
                                else
                                    $status = '<span class="badge bg-secondary">' . $row['status'] . '</span>';

                                echo "<tr><td><span class='badge-type'>{$row['type']}</span></td>
                              <td class='fw-bold'>{$row['title']}</td><td>User #{$row['user_id']}</td><td>$status</td>
                              <td class='text-muted'>" . date("d M Y, h:i A", strtotime($row['created_at'])) . "</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4'>No activity found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>