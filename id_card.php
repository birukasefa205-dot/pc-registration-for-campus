<?php
session_start();
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['security_id'])) {
    header('Location: index.php?error=1');
    exit;
}
require 'db_connect.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo 'Invalid ID';
    exit;
}

$stmt = $conn->prepare('SELECT fullname, model, serial_no, student_id, phone_number, photo, registered_at FROM registrations WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows !== 1) {
    echo 'Record not found';
    exit;
}
$row = $res->fetch_assoc();

// Ensure the printed timestamp column exists before updating it
$columnCheck = $conn->query("SHOW COLUMNS FROM registrations LIKE 'id_card_printed_at'");
if ($columnCheck && $columnCheck->num_rows === 0) {
    $conn->query("ALTER TABLE registrations ADD COLUMN id_card_printed_at TIMESTAMP NULL DEFAULT NULL");
}

$updateStmt = $conn->prepare('UPDATE registrations SET id_card_printed_at = NOW() WHERE id = ? AND id_card_printed_at IS NULL');
if ($updateStmt) {
    $updateStmt->bind_param('i', $id);
    $updateStmt->execute();
}

$fullname = htmlspecialchars($row['fullname']);
$model = htmlspecialchars($row['model']);
$serial = htmlspecialchars($row['serial_no']);
$studentId = htmlspecialchars($row['student_id']);
$phoneNumber = htmlspecialchars($row['phone_number']);
$issued = date('d M Y', strtotime($row['registered_at']));
$photoSrc = null;
if (!empty($row['photo']) && file_exists('uploads/' . $row['photo'])) {
    $photoSrc = 'uploads/' . rawurlencode($row['photo']);
}

$qrData = urlencode('ID:' . $id . '|SN:' . $row['serial_no'] . '|SID:' . $row['student_id']);
$qrUrl = 'https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=' . $qrData . '&choe=UTF-8';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - <?= $fullname ?></title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e8f3ff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .page {
            width: 100%;
            max-width: 920px;
        }

        .card-container {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 24px;
            align-items: start;
        }

        .card {
            width: 100%;
            border-radius: 24px;
            overflow: hidden;
            background: linear-gradient(135deg, #0b1433 0%, #2554fb 100%);
            color: #fff;
            box-shadow: 0 18px 45px rgba(8, 14, 39, 0.25);
            display: flex;
            gap: 22px;
            padding: 24px;
            min-height: 420px;
        }

        .card-side {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-side.left {
            flex: 1.7;
            gap: 18px;
        }

        .card-side.right {
            flex: 0 0 260px;
            align-items: center;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 22px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: #fff;
            display: grid;
            place-items: center;
            overflow: hidden;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .brand-text .name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .brand-text .desc {
            color: rgba(255, 255, 255, 0.75);
            font-size: 14px;
        }

        .card-title {
            margin: 0;
            font-size: 28px;
            letter-spacing: 0.02em;
        }

        .card-meta {
            color: rgba(255, 255, 255, 0.78);
            font-size: 14px;
            margin-top: 4px;
        }

        .id-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .id-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .id-value {
            font-size: 16px;
            font-weight: 700;
        }

        .info-box {
            background: rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            padding: 18px;
            margin-top: 18px;
        }

        .info-box h2 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 0.01em;
        }

        .info-box p {
            margin: 10px 0 0;
            color: rgba(255, 255, 255, 0.88);
            font-size: 15px;
            line-height: 1.6;
        }

        .data-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .data-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin: 12px 0;
            font-size: 15px;
        }

        .data-list li span:first-child {
            color: rgba(255, 255, 255, 0.75);
        }

        .data-list li span:last-child {
            font-weight: 700;
        }

        .photo-box {
            width: 162px;
            height: 162px;
            border-radius: 22px;
            overflow: hidden;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.08);
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .placeholder {
            font-size: 64px;
            color: #0b1433;
        }

        .qr-box {
            width: 140px;
            height: 140px;
            border-radius: 18px;
            background: #fff;
            padding: 10px;
            display: grid;
            place-items: center;
        }

        .qr-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .verify-text {
            margin-top: 12px;
            text-align: center;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
        }

        .bottom-note {
            color: rgba(255, 255, 255, 0.78);
            font-size: 13px;
            line-height: 1.7;
            margin-top: 16px;
        }

        .print-panel {
            display: flex;
            flex-direction: column;
            gap: 16px;
            align-items: flex-end;
        }

        .print-panel button {
            border: none;
            border-radius: 16px;
            padding: 14px 22px;
            font-size: 14px;
            font-weight: 700;
            color: #0b1433;
            background: #fff;
            cursor: pointer;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
        }

        .print-panel .hint {
            color: #243859;
            font-size: 13px;
            max-width: 220px;
            text-align: right;
        }

        @media (max-width: 900px) {
            .card-container {
                grid-template-columns: 1fr;
            }

            .print-panel {
                align-items: stretch;
            }
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .print-panel,
            .print-panel button {
                display: none;
            }

            .card {
                box-shadow: none;
                background: #0b1433;
            }

            .page {
                max-width: none;
            }
        }
    </style>
</head>

<body>
    <div class="page">
        <div class="card-container">
            <section class="card">
                <div class="card-side left">
                    <div class="brand">
                        <div class="brand-logo">
                            <?php if (file_exists('mizantepi.jpg')): ?>
                                <img src="mizantepi.jpg" alt="Mizan-Tepi University logo">
                            <?php else: ?>
                                <span style="font-size:24px;font-weight:700;color:#0b1433;">MTU</span>
                            <?php endif; ?>
                        </div>
                        <div class="brand-text">
                            <div class="name">Mizan-Tepi University</div>
                            <div class="desc">University Device ID</div>
                        </div>
                    </div>

                    <div class="id-header">
                        <div>
                            <div class="id-label">Owner</div>
                            <div class="id-value"><?= $fullname ?></div>
                        </div>
                        <div style="text-align:right;">
                            <div class="id-label">Card ID</div>
                            <div class="id-value"><?= $id ?></div>
                        </div>
                    </div>

                    <div class="info-box">
                        <h2>Device & owner details</h2>
                        <ul class="data-list">
                            <li><span>Student ID</span><span><?= $studentId ?></span></li>
                            <li><span>Phone</span><span><?= $phoneNumber ?></span></li>
                            <li><span>PC Model</span><span><?= $model ?></span></li>
                            <li><span>Serial Number</span><span><?= $serial ?></span></li>
                            <li><span>Issued</span><span><?= $issued ?></span></li>
                        </ul>
                    </div>

                    <p class="bottom-note">This card certifies the registered device belongs to the named owner. Please carry it when requesting campus IT support or recovery assistance.</p>
                </div>

                <div class="card-side right">
                    <div class="photo-box">
                        <?php if ($photoSrc): ?>
                            <img src="<?= htmlspecialchars($photoSrc) ?>" alt="Photo">
                        <?php else: ?>
                            <div class="placeholder">👤</div>
                        <?php endif; ?>
                    </div>
                    <div class="qr-box">
                        <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR Code">
                    </div>
                    <div class="verify-text">Scan to verify this registration record online.</div>
                </div>
            </section>

            <aside class="print-panel">
                <button onclick="window.print()">Print ID Card</button>
                <div class="hint">Preview looks best on A4. Use browser print to save as PDF.</div>
            </aside>
        </div>
    </div>
</body>

</html>