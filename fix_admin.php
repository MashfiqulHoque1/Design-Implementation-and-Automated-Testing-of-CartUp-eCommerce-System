<?php
require_once 'includes/db_connect.php';

// Delete existing admin user
$delete_query = "DELETE FROM users WHERE email = 'admin@cartup.com'";
$conn->query($delete_query);

// Insert fresh admin user with correct hash
$admin_password = 'admin123';
$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
$admin_name = 'Admin';
$admin_email = 'admin@cartup.com';
$admin_role = 'admin';

$insert_query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($insert_query);
$stmt->bind_param("ssss", $admin_name, $admin_email, $admin_hash, $admin_role);
$stmt->execute();

echo "✅ Admin user reset successfully!<br>";
echo "Email: admin@cartup.com<br>";
echo "Password: admin123<br>";
echo "<a href='admin_login.php'>Go to Admin Login</a>";
?>
