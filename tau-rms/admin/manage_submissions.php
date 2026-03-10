<?php
// 1. ENABLE ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/db.php";
include "sidebar.php";

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// --- CONFIG: Table Map ---
$table_map = [
    'Paper'      => 'paper_publications',
    'Conference' => 'achievement_conferences',
    'Book'       => 'achievement_books',
    'Chapter'    => 'achievement_book_chapters',
    'Patent'     => 'achievement_patents',
    'Award'      => 'achievement_awards',
    'Custom'     => 'achievement_custom'
];

// --- 2. HANDLE "VIEW DETAILS" LOGIC ---
$view_data = null;
if (isset($_GET['view_id']) && isset($_GET['view_type'])) {
    $v_id = intval($_GET['view_id']);
    $v_type = $_GET['view_type'];
    
    if (array_key_exists($v_type, $table_map)) {
        $v_table = $table_map[$v_type];
        // Fetch ALL columns (including proof_file)
        $v_sql = "SELECT * FROM $v_table WHERE id = $v_id";
        $v_result = $conn->query($v_sql);
        if ($v_result && $v_result->num_rows > 0) {
            $view_data = $v_result->fetch_assoc();
        }
    }
}

// --- 3. HANDLE ACCEPT / REJECT ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $id = intval($_POST['id']);
    $type = $_POST['type'];
    $new_status = ($_POST['action'] == 'accept') ? 'Approved' : 'Rejected';
    
    if (array_key_exists($type, $table_map)) {
        $table = $table_map[$type];
        $update_sql = "UPDATE $table SET status='$new_status' WHERE id=$id";
        if ($conn->query($update_sql)) {
            echo "<script>alert('Submission $new_status successfully!'); window.location.href='manage_submissions.php';</script>";
        } else {
            echo "<script>alert('Error updating database.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Submissions | TAU RMS</title>
    <style>
        /* Table Styles */
        .table-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .badge-type { background-color: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 13px; }
        .badge-pending { background-color: #fef3c7; color: #d97706; border: 1px solid #fcd34d; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        
        .btn-action { width: 80px; font-size: 12px; font-weight: 600; margin-right: 5px; }
        .btn-view { background-color: #3b82f6; color: white; border: none; padding: 7px 15px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-block; margin-right: 10px; }
        .btn-view:hover { background-color: #2563eb; color: white; }

        /* --- DETAILS MODAL STYLES --- */
        .custom-overlay {
            display: flex; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.6); z-index: 10001;
            align-items: center; justify-content: center; backdrop-filter: blur(4px);
        }
        .custom-popup {
            background: white; padding: 30px; border-radius: 12px;
            width: 600px; max-width: 90%; max-height: 85vh;
            overflow-y: auto; box-shadow: 0 20px 50px rgba(0,0,0,0.3); position: relative;
        }
        .popup-close { position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #888; text-decoration: none; }
        .popup-close:hover { color: #333; }
        
        .detail-row { display: flex; border-bottom: 1px solid #eee; padding: 12px 0; }
        .detail-label { width: 180px; font-weight: 600; color: #555; text-transform: capitalize; }
        .detail-value { flex: 1; color: #111; font-weight: 500; word-break: break-all; }

        /* Proof Button Style */
        .btn-proof {
            display: inline-flex; align-items: center; gap: 8px;
            background-color: #111827; color: white;
            padding: 8px 16px; border-radius: 6px;
            text-decoration: none; font-size: 13px; font-weight: 600;
            transition: 0.2s;
        }
        .btn-proof:hover { background-color: #374151; color: #fff; }
    </style>
</head>
<body>

<div class="main-content">
    <h2 class="mb-4 fw-bold" style="color: #111827;">Submission Queue</h2>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>User ID</th>
                        <th>Title / Project Name</th>
                        <th>Status</th>
                        <th style="min-width: 250px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // MASTER QUERY for Pending Items
                    $sql = "
                        SELECT id, 'Paper' as type, paper_title as title, user_id, status, created_at FROM paper_publications WHERE status='Pending'
                        UNION ALL SELECT id, 'Conference', title, user_id, status, created_at FROM achievement_conferences WHERE status='Pending'
                        UNION ALL SELECT id, 'Book', book_title, user_id, status, created_at FROM achievement_books WHERE status='Pending'
                        UNION ALL SELECT id, 'Chapter', chapter_title, user_id, status, created_at FROM achievement_book_chapters WHERE status='Pending'
                        UNION ALL SELECT id, 'Patent', patent_name, user_id, status, created_at FROM achievement_patents WHERE status='Pending'
                        UNION ALL SELECT id, 'Award', award_name, user_id, status, created_at FROM achievement_awards WHERE status='Pending'
                        UNION ALL SELECT id, 'Custom', title, user_id, status, created_at FROM achievement_custom WHERE status='Pending'
                        ORDER BY created_at DESC
                    ";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $id = $row['id'];
                            $type = $row['type'];
                            
                            echo "<tr>
                                    <td><span class='badge-type'>$type</span></td>
                                    <td>User #{$row['user_id']}</td>
                                    <td class='fw-bold text-dark'>{$row['title']}</td>
                                    <td><span class='badge-pending'>Pending</span></td>
                                    <td>
                                        <div class='d-flex align-items-center'>
                                            <a href='manage_submissions.php?view_id=$id&view_type=$type' class='btn-view'>
                                                <i class='fas fa-eye'></i> View
                                            </a>

                                            <form method='POST' style='margin:0;'>
                                                <input type='hidden' name='id' value='$id'>
                                                <input type='hidden' name='type' value='$type'>
                                                <button type='submit' name='action' value='accept' class='btn btn-success btn-sm btn-action'>Accept</button>
                                            </form>
                                            
                                            <form method='POST' style='margin:0;'>
                                                <input type='hidden' name='id' value='$id'>
                                                <input type='hidden' name='type' value='$type'>
                                                <button type='submit' name='action' value='reject' class='btn btn-danger btn-sm btn-action'>Reject</button>
                                            </form>
                                        </div>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No pending submissions found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($view_data): ?>
<div class="custom-overlay">
    <div class="custom-popup">
        <a href="manage_submissions.php" class="popup-close">&times;</a>
        
        <h3 class="mb-4" style="color:#111827; border-bottom:2px solid #f3f4f6; padding-bottom:15px;">
            Submission Details <span style="font-size:14px; color:#666; font-weight:400;">(<?= $_GET['view_type'] ?>)</span>
        </h3>

        <?php
        // Hide internal columns
        $ignored_cols = ['id', 'user_id', 'created_at', 'updated_at', 'proof_file'];
        
        foreach ($view_data as $key => $value) {
            if (in_array($key, $ignored_cols)) continue;
            
            $label = str_replace('_', ' ', $key);
            $display_val = empty($value) ? '<span style="color:#ccc;">-</span>' : htmlspecialchars($value);

            echo "<div class='detail-row'>
                    <div class='detail-label'>$label</div>
                    <div class='detail-value'>$display_val</div>
                  </div>";
        }
        ?>

        <?php if (!empty($view_data['proof_file'])): ?>
            <div class="detail-row" style="background-color: #f9fafb; padding: 15px; border-radius: 8px; margin-top: 15px;">
                <div class="detail-label" style="align-self: center;">Proof Document</div>
                <div class="detail-value">
                    <a href="<?= htmlspecialchars($view_data['proof_file']) ?>" target="_blank" class="btn-proof">
                        <i class="fas fa-file-alt"></i> View / Download File
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-4 text-end">
            <a href="manage_submissions.php" class="btn btn-secondary">Close</a>
        </div>
    </div>
</div>
<?php endif; ?>

</body>
</html>
