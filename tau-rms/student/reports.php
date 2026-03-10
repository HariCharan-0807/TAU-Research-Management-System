<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_GET['type'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM submissions WHERE user_id=?";
$params = [$user_id];
$types = "i";

if ($type != '') {
    $sql .= " AND type=?";
    $params[] = $type;
    $types .= "s";
}
if ($status != '') {
    $sql .= " AND status=?";
    $params[] = $status;
    $types .= "s";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Reports</title>
<style>
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:10px;border:1px solid #ccc;text-align:center}
th{background:#0f2c44;color:#fff}
</style>
</head>
<body>

<h2>Submission Reports</h2>

<form method="GET">
<select name="type">
<option value="">All Types</option>
<option value="paper">Paper</option>
<option value="conference">Conference</option>
<option value="book">Book</option>
<option value="patent">Patent</option>
</select>

<select name="status">
<option value="">All Status</option>
<option value="pending">Pending</option>
<option value="approved">Approved</option>
<option value="rejected">Rejected</option>
</select>

<button>Filter</button>
</form>

<table>
<tr>
<th>Title</th>
<th>Type</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= ucfirst($row['type']) ?></td>
<td><?= ucfirst($row['status']) ?></td>
<td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
