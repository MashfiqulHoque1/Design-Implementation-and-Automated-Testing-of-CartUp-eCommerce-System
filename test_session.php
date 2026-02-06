<?php
require_once 'includes/db_connect.php';

echo "<h2>Session Test</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . "<br><br>";

echo "<h2>Current Session Data</h2>";
echo "<pre>" . print_r($_SESSION, true) . "</pre><br>";

echo "<h2>is_admin() Function Test</h2>";
echo "is_admin() returns: " . (is_admin() ? 'TRUE' : 'FALSE') . "<br>";
echo "Session role check: " . (isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'NOT SET') . "<br>";
echo "Session ID check: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NOT SET') . "<br>";

// Simulate admin login
echo "<h2>Simulating Admin Login</h2>";
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Admin';
$_SESSION['user_email'] = 'admin@cartup.com';
$_SESSION['user_role'] = 'admin';

echo "After setting session:<br>";
echo "is_admin() returns: " . (is_admin() ? 'TRUE' : 'FALSE') . "<br>";
echo "<a href='admin/index.php'>Try Admin Panel</a><br>";
echo "<a href='admin_login.php'>Go to Login</a><br>";
echo "<a href='logout.php'>Logout</a>";
?>
