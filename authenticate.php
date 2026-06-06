<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: index.php?error=1');
    exit;
}

// 1) Try admins
$stmt = $conn->prepare('SELECT id, username, password FROM admins WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
    $row = $res->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        $_SESSION['role'] = 'admin';
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        // legacy keys used by old admin pages
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_username'] = $row['username'];
        header('Location: admin_dashboard.php');
        exit;
    }
}

// 2) Try security users
$stmt = $conn->prepare('SELECT id, username, password, status FROM security_users WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
    $row = $res->fetch_assoc();
    if ($row['status'] !== 'allowed') {
        header('Location: index.php?error=blocked');
        exit;
    }
    if (password_verify($password, $row['password'])) {
        $_SESSION['role'] = 'security';
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        // legacy keys used by old security pages
        $_SESSION['security_id'] = $row['id'];
        $_SESSION['security_username'] = $row['username'];
        header('Location: security_dashboard.php');
        exit;
    }
}

// Not found or wrong password
header('Location: index.php?error=1');
exit;
