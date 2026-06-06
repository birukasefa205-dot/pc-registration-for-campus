<?php
// =============================================
// db_connect.php - Database Connection
// =============================================

if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'root');       // Change to your MySQL username
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');           // Change to your MySQL password
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'pc_registration');
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

$result = $conn->query("SHOW TABLES LIKE 'security_users'");
if ($result && $result->num_rows === 1) {
    $col = $conn->query("SHOW COLUMNS FROM security_users LIKE 'status'");
    if ($col && $col->num_rows === 0) {
        $conn->query("ALTER TABLE security_users ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'allowed' AFTER password");
    }
}

$registrationTable = $conn->query("SHOW TABLES LIKE 'registrations'");
if ($registrationTable && $registrationTable->num_rows === 1) {
    $colPhone = $conn->query("SHOW COLUMNS FROM registrations LIKE 'phone_number'");
    if ($colPhone && $colPhone->num_rows === 0) {
        $conn->query("ALTER TABLE registrations ADD COLUMN phone_number VARCHAR(50) NULL DEFAULT NULL AFTER student_id");
    }

    $colPrinted = $conn->query("SHOW COLUMNS FROM registrations LIKE 'id_card_printed_at'");
    if ($colPrinted && $colPrinted->num_rows === 0) {
        $conn->query("ALTER TABLE registrations ADD COLUMN id_card_printed_at TIMESTAMP NULL DEFAULT NULL AFTER registered_at");
    }
}
