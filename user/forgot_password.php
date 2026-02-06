<?php
require_once '../includes/db_connect.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('../index.php');
}

// Handle password reset request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $email = clean_input($_POST['email']);
    
    $errors = [];
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($errors)) {
        // Check if email exists
        $query = "SELECT id, name FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        if ($user) {
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database (you'd need a password_resets table for this)
            // For demo purposes, we'll just show success message
            
            showToast('Password reset link has been sent to your email address. (Demo: Check console for token)');
            echo "<script>console.log('Reset token: $token');</script>";
            
            // In a real application, you would send an email with the reset link
            // mail($email, 'Password Reset', "Click here to reset: reset_password.php?token=$token");
            
            redirect('login.php');
        } else {
            $errors[] = "Email not found";
        }
    }
    
    foreach ($errors as $error) {
        showToast($error, 'error');
    }
}
?>

<?php include '../includes/header.php'; ?>

<!-- Forgot Password Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="mb-3">
                                <i class="fas fa-key fa-3x text-primary"></i>
                            </div>
                            <h2 class="font-montserrat">Forgot Password?</h2>
                            <p class="text-muted">Enter your email address and we'll send you a link to reset your password</p>
                        </div>
                        
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" 
                                           placeholder="Enter your email address" required>
                                </div>
                            </div>
                            
                            <button type="submit" name="submit" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                            </button>
                            
                            <div class="text-center">
                                <p class="mb-0">
                                    <a href="login.php" class="text-decoration-none">
                                        <i class="fas fa-arrow-left me-1"></i>Back to Login
                                    </a>
                                </p>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <!-- Help Section -->
                        <div class="text-center">
                            <h6 class="mb-3">Need Help?</h6>
                            <p class="text-muted small mb-3">
                                If you don't receive the email within a few minutes, please check your spam folder.
                            </p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="#" class="text-decoration-none">
                                    <i class="fas fa-envelope me-1"></i>Contact Support
                                </a>
                                <a href="#" class="text-decoration-none">
                                    <i class="fas fa-phone me-1"></i>Call Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Security Notice -->
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-shield-alt me-2"></i>Security Notice</h6>
                    <p class="mb-0 small">
                        For demo purposes, any valid email format will work. In a real application, 
                        only registered emails would receive reset links.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
