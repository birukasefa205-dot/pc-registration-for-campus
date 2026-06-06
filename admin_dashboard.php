<?php
// admin_dashboard.php
require_once 'session.php';
if (!secure_session_start()) {
    // session expired
    end_session_and_redirect('admin.html?error=timeout');
}
require_login('admin');
require 'db_connect.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM registrations WHERE id = $id");
    header("Location: admin_dashboard.php?msg=deleted");
    exit;
}

// Handle security user management
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_security'])) {
    $sec_username = trim($_POST['sec_username']);
    $sec_password = trim($_POST['sec_password']);

    if ($sec_username === '' || $sec_password === '') {
        header("Location: admin_dashboard.php?msg=security_error");
        exit;
    }

    $hashed_password = password_hash($sec_password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO security_users (username, password, status) VALUES (?, ?, 'allowed')");
    $stmt->bind_param("ss", $sec_username, $hashed_password);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?msg=security_added");
    } else {
        if ($conn->errno === 1062) {
            header("Location: admin_dashboard.php?msg=security_exists");
        } else {
            header("Location: admin_dashboard.php?msg=security_error");
        }
    }
    exit;
}

if (isset($_GET['secure_action']) && isset($_GET['security_id'])) {
    $security_id = (int)$_GET['security_id'];
    $action = $_GET['secure_action'];

    if ($security_id > 0) {
        if ($action === 'toggle') {
            $userRes = $conn->query("SELECT status FROM security_users WHERE id = $security_id");
            if ($userRes && $userRes->num_rows === 1) {
                $status = $userRes->fetch_assoc()['status'];
                $newStatus = $status === 'allowed' ? 'rejected' : 'allowed';
                $stmt = $conn->prepare("UPDATE security_users SET status = ? WHERE id = ?");
                $stmt->bind_param("si", $newStatus, $security_id);
                $stmt->execute();
                header("Location: admin_dashboard.php?msg=security_updated");
                exit;
            }
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM security_users WHERE id = ?");
            $stmt->bind_param("i", $security_id);
            $stmt->execute();
            header("Location: admin_dashboard.php?msg=security_deleted");
            exit;
        }
    }
}

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = '';
if ($search !== '') {
    $s = $conn->real_escape_string($search);
    $where = "WHERE fullname LIKE '%$s%' OR student_id LIKE '%$s%' OR serial_no LIKE '%$s%' OR department LIKE '%$s%' OR phone_number LIKE '%$s%'";
}

$result = $conn->query("SELECT * FROM registrations $where ORDER BY registered_at DESC");
$total = $conn->query("SELECT COUNT(*) as c FROM registrations")->fetch_assoc()['c'];
$securityUsers = $conn->query("SELECT * FROM security_users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PC Registration</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
        }

        .topbar {
            background: dodgerblue;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 {
            font-size: 22px;
        }

        .topbar a {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 14px;
        }

        .topbar a:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        .container {
            padding: 25px 30px;
        }

        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            flex: 1;
            min-width: 160px;
        }

        .stat-card h3 {
            color: dodgerblue;
            font-size: 2rem;
        }

        .stat-card p {
            color: #666;
            font-size: 14px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-bar input {
            flex: 1;
            padding: 10px 18px;
            border-radius: 30px;
            border: 1px solid #ccc;
            font-size: 14px;
            outline: none;
        }

        .search-bar button {
            padding: 10px 24px;
            background: dodgerblue;
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 14px;
        }

        .search-bar a {
            padding: 10px 18px;
            background: #aaa;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-size: 14px;
        }

        .msg {
            padding: 10px 18px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .msg.deleted {
            background: #ffe0e0;
            color: #c0392b;
            border: 1px solid #f5c6cb;
        }

        .msg.ok {
            background: #d4edda;
            color: #1e7e34;
            border: 1px solid #c3e6cb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        th {
            background: dodgerblue;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 11px 15px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            color: #333;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #f0f7ff;
        }

        .photo-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #ddd;
        }

        .no-photo {
            width: 50px;
            height: 50px;
            background: #eee;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .btn-del {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            margin-right: 6px;
        }

        .btn-del:hover {
            background: #c0392b;
        }

        .btn-edit {
            display: inline-block;
            margin-right: 6px;
            background: #3498db;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-edit:hover {
            background: #2980b9;
        }

        .btn-print {
            display: inline-block;
            margin-right: 6px;
            background: #2ecc71;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-print:hover {
            background: #27ae60;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }

        .sec-management {
            margin-bottom: 25px;
        }

        .section-header {
            margin-bottom: 20px;
        }

        .section-header h3 {
            margin-bottom: 8px;
            color: #2c3e50;
        }

        .section-header p {
            color: #666;
            font-size: 14px;
        }

        .sec-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .sec-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            flex: 1;
            min-width: 300px;
        }

        .sec-card h4 {
            margin-bottom: 14px;
            color: #2c3e50;
        }

        .sec-form input {
            width: 100%;
            margin-bottom: 12px;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 14px;
        }

        .sec-form button {
            width: 100%;
            padding: 10px 14px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
        }

        .sec-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .sec-table th,
        .sec-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .sec-table th {
            background: #f5f9ff;
            color: #2c3e50;
        }

        .status-allowed {
            color: #27ae60;
            font-weight: bold;
        }

        .status-rejected {
            color: #c0392b;
            font-weight: bold;
        }

        .sec-action {
            display: inline-block;
            margin-right: 8px;
            padding: 6px 10px;
            background: #3498db;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
        }

        .sec-action.sec-delete {
            background: #e74c3c;
        }
    </style>
</head>

<body>

    <div class="topbar">
        <h2>🛠️ Admin Dashboard</h2>
        <div>
            <span style="margin-right:15px;">Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>

    <div class="container">

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card">
                <h3><?= $total ?></h3>
                <p>Total Registered PCs</p>
            </div>
            <div class="stat-card">
                <h3>🔐</h3>
                <p>Admin Access</p>
            </div>
        </div>

        <div class="sec-management">
            <div class="section-header">
                <h3>Security User Management</h3>
                <p>Admins can add security staff accounts and allow or reject their access.</p>
            </div>

            <div class="sec-grid">
                <div class="sec-card">
                    <h4>Add Security User</h4>
                    <form method="POST" class="sec-form">
                        <input type="text" name="sec_username" placeholder="Username" required>
                        <input type="password" name="sec_password" placeholder="Password" required>
                        <button type="submit" name="add_security">➕ Add Security</button>
                    </form>
                </div>

                <div class="sec-card">
                    <h4>Existing Security Users</h4>
                    <?php if ($securityUsers && $securityUsers->num_rows > 0): ?>
                        <table class="sec-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $j = 1;
                                while ($sec = $securityUsers->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $j++ ?></td>
                                        <td><?= htmlspecialchars($sec['username']) ?></td>
                                        <td class="status-<?= $sec['status'] === 'allowed' ? 'allowed' : 'rejected' ?>"><?= htmlspecialchars(ucfirst($sec['status'])) ?></td>
                                        <td><?= date('d M Y', strtotime($sec['created_at'])) ?></td>
                                        <td>
                                            <a class="sec-action" href="admin_dashboard.php?secure_action=toggle&security_id=<?= $sec['id'] ?>">
                                                <?= $sec['status'] === 'allowed' ? 'Reject' : 'Allow' ?>
                                            </a>
                                            <a class="sec-action sec-delete" href="admin_dashboard.php?secure_action=delete&security_id=<?= $sec['id'] ?>" onclick="return confirm('Delete this security user?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="no-data">No security users found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'deleted'): ?>
                <div class="msg deleted">✅ Record deleted successfully.</div>
            <?php elseif ($_GET['msg'] === 'updated'): ?>
                <div class="msg ok">✅ User information updated successfully.</div>
            <?php elseif ($_GET['msg'] === 'security_added'): ?>
                <div class="msg ok">✅ Security user added successfully.</div>
            <?php elseif ($_GET['msg'] === 'security_exists'): ?>
                <div class="msg deleted">⚠️ That security username already exists.</div>
            <?php elseif ($_GET['msg'] === 'security_updated'): ?>
                <div class="msg ok">✅ Security user status updated.</div>
            <?php elseif ($_GET['msg'] === 'security_deleted'): ?>
                <div class="msg deleted">✅ Security user deleted.</div>
            <?php elseif ($_GET['msg'] === 'security_error'): ?>
                <div class="msg deleted">⚠️ Unable to create security user. Please try again.</div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Search -->
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search by name, student ID, serial no, department..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">🔍 Search</button>
            <?php if ($search): ?><a href="admin_dashboard.php">✕ Clear</a><?php endif; ?>
        </form>

        <!-- Table -->
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Student ID</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>PC Model</th>
                        <th>Serial No</th>
                        <th>Registered</th>
                        <th>ID Printed</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1;
                    while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td>
                                <?php if (!empty($row['photo']) && file_exists('uploads/' . $row['photo'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['photo']) ?>" class="photo-thumb" alt="photo">
                                <?php else: ?>
                                    <div class="no-photo">👤</div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['fullname']) ?></td>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= htmlspecialchars($row['phone_number']) ?></td>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['model']) ?></td>
                            <td><?= htmlspecialchars($row['serial_no']) ?></td>
                            <td><?= date('d M Y', strtotime($row['registered_at'])) ?></td>
                            <td><?= !empty($row['id_card_printed_at']) ? '✅ ' . date('d M Y', strtotime($row['id_card_printed_at'])) : '⏳ Not yet' ?></td>
                            <td>
                                <a class="btn-edit" href="edit_user.php?id=<?= $row['id'] ?>">✏️ Edit</a>
                                <a class="btn-print" href="id_card.php?id=<?= $row['id'] ?>" target="_blank">🆔 Print</a>
                                <a class="btn-del" href="admin_dashboard.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')">🗑 Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-data">📭 No registrations found<?= $search ? ' for "' . htmlspecialchars($search) . '"' : '' ?>.</div>
        <?php endif; ?>

    </div>
</body>

</html>