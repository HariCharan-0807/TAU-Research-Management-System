<?php
// 1. ENABLE ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/db.php";

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// --- CONFIG: Table Map ---
$table_map = [
    'Paper' => 'paper_publications',
    'Conference' => 'achievement_conferences',
    'Book' => 'achievement_books',
    'Chapter' => 'achievement_book_chapters',
    'Patent' => 'achievement_patents',
    'Award' => 'achievement_awards',
    'Custom' => 'achievement_custom'
];

// --- HANDLE "VIEW DETAILS" ---
$view_data = null;
if (isset($_GET['view_id']) && isset($_GET['view_type'])) {
    $v_id = intval($_GET['view_id']);
    $v_type = $_GET['view_type'];

    if (array_key_exists($v_type, $table_map)) {
        $v_table = $table_map[$v_type];
        $v_sql = "SELECT * FROM $v_table WHERE id = $v_id";
        $v_result = $conn->query($v_sql);
        if ($v_result && $v_result->num_rows > 0) {
            $view_data = $v_result->fetch_assoc();
        }
    }
}

// --- MAIN REPORT QUERY ---
$baseQuery = "
    SELECT id, user_id, 'Paper' as type, paper_title as title, status, date as final_date FROM paper_publications
    UNION ALL
    SELECT id, user_id, 'Conference', title, status, date as final_date FROM achievement_conferences
    UNION ALL
    SELECT id, user_id, 'Book', book_title, status, year as final_date FROM achievement_books
    UNION ALL
    SELECT id, user_id, 'Chapter', chapter_title, status, month_year as final_date FROM achievement_book_chapters
    UNION ALL
    SELECT id, user_id, 'Patent', patent_name, status, filing_date as final_date FROM achievement_patents
    UNION ALL
    SELECT id, user_id, 'Award', award_name, status, date_received as final_date FROM achievement_awards
    UNION ALL
    SELECT id, user_id, 'Custom', title, status, date as final_date FROM achievement_custom
";

$whereClause = "WHERE 1=1";

// Filters
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $whereClause .= " AND (t.title LIKE '%$search%' OR u.full_name LIKE '%$search%')";
}
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $stat = $conn->real_escape_string($_GET['status']);
    $whereClause .= " AND t.status = '$stat'";
}
if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $start = $conn->real_escape_string($_GET['start_date']);
    $whereClause .= " AND t.final_date >= '$start'";
}
if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $end = $conn->real_escape_string($_GET['end_date']);
    $whereClause .= " AND t.final_date <= '$end'";
}

$sql = "SELECT t.*, u.full_name 
        FROM ($baseQuery) as t 
        LEFT JOIN users u ON t.user_id = u.id 
        $whereClause 
        ORDER BY t.final_date DESC";

$result = $conn->query($sql);

// Excel Export
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=TAU_Report_" . date('Y-m-d') . ".xls");
    echo "ID\tType\tTitle\tAuthor\tStatus\tDate\n";
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $title = str_replace(["\t", "\n"], " ", $row['title']);
            $author = str_replace(["\t", "\n"], " ", $row['full_name']);
            echo "{$row['id']}\t{$row['type']}\t{$title}\t{$author}\t{$row['status']}\t{$row['final_date']}\n";
        }
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reports | TAU RMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: #f4f7fb;
        }

        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .report-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            cursor: pointer;
            transition: 0.3s;
            border: 1px solid transparent;
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .report-card:hover {
            transform: translateY(-5px);
            border-color: #00c9ff;
        }

        .report-card i {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }

        .search-container {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .search-container input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }

        .search-container button {
            padding: 12px 20px;
            background: #0f2c44;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .table-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #0f2c44;
            color: #fff;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .bg-Approved {
            background: #11D617;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .bg-Rejected {
            background: #ff3030ff;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .bg-Pending {
            background: #ffd52eff;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .btn-view {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-view:hover {
            background-color: #2563eb;
            color: white;
        }

        /* Modal Styles */
        .custom-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 10001;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .custom-overlay.active {
            display: flex;
        }

        .custom-popup {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 500px;
            max-width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: popIn 0.3s ease-out;
        }

        @keyframes popIn {
            from {
                transform: scale(0.9);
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
            width: 150px;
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

        /* NEW: Proof Button Style */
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

        /* Filter Modal Styles */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .date-row {
            display: flex;
            gap: 10px;
        }

        .date-col {
            flex: 1;
        }

        .btn-apply {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <h2 style="color: #0f2c44; margin-bottom: 20px;">Reports Center</h2>

        <div class="report-grid">
            <a href="?export=excel&<?php echo http_build_query($_GET); ?>" class="report-card">
                <i class="fas fa-file-excel" style="color:#28a745"></i>
                <h3>Export to Excel</h3>
                <p>Download filtered data</p>
            </a>

            <div class="report-card" onclick="window.print()">
                <i class="fas fa-file-pdf" style="color:#dc3545"></i>
                <h3>Generate PDF</h3>
                <p>Save report as PDF</p>
            </div>

            <div class="report-card" onclick="document.getElementById('customFilterModal').style.display='flex'">
                <i class="fas fa-filter" style="color:#ffc107"></i>
                <h3>Custom Filter</h3>
                <p>Date & Status</p>
            </div>
        </div>

        <form method="GET" class="search-container">
            <input type="text" name="search" placeholder="Search Author or Title..."
                value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button type="submit">Search</button>
            <?php if (isset($_GET['status']) || isset($_GET['start_date']) || isset($_GET['search'])): ?>
                <a href="reports.php"
                    style="padding: 12px; color: red; text-decoration: underline; display:flex; align-items:center;">Reset
                    Filters</a>
            <?php endif; ?>
        </form>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Title / Project</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $display_date = date("d M Y", strtotime($row['final_date']));
                            $statusClass = "bg-" . $row['status'];

                            $current_params = $_GET;
                            $current_params['view_id'] = $row['id'];
                            $current_params['view_type'] = $row['type'];
                            $view_url = "?" . http_build_query($current_params);

                            echo "<tr>
                                    <td>{$display_date}</td>
                                    <td><span class='badge' style='background:#e0e7ff; color:#4338ca;'>{$row['type']}</span></td>
                                    <td><b>{$row['title']}</b></td>
                                    <td>{$row['full_name']}</td>
                                    <td><span class='badge $statusClass'>{$row['status']}</span></td>
                                    <td>
                                        <a href='$view_url' class='btn-view'><i class='fas fa-eye'></i> View</a>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding:20px; color:#999;'>No records found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="customFilterModal" class="custom-overlay">
        <div class="custom-popup" style="width: 400px;">
            <span class="popup-close"
                onclick="document.getElementById('customFilterModal').style.display='none'">&times;</span>
            <h3 style="margin-bottom:20px; color:#0f2c44;">Filter Options</h3>
            <form method="GET" action="reports.php">
                <div class="form-group">
                    <label>Filter by Date Range</label>
                    <div class="date-row">
                        <div class="date-col"><input type="date" name="start_date" placeholder="From"
                                value="<?php echo isset($_GET['start_date']) ? $_GET['start_date'] : ''; ?>"></div>
                        <div class="date-col"><input type="date" name="end_date" placeholder="To"
                                value="<?php echo isset($_GET['end_date']) ? $_GET['end_date'] : ''; ?>"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="">-- All Status --</option>
                        <option value="Pending" <?php if (isset($_GET['status']) && $_GET['status'] == 'Pending')
                            echo 'selected'; ?>>Pending</option>
                        <option value="Approved" <?php if (isset($_GET['status']) && $_GET['status'] == 'Approved')
                            echo 'selected'; ?>>Approved</option>
                        <option value="Rejected" <?php if (isset($_GET['status']) && $_GET['status'] == 'Rejected')
                            echo 'selected'; ?>>Rejected</option>
                    </select>
                </div>
                <button type="submit" class="btn-apply">Apply Filters</button>
            </form>
        </div>
    </div>

    <?php if ($view_data): ?>
        <div class="custom-overlay active">
            <div class="custom-popup">
                <?php
                $close_params = $_GET;
                unset($close_params['view_id']);
                unset($close_params['view_type']);
                $close_url = "?" . http_build_query($close_params);
                ?>
                <a href="<?= $close_url ?>" class="popup-close">&times;</a>

                <h3 style="color:#111827; border-bottom:1px solid #eee; padding-bottom:15px; margin-bottom:15px;">
                    Submission Details <span
                        style="font-size:14px; color:#666; font-weight:normal;">(<?= $_GET['view_type'] ?>)</span>
                </h3>

                <?php
                $ignored_cols = ['id', 'user_id', 'created_at', 'updated_at', 'proof_file'];
                foreach ($view_data as $key => $value) {
                    if (in_array($key, $ignored_cols))
                        continue;
                    $label = str_replace('_', ' ', $key);
                    $display_val = empty($value) ? '<span style="color:#ccc;">-</span>' : htmlspecialchars($value);

                    echo "<div class='detail-row'>
                        <div class='detail-label'>$label</div>
                        <div class='detail-value'>$display_val</div>
                      </div>";
                }
                ?>

                <?php if (!empty($view_data['proof_file'])): ?>
                    <div class="detail-row"
                        style="background-color: #f9fafb; padding: 15px; border-radius: 8px; margin-top: 15px;">
                        <div class="detail-label" style="align-self: center;">Proof Document</div>
                        <div class="detail-value">
                            <a href="<?= htmlspecialchars($view_data['proof_file']) ?>" target="_blank" class="btn-proof">
                                <i class="fas fa-external-link-alt"></i> View / Download File
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="margin-top:20px; text-align:right;">
                    <a href="<?= $close_url ?>" class="btn-view" style="background:#6c757d;">Close</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        window.onclick = function (event) {
            if (event.target == document.getElementById('customFilterModal')) {
                document.getElementById('customFilterModal').style.display = "none";
            }
        }
    </script>
</body>

</html>