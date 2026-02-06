<?php
require_once 'includes/db_connect.php';

// Clear any existing session
session_destroy();
session_start();

// Force admin login check
echo "<h2>Admin Security Test</h2>";
echo "Session cleared and restarted.<br>";

// Test if we can access admin without login
echo "Testing admin access without login...<br>";

if (is_admin()) {
    echo "❌ SECURITY ISSUE: Admin access without login!<br>";
} else {
    echo "✅ Security OK: Cannot access admin without login<br>";
}

echo "<br><a href='admin_login.php'>Go to Admin Login</a><br>";
echo "<a href='admin/index.php'>Try Admin Panel (should redirect)</a>";
?>
