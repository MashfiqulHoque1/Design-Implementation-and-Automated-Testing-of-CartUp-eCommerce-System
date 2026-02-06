<?php
require_once 'includes/db_connect.php';

// Redirect if already logged in as admin
if (is_admin()) {
    redirect('admin/index.php');
}

// Handle admin login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    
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
        // Check admin credentials
        $query = "SELECT * FROM users WHERE email = ? AND role = 'admin'";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Set session
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['user_email'] = $admin['email'];
            $_SESSION['user_role'] = 'admin';
            
            showToast('Welcome to Admin Panel, ' . $admin['name'] . '!');
            redirect('admin/index.php');
        } else {
            $errors[] = "Invalid admin credentials";
        }
    }
    
    foreach ($errors as $error) {
        showToast($error, 'error');
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Admin Login Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <div class="mb-3">
                                <i class="fas fa-cog fa-3x text-primary"></i>
                            </div>
                            <h2 class="font-montserrat">Admin Login</h2>
                            <p class="text-muted">Access the admin dashboard</p>
                        </div>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Admin Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" 
                                           placeholder="Enter admin email" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control" 
                                           placeholder="Enter admin password" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-password" 
                                            data-target="input[name='password']">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" name="admin_login" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Admin Panel
                            </button>
                            
                            <div class="text-center">
                                <a href="index.php" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Store
                                </a>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <!-- Demo Credentials -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Demo Credentials</h6>
                            <p class="mb-1 small">
                                <strong>Email:</strong> admin@cartup.com<br>
                                <strong>Password:</strong> admin123
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
