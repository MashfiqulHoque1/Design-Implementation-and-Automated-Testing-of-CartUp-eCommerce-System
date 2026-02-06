<?php
// Database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'cartup_dummmy_ecommerce_db';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Start session
session_start();

// Helper functions
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function is_product_in_wishlist($product_id) {
    global $conn;
    
    // Temporarily disabled to fix product display issue
    // TODO: Create wishlist table to enable this functionality
    return false;
    
    if (!is_logged_in()) {
        return false;
    }
    
    $user_id = $_SESSION['user_id'];
    $check_query = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function format_price($price) {
    return '$' . number_format($price, 2);
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function showToast($message, $type = 'success') {
    // Store toast message in session for display on next page load
    if (!isset($_SESSION['toasts'])) {
        $_SESSION['toasts'] = [];
    }
    $_SESSION['toasts'][] = ['message' => $message, 'type' => $type];
}

function displayToasts() {
    if (isset($_SESSION['toasts']) && !empty($_SESSION['toasts'])) {
        foreach ($_SESSION['toasts'] as $toast) {
            echo "<script>showToast('" . addslashes($toast['message']) . "', '" . $toast['type'] . "');</script>";
        }
        unset($_SESSION['toasts']);
    }
}
?>
