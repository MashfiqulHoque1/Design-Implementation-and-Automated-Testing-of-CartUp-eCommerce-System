<?php
require_once '../includes/db_connect.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('../index.php');
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    $errors = [];
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if (empty($errors)) {
        // Check user credentials
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            // Remember me functionality
            if ($remember) {
                setcookie('remember_email', $email, time() + (30 * 24 * 60 * 60), '/');
            } else {
                setcookie('remember_email', '', time() - 3600, '/');
            }
            
            // Redirect to intended page or dashboard
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '../index.php';
            showToast('Welcome back, ' . $user['name'] . '!');
            redirect($redirect);
        } else {
            $errors[] = "Invalid email or password";
        }
    }
    
    foreach ($errors as $error) {
        showToast($error, 'error');
    }
}

// Get remembered email
$remembered_email = isset($_COOKIE['remember_email']) ? $_COOKIE['remember_email'] : '';
?>

<?php include '../includes/header.php'; ?>

<!-- Login Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="font-montserrat">Welcome Back</h2>
                            <p class="text-muted">Sign in to your account</p>
                        </div>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($remembered_email); ?>" 
                                           placeholder="Enter your email" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control password-input" 
                                           placeholder="Enter your password" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-password" 
                                            data-target="input[name='password']">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                                           <?php echo $remembered_email ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>
                                <a href="forgot_password.php" class="text-decoration-none">Forgot password?</a>
                            </div>
                            
                            <button type="submit" name="login" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </button>
                            
                            <div class="text-center">
                                <p class="mb-0">Don't have an account? 
                                    <a href="signup.php" class="text-decoration-none">Sign up</a>
                                </p>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <!-- Social Login -->
                        <div class="text-center">
                            <p class="text-muted mb-3">Or continue with</p>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-primary flex-fill">
                                    <i class="fab fa-facebook-f me-2"></i>Facebook
                                </button>
                                <button class="btn btn-outline-danger flex-fill">
                                    <i class="fab fa-google me-2"></i>Google
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Security Notice -->
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-info-circle me-2"></i>Demo Account</h6>
                    <p class="mb-1 small">
                        <strong>Email:</strong> user@cartup.com<br>
                        <strong>Password:</strong> password123
                    </p>
                    <p class="mb-0 small">
                        <strong>Admin:</strong> admin@cartup.com / admin123
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Social login buttons (demo)
    $('.btn-outline-primary, .btn-outline-danger').on('click', function() {
        showToast('Social login is not available in this demo', 'error');
    });
});
</script>
