<?php
session_start();
include "../config/db.php"; // FIXED PATH
include "sidebar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Submissions | Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .submission-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border-left: 6px solid #ddd;
        }

        .status-Pending {
            border-left-color: #ffc107;
        }

        .status-Approved {
            border-left-color: #28a745;
        }

        .status-Rejected {
            border-left-color: #dc3545;
            background: #fff5f5;
        }

        .badge-type {
            background: #0f2c44;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            margin-right: 10px;
        }
    </style>
</head>

<body>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: #0f2c44; font-weight: 700;">My Achievement History</h2>
            <a href="submit_achievement.php" class="btn btn-primary" style="background:#0f2c44;">+ Submit New</a>
        </div>

        <?php
        $hasdata = false;
        function renderCard($type, $title, $details, $status, $date)
        {
            global $hasdata;
            $hasdata = true;
            $formattedDate = date("d M Y", strtotime($date));
            echo "<div class='submission-card status-$status'>
                <div class='d-flex justify-content-between align-items-start'>
                    <div>
                        <span class='badge badge-type'>$type</span>
                        <h5 class='d-inline-block fw-bold mb-1'>$title</h5>
                        <p class='text-muted small mb-0'>$details &bull; Submitted: $formattedDate</p>
                    </div>";
            if ($status == 'Pending')
                echo "<span class='badge bg-warning text-dark'>Pending Review</span>";
            elseif ($status == 'Approved')
                echo "<span class='badge bg-success'>Approved</span>";
            elseif ($status == 'Rejected')
                echo "<span class='badge bg-danger'>Rejected</span>";
            echo "</div>";
            if ($status == 'Rejected')
                echo "<div class='mt-2 text-danger fw-bold'>Rejected. Contact Admin.</div>";
            echo "</div>";
        }

        // FETCH DATA - FIXED COLUMN NAMES TO MATCH YOUR DATABASE INSERT LOGIC
        $tables = [
            'paper_publications' => ['Paper', 'paper_title', 'journal_name'],
            'achievement_conferences' => ['Conference', 'title', 'organized_by'], // FIXED: was conference_name
            'achievement_books' => ['Book', 'book_title', 'publisher'],
            'achievement_book_chapters' => ['Chapter', 'chapter_title', 'book_title'], // FIXED: was book_name
            'achievement_patents' => ['Patent', 'patent_name', 'application_no'], // FIXED: was patent_number
            'achievement_awards' => ['Award', 'award_name', 'awarding_body'], // FIXED: was awarded_by
            'achievement_custom' => ['Custom', 'title', 'description']
        ];

        foreach ($tables as $table => $cols) {
            // Wrap in try-catch to prevent crash if table missing
            $res = $conn->query("SELECT * FROM $table WHERE user_id='$user_id' ORDER BY created_at DESC");
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    // Safely get columns, defaulting to empty if missing
                    $col1 = isset($row[$cols[1]]) ? $row[$cols[1]] : 'Untitled';
                    $col2 = isset($row[$cols[2]]) ? $row[$cols[2]] : '';
                    renderCard($cols[0], $col1, $col2, $row['status'], $row['created_at']);
                }
            }
        }

        if (!$hasdata) {
            echo "<div class='text-center py-5'><h5 class='text-muted'>No achievements found.</h5></div>";
        }
        ?>
    </div>

</body>

</html>