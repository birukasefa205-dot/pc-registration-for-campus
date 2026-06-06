<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin.html?error=1');
    exit;
}
require 'db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: admin_dashboard.php?msg=invalid');
    exit;
}

$stmt = $conn->prepare('SELECT * FROM registrations WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows !== 1) {
    header('Location: admin_dashboard.php?msg=notfound');
    exit;
}
$row = $res->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $model = trim($_POST['model']);
    $department = trim($_POST['department']);
    $phone_number = trim($_POST['phone_number']);
    $student_id = trim($_POST['student_id']);
    $serial_no = trim($_POST['serial_no']);

    if ($fullname === '' || $model === '' || $student_id === '' || $serial_no === '' || $phone_number === '') {
        $error = 'All fields are required.';
    } else {
        $updateStmt = $conn->prepare('UPDATE registrations SET fullname = ?, model = ?, department = ?, phone_number = ?, student_id = ?, serial_no = ? WHERE id = ?');
        $updateStmt->bind_param('ssssssi', $fullname, $model, $department, $phone_number, $student_id, $serial_no, $id);
        if ($updateStmt->execute()) {
            header('Location: admin_dashboard.php?msg=updated');
            exit;
        } else {
            if ($conn->errno === 1062) {
                $error = 'Serial number already exists.';
            } else {
                $error = 'Failed to update record. Try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - PC Registration</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: dodgerblue;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .header p {
            color: #666;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: dodgerblue;
            box-shadow: 0 0 5px rgba(30, 144, 255, 0.3);
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-submit {
            background: dodgerblue;
            color: white;
        }

        .btn-submit:hover {
            background: #1a7fd4;
        }

        .btn-cancel {
            background: #e0e0e0;
            color: #333;
        }

        .btn-cancel:hover {
            background: #d0d0d0;
        }

        .error {
            background: #ffe0e0;
            border: 1px solid #f5c6cb;
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .readonly {
            background: #f5f5f5;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>📝 Edit User Information</h1>
            <p>Update PC registration details</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($row['fullname']) ?>" required>
            </div>

            <div class="form-group">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" value="<?= htmlspecialchars($row['student_id']) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone_number">Phone Number</label>
                <input type="tel" id="phone_number" name="phone_number" value="<?= htmlspecialchars($row['phone_number']) ?>" required>
            </div>

            <div class="form-group">
                <label for="department">Department</label>
                <input type="text" id="department" name="department" value="<?= htmlspecialchars($row['department']) ?>">
            </div>

            <div class="form-group">
                <label for="model">PC Model</label>
                <input type="text" id="model" name="model" value="<?= htmlspecialchars($row['model']) ?>" required>
            </div>

            <div class="form-group">
                <label for="serial_no">Serial Number</label>
                <input type="text" id="serial_no" name="serial_no" value="<?= htmlspecialchars($row['serial_no']) ?>" required>
            </div>

            <div class="form-group">
                <label>Registered At</label>
                <input type="text" value="<?= date('d M Y, H:i', strtotime($row['registered_at'])) ?>" class="readonly" readonly>
            </div>

            <div class="form-group">
                <label>ID Card Printed</label>
                <input type="text" value="<?= !empty($row['id_card_printed_at']) ? date('d M Y, H:i', strtotime($row['id_card_printed_at'])) : 'Not printed yet' ?>" class="readonly" readonly>
            </div>

            <div class="buttons">
                <button type="submit" class="btn-submit">💾 Save Changes</button>
                <button type="button" class="btn-cancel" onclick="window.history.back()">❌ Cancel</button>
            </div>
        </form>
    </div>
</body>

</html>