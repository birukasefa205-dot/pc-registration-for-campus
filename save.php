<?php
// save.php - Handles student PC registration form submission
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname   = trim($_POST['fullname']);
    $model      = trim($_POST['model']);
    $department = trim($_POST['department']);
    $phone_number = trim($_POST['phone_number']);
    $student_id = trim($_POST['student_id']);
    $serial_no  = trim($_POST['serial_no']);

    if ($phone_number === '') {
        header("Location: registration.html?error=phone");
        exit;
    }

    // ---- Handle photo upload ----
    $photo_filename = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $upload_dir = 'uploads/';

        // Create uploads folder if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            header("Location: registration.html?error=upload");
            exit;
        }

        // Unique filename to avoid collisions
        $photo_filename = uniqid('pc_', true) . '.' . $ext;
        $target = $upload_dir . $photo_filename;

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            header("Location: registration.html?error=upload");
            exit;
        }
    }

    // ---- Insert into database ----
    $stmt = $conn->prepare(
        "INSERT INTO registrations (fullname, model, department, phone_number, student_id, serial_no, photo)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssssss", $fullname, $model, $department, $phone_number, $student_id, $serial_no, $photo_filename);

    if ($stmt->execute()) {
        header("Location: registration.html?success=1");
    } else {
        // Duplicate serial number or other DB error
        $errcode = $conn->errno;
        if ($errcode === 1062) {
            header("Location: registration.html?error=duplicate");
        } else {
            header("Location: registration.html?error=db");
        }
    }
    exit;
}
