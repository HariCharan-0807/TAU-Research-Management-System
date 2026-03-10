<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/db.php";
include "sidebar.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$table_map = [
    'Paper' => 'paper_publications',
    'Conference' => 'achievement_conferences',
    'Book' => 'achievement_books',
    'Chapter' => 'achievement_book_chapters',
    'Patent' => 'achievement_patents',
    'Award' => 'achievement_awards',
    'Custom' => 'achievement_custom'
];

$view_data = null;
if (isset($_GET['view_id']) && isset($_GET['view_type'])) {
    $v_id = intval($_GET['view_id']);
    $v_type = $_GET['view_type'];
    if (array_key_exists($v_type, $table_map)) {
        $v_table = $table_map[$v_type];
        $v_sql = "SELECT * FROM $v_table WHERE id = $v_id AND user_id = $user_id";
        $v_result = $conn->query($v_sql);
        if ($v_result && $v_result->num_rows > 0) {
            $view_data = $v_result->fetch_assoc();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Submissions | TAU RMS</title>
    <style>
        .table-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        h2 {
            color: #111827;
            font-weight: 700;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f9fafb;
            color: #374151;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            color: #4b5563;
            font-size: 14px;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .bg-Approved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .bg-Rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .bg-Pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .btn-view {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-view:hover {
            background-color: #2563eb;
        }

        /* Modal Styles */
        .custom-overlay {
            display: flex;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 10001;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .custom-popup {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 550px;
            max-width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: popIn 0.3s ease-out;
        }

        @keyframes popIn {
            from {
                transform: scale(0.95);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .popup-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #888;
            text-decoration: none;
        }

        .detail-row {
            display: flex;
            border-bottom: 1px solid #eee;
            padding: 12px 0;
        }

        .detail-label {
            width: 160px;
            font-weight: 600;
            color: #555;
            text-transform: capitalize;
        }

        .detail-value {
            flex: 1;
            color: #111;
            font-weight: 500;
            word-break: break-word;
        }

        .btn-proof {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #111827;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-proof:hover {
            background-color: #374151;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="main-content">
        <h2>My Submissions</h2>
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "
                        SELECT id, 'Paper' as type, paper_title as title, status, created_at FROM paper_publications WHERE user_id = $user_id
                        UNION ALL SELECT id, 'Conference', title, status, created_at FROM achievement_conferences WHERE user_id = $user_id
                        UNION ALL SELECT id, 'Book', book_title, status, created_at FROM achievement_books WHERE user_id = $user_id
                        UNION ALL SELECT id, 'Chapter', chapter_title, status, created_at FROM achievement_book_chapters WHERE user_id = $user_id
                        UNION ALL SELECT id, 'Patent', patent_name, status, created_at FROM achievement_patents WHERE user_id = $user_id
                        UNION ALL SELECT id, 'Award', award_name, status, created_at FROM achievement_awards WHERE user_id = $user_id
                        UNION ALL SELECT id, 'Custom', title, status, created_at FROM achievement_custom WHERE user_id = $user_id
                        ORDER BY created_at DESC
                    ";
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $date = date("d M Y", strtotime($row['created_at']));
                            $statusClass = "bg-" . $row['status'];
                            echo "<tr>
                                    <td>{$date}</td>
                                    <td><span style='font-weight:600; color:#4f46e5;'>{$row['type']}</span></td>
                                    <td><b>{$row['title']}</b></td>
                                    <td><span class='badge $statusClass'>{$row['status']}</span></td>
                                    <td><a href='manage_submissions.php?view_id={$row['id']}&view_type={$row['type']}' class='btn-view'><i class='fas fa-eye'></i> View</a></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding:20px; color:#999;'>You haven't submitted anything yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($view_data): ?>
        <div class="custom-overlay">
            <div class="custom-popup">
                <a href="manage_submissions.php" class="popup-close">&times;</a>
                <h3 style="color:#111827; border-bottom:1px solid #eee; padding-bottom:15px; margin-bottom:15px;">
                    Details <span style="font-size:14px; color:#666;">(<?= $_GET['view_type'] ?>)</span>
                </h3>

                <?php
                $ignored_cols = ['id', 'user_id', 'created_at', 'updated_at', 'proof_file'];
                foreach ($view_data as $key => $value) {
                    if (in_array($key, $ignored_cols))
                        continue;
                    $label = str_replace('_', ' ', $key);
                    $display_val = empty($value) ? '<span style="color:#ccc;">-</span>' : htmlspecialchars($value);
                    echo "<div class='detail-row'><div class='detail-label'>$label</div><div class='detail-value'>$display_val</div></div>";
                }
                ?>

                <?php if (!empty($view_data['proof_file'])): ?>
                    <div class="detail-row"
                        style="background-color: #f9fafb; padding: 15px; border-radius: 8px; margin-top: 15px;">
                        <div class="detail-label" style="align-self: center;">Proof Document</div>
                        <div class="detail-value">
                            <a href="<?= htmlspecialchars($view_data['proof_file']) ?>" target="_blank" class="btn-proof">
                                <i class="fas fa-file-alt"></i> View / Download File
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="margin-top:20px; text-align:right;">
                    <a href="manage_submissions.php" class="btn-view" style="background:#6c757d;">Close</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

</body>

</html>