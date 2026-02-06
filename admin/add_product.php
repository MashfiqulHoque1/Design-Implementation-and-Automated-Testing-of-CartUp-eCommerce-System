<?php
require_once '../includes/db_connect.php';

// Redirect if not admin
if (!is_admin()) {
    redirect('../admin_login.php');
}

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = clean_input($_POST['name']);
    $description = clean_input($_POST['description']);
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $image = $_FILES['image']['name'];
    
    $errors = [];
    
    // Validation
    if (empty($name)) {
        $errors[] = "Product name is required";
    }
    
    if (empty($description)) {
        $errors[] = "Product description is required";
    }
    
    if ($category_id <= 0) {
        $errors[] = "Please select a category";
    }
    
    if ($price <= 0) {
        $errors[] = "Price must be greater than 0";
    }
    
    if ($stock < 0) {
        $errors[] = "Stock cannot be negative";
    }
    
    // Image upload or URL
    $image = 'placeholder.jpg'; // Default placeholder
    $image_url = clean_input($_POST['image_url'] ?? '');
    
    // Priority: uploaded file > URL
    if (!empty($_FILES['image']['name'])) {
        // Handle file upload
        $target_dir = "../assets/images/products/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            $errors[] = "File is not an image.";
        }
        
        // Check file size (5MB limit)
        if ($_FILES["image"]["size"] > 5000000) {
            $errors[] = "Sorry, your file is too large.";
        }
        
        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
        
        // Generate unique filename
        $image = uniqid() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image;
    } elseif (!empty($image_url)) {
        // Handle URL input
        if (filter_var($image_url, FILTER_VALIDATE_URL)) {
            // Download image from URL
            $image_content = @file_get_contents($image_url);
            if ($image_content !== false) {
                $filename = uniqid() . '_url_image.jpg';
                $target_file = "../assets/images/products/" . $filename;
                
                if (file_put_contents($target_file, $image_content)) {
                    $image = $filename;
                } else {
                    $errors[] = "Failed to download image from URL";
                }
            } else {
                $errors[] = "Invalid image URL";
            }
        } else {
            $errors[] = "Invalid image URL format";
        }
    }
    
    if (empty($errors)) {
        // Upload image if provided
        if (!empty($_FILES['image']['name'])) {
            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $errors[] = "Sorry, there was an error uploading your file.";
            }
        }
        
        if (empty($errors)) {
            // Insert product
            $insert_query = "INSERT INTO products (name, description, category_id, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ssidis", $name, $description, $category_id, $price, $stock, $image);
            
            if ($stmt->execute()) {
                showToast('Product added successfully!');
                redirect('products.php');
            } else {
                $errors[] = "Error adding product";
            }
        }
    }
    
    foreach ($errors as $error) {
        showToast($error, 'error');
    }
}

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories = $conn->query($categories_query);
?>

<?php include '../includes/header.php'; ?>

<!-- Add Product Header -->
<section class="py-4 bg-dark text-white">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Add New Product</h1>
                <p class="mb-0">Add a new product to your inventory</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="products.php" class="btn btn-outline-light">
                    <i class="fas fa-arrow-left me-2"></i>Back to Products
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Add Product Content -->
<section class="py-4">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2">
                <div class="admin-sidebar">
                    <div class="p-3">
                        <h6 class="text-white mb-3">Navigation</h6>
                        <nav class="nav flex-column">
                            <a href="index.php" class="nav-link">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                            <a href="products.php" class="nav-link active">
                                <i class="fas fa-box me-2"></i>Products
                            </a>
                            <a href="categories.php" class="nav-link">
                                <i class="fas fa-tags me-2"></i>Categories
                            </a>
                            <a href="orders.php" class="nav-link">
                                <i class="fas fa-shopping-cart me-2"></i>Orders
                            </a>
                            <a href="users.php" class="nav-link">
                                <i class="fas fa-users me-2"></i>Users
                            </a>
                            <a href="../index.php" class="nav-link" target="_blank">
                                <i class="fas fa-eye me-2"></i>View Website
                            </a>
                            <a href="../logout.php" class="nav-link">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10">
                <div class="admin-content">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Product Name *</label>
                                    <input type="text" name="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                           placeholder="Enter product name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Product Description *</label>
                                    <textarea name="description" class="form-control" rows="5" 
                                              placeholder="Enter product description" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Category *</label>
                                        <select name="category_id" class="form-select" required>
                                            <option value="">Select Category</option>
                                            <?php while ($category = $categories->fetch_assoc()): ?>
                                                <option value="<?php echo $category['id']; ?>" 
                                                        <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($category['name']); ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Price ($) *</label>
                                        <input type="number" name="price" class="form-control" 
                                               value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" 
                                               placeholder="0.00" step="0.01" min="0" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Stock Quantity *</label>
                                        <input type="number" name="stock" class="form-control" 
                                               value="<?php echo htmlspecialchars($_POST['stock'] ?? ''); ?>" 
                                               placeholder="0" min="0" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Product Image</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="file" name="image" class="form-control" accept="image/*">
                                            <small class="text-muted">Upload from your device</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">OR</label>
                                            <input type="url" name="image_url" class="form-control" 
                                                   placeholder="https://example.com/image.jpg"
                                                   value="<?php echo htmlspecialchars($_POST['image_url'] ?? ''); ?>">
                                            <small class="text-muted">Enter image URL</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button type="submit" name="add_product" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Add Product
                                    </button>
                                    <a href="products.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Product Preview</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center">
                                            <img src="../assets/images/placeholder.jpg" 
                                                 id="previewImage" 
                                                 alt="Product preview" 
                                                 style="width: 200px; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                                            <h6 id="previewName">Product Name</h6>
                                            <p class="text-muted" id="previewDescription">Product description will appear here...</p>
                                            <h5 id="previewPrice">$0.00</h5>
                                            <span class="badge bg-success" id="previewStock">In Stock</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">Tips</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0 small">
                                            <li class="mb-2">
                                                <i class="fas fa-lightbulb text-warning me-2"></i>
                                                Use descriptive product names
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-lightbulb text-warning me-2"></i>
                                                Include detailed descriptions
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-lightbulb text-warning me-2"></i>
                                                Use high-quality images
                                            </li>
                                            <li class="mb-0">
                                                <i class="fas fa-lightbulb text-warning me-2"></i>
                                                Set competitive prices
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Live preview
    function updatePreview() {
        const name = $('input[name="name"]').val() || 'Product Name';
        const description = $('textarea[name="description"]').val() || 'Product description will appear here...';
        const price = $('input[name="price"]').val() || '0.00';
        const stock = $('input[name="stock"]').val() || '0';
        
        $('#previewName').text(name);
        $('#previewDescription').text(description.substring(0, 100) + (description.length > 100 ? '...' : ''));
        $('#previewPrice').text('$' + parseFloat(price).toFixed(2));
        
        if (stock > 0) {
            $('#previewStock').text(stock + ' units').removeClass('bg-danger').addClass('bg-success');
        } else {
            $('#previewStock').text('Out of Stock').removeClass('bg-success').addClass('bg-danger');
        }
    }
    
    // Image preview
    $('input[name="image"]').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImage').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
    
    // URL image preview
    $('input[name="image_url"]').on('input', function() {
        const url = $(this).val();
        if (url && isValidUrl(url)) {
            $('#previewImage').attr('src', url);
        }
    });
    
    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }
    
    // Update preview on input change
    $('input[name="name"], textarea[name="description"], input[name="price"], input[name="stock"]').on('input', updatePreview);
    
    // Initialize preview
    updatePreview();
});
</script>
