<?php
session_start();
// FIXED: Correct path
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// WARNING: Your database screenshot DOES NOT SHOW a table named 'submissions'.
// If this crashes, you need to create the table or use a UNION query.
$result = $conn->prepare("SELECT * FROM submissions WHERE user_id=? ORDER BY created_at DESC");

if ($result === false) {
    die("Error: Table 'submissions' not found. " . $conn->error);
}

$result->bind_param("i", $user_id);
$result->execute();
$data = $result->get_result();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Manage Submissions</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center
        }

        th {
            background: #0f2c44;
            color: #fff
        }

        a {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none
        }

        .edit {
            background: #00c9ff;
            color: #000
        }

        .delete {
            background: #ff4d4d;
            color: #fff
        }
    </style>
</head>

<body>

    <h2>My Submissions</h2>

    <table>
        <tr>
            <th>Title</th>
            <th>Type</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= ucfirst($row['type']) ?></td>
                <td><?= ucfirst($row['status']) ?></td>
                <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                <td>
                    <a class="edit" href="edit_submission.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="delete" href="delete_submission.php?id=<?= $row['id'] ?>"
                        onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>

</html>