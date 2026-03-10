<?php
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

// --- 1. HANDLE ADD USER ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check duplicate
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Error: Email already exists!');</script>";
    } else {
        // Default status is Active
        $sql = "INSERT INTO users (full_name, email, password, role, status) VALUES ('$name', '$email', '$password', '$role', 'Active')";
        if ($conn->query($sql)) {
            echo "<script>alert('User created successfully!'); window.location.href='manage_users.php';</script>";
        } else {
            echo "<script>alert('Database Error: " . $conn->error . "');</script>";
        }
    }
}

// --- 2. HANDLE DELETE USER ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        echo "<script>window.location.href='manage_users.php';</script>";
    } else {
        echo "<script>alert('You cannot delete your own admin account.');</script>";
    }
}

// --- 3. HANDLE TOGGLE STATUS (Active/Inactive) ---
if (isset($_GET['toggle']) && isset($_GET['current'])) {
    $id = intval($_GET['toggle']);
    $newStatus = ($_GET['current'] == 'Active') ? 'Inactive' : 'Active';
    $conn->query("UPDATE users SET status='$newStatus' WHERE id=$id");
    echo "<script>window.location.href='manage_users.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | TAU RMS</title>
    <style>
        /* MAIN LAYOUT */
        .table-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        h2 { color: #111827; font-weight: 700; margin-bottom: 20px; }
        
        /* ADD USER BUTTON */
        .btn-add {
            background: #111827; color: white; padding: 10px 20px;
            border-radius: 8px; font-weight: 600; text-decoration: none;
            display: inline-block; cursor: pointer; border: none;
        }
        .btn-add:hover { background: #374151; }

        /* TABLE STYLES */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f9fafb; color: #374151; font-weight: 600; font-size: 13px; text-transform: uppercase; }
        
        /* BADGES */
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .role-admin { background: #fee2e2; color: #991b1b; }
        .role-faculty { background: #e0e7ff; color: #4338ca; }
        .role-student { background: #d1fae5; color: #065f46; }
        
        /* STATUS BADGES */
        .status-Active { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .status-Inactive { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }

        /* ACTION BUTTONS */
        .action-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 6px;
            margin-right: 5px; text-decoration: none; transition: 0.2s;
        }
        .btn-toggle { background: #fff7ed; color: #c2410c; } /* Orange-ish for toggle */
        .btn-toggle:hover { background: #ffedd5; }
        
        .btn-delete { background: #fef2f2; color: #991b1b; }
        .btn-delete:hover { background: #fee2e2; }

        /* --- MODAL STYLES (THE FIX) --- */
        .custom-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.6);
            z-index: 2000;
            align-items: center; justify-content: center;
            backdrop-filter: blur(4px);
        }
        .custom-popup {
            background: white; padding: 40px; border-radius: 12px;
            width: 500px; max-width: 90%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            position: relative;
            margin: 0; /* IMPORTANT: Flexbox handles centering */
            animation: popIn 0.3s ease-out;
        }
        @keyframes popIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        
        .popup-close { position: absolute; top: 20px; right: 25px; font-size: 28px; cursor: pointer; color: #888; }
        .popup-close:hover { color: #333; }

        /* FORM STYLES */
        .form-group { margin-bottom: 20px; }
        .form-label { font-weight: 600; color: #374151; display: block; margin-bottom: 8px; }
        .form-control, .form-select { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; }
        .btn-submit { width: 100%; padding: 12px; background: #111827; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-submit:hover { background: #000; }
    </style>
</head>
<body>

<div class="main-content">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Manage Users</h2>
        <button onclick="document.getElementById('addUserModal').style.display='flex'" class="btn-add">
            <i class="fas fa-plus"></i> Add New User
        </button>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
                while ($row = $result->fetch_assoc()) {
                    $roleClass = "role-" . $row['role'];
                    $statusClass = "status-" . ($row['status'] ?: 'Active'); // Default to Active if null
                    
                    echo "<tr>
                            <td>#{$row['id']}</td>
                            <td style='font-weight:600; color:#1f2937;'>{$row['full_name']}</td>
                            <td>{$row['email']}</td>
                            <td><span class='badge $roleClass'>" . ucfirst($row['role']) . "</span></td>
                            <td><span class='badge $statusClass'>{$row['status']}</span></td>
                            <td>
                                <a href='manage_users.php?toggle={$row['id']}&current={$row['status']}' class='action-btn btn-toggle' title='Toggle Status'>
                                    <i class='fas fa-power-off'></i>
                                </a>

                                <a href='manage_users.php?delete={$row['id']}' class='action-btn btn-delete' onclick='return confirm(\"Are you sure?\");' title='Delete User'>
                                    <i class='fas fa-trash'></i>
                                </a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addUserModal" class="custom-overlay">
    <div class="custom-popup">
        <span class="popup-close" onclick="document.getElementById('addUserModal').style.display='none'">&times;</span>
        <h3 style="margin-bottom:25px; color:#111827;">Create New User</h3>
        
        <form method="POST">
            <input type="hidden" name="add_user" value="1">
            
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required placeholder="John Doe">
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required placeholder="user@university.edu">
            </div>

            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="student">Student</option>
                    <option value="faculty">Faculty</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="******">
            </div>

            <button type="submit" class="btn-submit">Create User</button>
        </form>
    </div>
</div>

<script>
    // Close modal if clicking outside
    window.onclick = function(event) {
        if (event.target == document.getElementById('addUserModal')) {
            document.getElementById('addUserModal').style.display = "none";
        }
    }
</script>

</body>
</html>
