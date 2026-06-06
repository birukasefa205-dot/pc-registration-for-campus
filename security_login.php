<?php
// security_login.php
require 'db_connect.php';
require_once 'session.php';
secure_session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM security_users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($user['status'] !== 'allowed') {
            header("Location: security.html?error=blocked");
            exit;
        }
        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['security_id'] = $user['id'];
            $_SESSION['security_username'] = $user['username'];
            $_SESSION['last_activity'] = time();
            header("Location: security_dashboard.php");
            exit;
        }
    }

    header("Location: security.html?error=1");
    exit;
}
