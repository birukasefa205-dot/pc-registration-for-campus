<?php
// security_dashboard.php
require_once 'session.php';
if (!secure_session_start()) {
    end_session_and_redirect('security.html?error=timeout');
}
require_login('security');
require 'db_connect.php';

$regSuccess = false;
$regError = '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$result = null;
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_pc'])) {
    $fullname = trim($_POST['fullname']);
    $model = trim($_POST['model']);
    $department = trim($_POST['department']);
    $phone_number = trim($_POST['phone_number']);
    $student_id = trim($_POST['student_id']);
    $serial_no = trim($_POST['serial_no']);

    if ($fullname === '' || $model === '' || $phone_number === '' || $student_id === '' || $serial_no === '') {
        $regError = 'missing';
    } else {
        $photo_filename = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($ext, $allowed)) {
                $regError = 'upload';
            } else {
                $photo_filename = uniqid('pc_', true) . '.' . $ext;
                $target = $upload_dir . $photo_filename;
                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                    $regError = 'upload';
                }
            }
        } else {
            $regError = 'upload';
        }

        if ($regError === '') {
            $stmt = $conn->prepare(
                "INSERT INTO registrations (fullname, model, department, phone_number, student_id, serial_no, photo)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssssss", $fullname, $model, $department, $phone_number, $student_id, $serial_no, $photo_filename);

            if ($stmt->execute()) {
                $regSuccess = true;
            } else {
                $errcode = $conn->errno;
                if ($errcode === 1062) {
                    $regError = 'duplicate';
                } else {
                    $regError = 'db';
                }
            }
        }
    }
}

if ($search !== '') {
    $searched = true;
    $s = $conn->real_escape_string($search);
    $result = $conn->query(
        "SELECT * FROM registrations
         WHERE student_id LIKE '%$s%' OR serial_no LIKE '%$s%' OR fullname LIKE '%$s%' OR phone_number LIKE '%$s%'
         ORDER BY registered_at DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Dashboard - PC Registration</title>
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
            background: #2c3e50;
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
            background: rgba(255, 255, 255, 0.2);
            padding: 7px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
        }

        .topbar a:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        .container {
            padding: 30px;
            max-width: 900px;
            margin: 0 auto;
        }

        .info-box {
            background: white;
            border-radius: 12px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            font-size: 14px;
            color: #555;
            border-left: 5px solid dodgerblue;
        }

        .info-box h3 {
            color: dodgerblue;
            margin-bottom: 8px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .search-bar input {
            flex: 1;
            padding: 12px 20px;
            border-radius: 30px;
            border: 1px solid #ccc;
            font-size: 15px;
            outline: none;
        }

        .search-bar button {
            padding: 12px 28px;
            background: dodgerblue;
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 15px;
        }

        .search-bar a {
            padding: 12px 20px;
            background: #aaa;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-size: 15px;
        }

        .register-box {
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .register-box h3 {
            margin-bottom: 12px;
            color: #2c3e50;
        }

        .register-form input {
            width: 100%;
            margin-bottom: 12px;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 12px;
            font-size: 14px;
        }

        .register-form button {
            padding: 12px 24px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 8px;
        }

        /* Result Card */
        .result-card {
            background: white;
            border-radius: 15px;
            padding: 25px 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            gap: 25px;
            align-items: flex-start;
            margin-bottom: 20px;
            border-left: 5px solid #27ae60;
        }

        .result-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid #ddd;
        }

        .result-card .no-photo {
            width: 100px;
            height: 100px;
            background: #eee;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .result-info h3 {
            color: #2c3e50;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .result-info table {
            border-collapse: collapse;
        }

        .result-info td {
            padding: 4px 12px 4px 0;
            font-size: 14px;
            color: #555;
        }

        .result-info td:first-child {
            font-weight: bold;
            color: #333;
            width: 130px;
        }

        .badge-verified {
            display: inline-block;
            background: #27ae60;
            color: white;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-top: 10px;
        }

        .no-result {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-size: 15px;
        }
    </style>
</head>

<body>

    <div class="topbar">
        <h2>🔐 Security Dashboard</h2>
        <div>
            <span style="margin-right:15px;">Welcome, <?= htmlspecialchars($_SESSION['security_username']) ?></span>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>

    <div class="container">

        <div class="info-box">
            <h3>Device Verification Tool</h3>
            <p>Search for a registered PC by entering the student's <strong>Name</strong>, <strong>Student ID</strong>, or the device's <strong>Serial Number</strong>.</p>
        </div>

        <div class="register-box">
            <h3>Register PC Information</h3>
            <?php if ($regSuccess): ?>
                <div class="msg ok">✅ PC information has been registered successfully.</div>
            <?php elseif ($regError): ?>
                <div class="msg deleted">
                    <?php if ($regError === 'missing'): ?>Please complete all required fields.
                    <?php elseif ($regError === 'duplicate'): ?>⚠️ That serial number is already registered.
                    <?php elseif ($regError === 'upload'): ?>⚠️ Photo upload failed. Please attach a valid image.
                    <?php else: ?>⚠️ Unable to register PC information. Please try again.
                <?php endif; ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="security_dashboard.php" enctype="multipart/form-data" class="register-form">
                <input type="text" name="fullname" placeholder="Full Name" required>
                <input type="text" name="model" placeholder="PC Model (e.g., Dell Inspiron 15)" required>
                <input type="text" name="department" placeholder="Department (e.g., Computer Science)">
                <input type="tel" name="phone_number" placeholder="Phone Number (e.g., +251912345678)" required>
                <input type="text" name="student_id" placeholder="Student ID with batch (e.g., 2024/16)" required>
                <input type="text" name="serial_no" placeholder="Serial Number (on your PC sticker)" required>
                <label style="font-size:13px; color:#666; padding-left:5px;">Upload PC photo or student photo:</label>
                <input type="file" name="photo" accept="image/*" required>
                <button type="submit" name="register_pc">✅ Register PC</button>
            </form>
        </div>

        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Enter name, student ID, or serial number..." value="<?= htmlspecialchars($search) ?>" autofocus>
            <button type="submit">🔍 Verify</button>
            <?php if ($search): ?><a href="security_dashboard.php">✕ Clear</a><?php endif; ?>
        </form>

        <?php if ($searched): ?>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="result-card">
                        <div>
                            <?php if (!empty($row['photo']) && file_exists('uploads/' . $row['photo'])): ?>
                                <img src="uploads/<?= htmlspecialchars($row['photo']) ?>" alt="Student Photo">
                            <?php else: ?>
                                <div class="no-photo">👤</div>
                            <?php endif; ?>
                            <span class="badge-verified">✅ Registered</span>
                        </div>
                        <div class="result-info">
                            <h3><?= htmlspecialchars($row['fullname']) ?></h3>
                            <table>
                                <tr>
                                    <td>Student ID</td>
                                    <td><?= htmlspecialchars($row['student_id']) ?></td>
                                </tr>
                                <tr>
                                    <td>Department</td>
                                    <td><?= htmlspecialchars($row['department']) ?></td>
                                </tr>
                                <tr>
                                    <td>Phone</td>
                                    <td><?= htmlspecialchars($row['phone_number']) ?></td>
                                </tr>
                                <tr>
                                    <td>PC Model</td>
                                    <td><?= htmlspecialchars($row['model']) ?></td>
                                </tr>
                                <tr>
                                    <td>Serial No</td>
                                    <td><?= htmlspecialchars($row['serial_no']) ?></td>
                                </tr>
                                <tr>
                                    <td>Registered</td>
                                    <td><?= date('d M Y, H:i', strtotime($row['registered_at'])) ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-result">
                    ⚠️ No registered device found for "<strong><?= htmlspecialchars($search) ?></strong>". This device may not be registered.
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</body>

</html>