<?php
require_once 'includes/db_connect.php';

// Destroy session
session_destroy();

// Clear remember cookie if exists
setcookie('remember_email', '', time() - 3600, '/');

// Redirect to admin login
showToast('You have been logged out successfully');
redirect('admin_login.php');
?>
