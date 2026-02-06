<?php
require_once 'includes/db_connect.php';

echo "<h2>Database Connection Debug</h2>";
echo "Database: " . $database . "<br>";
echo "Connection: " . ($conn->connect_error ? "Failed: " . $conn->connect_error : "Success") . "<br><br>";

echo "<h2>Admin User Check</h2>";
$query = "SELECT * FROM users WHERE email = ? AND role = 'admin'";
$stmt = $conn->prepare($query);
$email = 'admin@cartup.com';
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

echo "Query executed<br>";
echo "Found users: " . $result->num_rows . "<br><br>";

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "Admin found:<br>";
    echo "ID: " . $admin['id'] . "<br>";
    echo "Name: " . htmlspecialchars($admin['name']) . "<br>";
    echo "Email: " . htmlspecialchars($admin['email']) . "<br>";
    echo "Role: " . htmlspecialchars($admin['role']) . "<br>";
    echo "Password Hash: " . substr($admin['password'], 0, 20) . "...<br><br>";
    
    // Test password verification
    $test_password = 'admin123';
    if (password_verify($test_password, $admin['password'])) {
        echo "✅ Password verification SUCCESS for 'admin123'<br>";
    } else {
        echo "❌ Password verification FAILED for 'admin123'<br>";
    }
} else {
    echo "❌ No admin user found!<br>";
}

echo "<h2>All Users in Database</h2>";
$all_users = $conn->query("SELECT id, name, email, role FROM users");
while ($user = $all_users->fetch_assoc()) {
    echo "ID: " . $user['id'] . " | Name: " . htmlspecialchars($user['name']) . 
         " | Email: " . htmlspecialchars($user['email']) . 
         " | Role: " . htmlspecialchars($user['role']) . "<br>";
}

echo "<h2>Session Status</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Data: <pre>" . print_r($_SESSION, true) . "</pre>";
?>
