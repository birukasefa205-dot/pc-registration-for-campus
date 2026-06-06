<?php
require 'db_connect.php';

$admin_pass    = password_hash('admin123',    PASSWORD_BCRYPT);
$security_pass = password_hash('security123', PASSWORD_BCRYPT);

// Clear old accounts
$conn->query("DELETE FROM admins");
$conn->query("DELETE FROM security_users");

// Insert fresh accounts
$conn->query("INSERT INTO admins (username, password) VALUES ('admin', '$admin_pass')");
$conn->query("INSERT INTO security_users (username, password) VALUES ('security', '$security_pass')");

echo "<h2 style='color:green'>✅ Done! Accounts created successfully.</h2>";
echo "<p>Admin → username: <b>admin</b> | password: <b>admin123</b></p>";
echo "<p>Security → username: <b>security</b> | password: <b>security123</b></p>";
echo "<br><a href='home.html'>Go to Home</a>";
?>