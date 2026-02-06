<?php
require_once '../includes/db_connect.php';

// Redirect if not admin
if (!is_admin()) {
    redirect('../admin_login.php');
}

// Handle category actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $name = clean_input($_POST['name']);
        
        $errors = [];
        
        if (empty($name)) {
            $errors[] = "Category name is required";
        }
        
        // Check if category already exists
        $check_query = "SELECT id FROM categories WHERE name = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = "Category already exists";
        }
        
        if (empty($errors)) {
            $insert_query = "INSERT INTO categories (name) VALUES (?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("s", $name);
            
            if ($stmt->execute()) {
                showToast('Category added successfully!');
                redirect('categories.php');
            } else {
                $errors[] = "Error adding category";
            }
        }
        
        foreach ($errors as $error) {
            showToast($error, 'error');
        }
    }
    
    if (isset($_POST['edit_category'])) {
        $category_id = (int)$_POST['category_id'];
        $name = clean_input($_POST['name']);
        
        $errors = [];
        
        if (empty($name)) {
            $errors[] = "Category name is required";
        }
        
        if (empty($errors)) {
            $update_query = "UPDATE categories SET name = ? WHERE id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("si", $name, $category_id);
            
            if ($stmt->execute()) {
                showToast('Category updated successfully!');
                redirect('categories.php');
            } else {
                $errors[] = "Error updating category";
            }
        }
        
        foreach ($errors as $error) {
            showToast($error, 'error');
        }
    }
    
    if (isset($_POST['delete_category'])) {
        $category_id = (int)$_POST['category_id'];
        
        // Check if category has products
        $check_query = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        
        if ($result['count'] > 0) {
            showToast('Cannot delete category with existing products', 'error');
        } else {
            $delete_query = "DELETE FROM categories WHERE id = ?";
            $stmt = $conn->prepare($delete_query);
            $stmt->bind_param("i", $category_id);
            
            if ($stmt->execute()) {
                showToast('Category deleted successfully!');
            } else {
                showToast('Error deleting category', 'error');
            }
        }
        
        redirect('categories.php');
    }
}

// Get all categories
$categories_query = "SELECT c.*, COUNT(p.id) as product_count 
                    FROM categories c 
                    LEFT JOIN products p ON c.id = p.category_id 
                    GROUP BY c.id 
                    ORDER BY c.name";
$categories = $conn->query($categories_query);
?>

<?php include '../includes/header.php'; ?>

<!-- Admin Categories Header -->
<section class="py-4 bg-dark text-white">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Manage Categories</h1>
                <p class="mb-0">View and manage product categories</p>
            </div>
            <div class="col-md-6 text-md-end">
                <button class="btn btn-success" data-mdb-toggle="modal" data-mdb-target="#addCategoryModal">
                    <i class="fas fa-plus me-2"></i>Add New Category
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Categories Content -->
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
                            <a href="products.php" class="nav-link">
                                <i class="fas fa-box me-2"></i>Products
                            </a>
                            <a href="categories.php" class="nav-link active">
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
                <!-- Categories Table -->
                <div class="admin-content">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Category Name</th>
                                    <th>Products Count</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($category = $categories->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="category-icon me-3">
                                                    <?php
                                                    $icon_class = '';
                                                    switch (strtolower($category['name'])) {
                                                        case 'electronics':
                                                            $icon_class = 'fa-laptop';
                                                            break;
                                                        case 'clothing':
                                                            $icon_class = 'fa-tshirt';
                                                            break;
                                                        case 'books':
                                                            $icon_class = 'fa-book';
                                                            break;
                                                        case 'home & garden':
                                                            $icon_class = 'fa-home';
                                                            break;
                                                        case 'sports':
                                                            $icon_class = 'fa-football-ball';
                                                            break;
                                                        case 'toys':
                                                            $icon_class = 'fa-gamepad';
                                                            break;
                                                        default:
                                                            $icon_class = 'fa-tag';
                                                    }
                                                    ?>
                                                    <i class="fas <?php echo $icon_class; ?>"></i>
                                                </div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($category['name']); ?></h6>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo $category['product_count']; ?> products</span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($category['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-primary" 
                                                        onclick="editCategory(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars($category['name']); ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="confirmDelete(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars($category['name']); ?>', <?php echo $category['product_count']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if ($categories->num_rows === 0): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <h5>No categories found</h5>
                            <p class="text-muted">Start by adding your first category.</p>
                            <button class="btn btn-primary" data-mdb-toggle="modal" data-mdb-target="#addCategoryModal">
                                <i class="fas fa-plus me-2"></i>Add First Category
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" class="form-control" 
                               placeholder="Enter category name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="category_id" id="editCategoryId">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" name="name" id="editCategoryName" class="form-control" 
                               placeholder="Enter category name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_category" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete "<span id="deleteCategoryName"></span>"?</p>
                <p id="deleteWarning" class="text-danger"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                <form method="POST" action="" id="deleteForm">
                    <input type="hidden" name="category_id" id="deleteCategoryId">
                    <button type="submit" name="delete_category" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Edit category
    window.editCategory = function(categoryId, categoryName) {
        $('#editCategoryId').val(categoryId);
        $('#editCategoryName').val(categoryName);
        $('#editCategoryModal').modal('show');
    };
    
    // Delete confirmation
    window.confirmDelete = function(categoryId, categoryName, productCount) {
        $('#deleteCategoryId').val(categoryId);
        $('#deleteCategoryName').text(categoryName);
        
        if (productCount > 0) {
            $('#deleteWarning').text('Warning: This category contains ' + productCount + ' products. You cannot delete it until all products are moved or deleted.');
            $('#deleteForm button[type="submit"]').prop('disabled', true);
        } else {
            $('#deleteWarning').text('This action cannot be undone.');
            $('#deleteForm button[type="submit"]').prop('disabled', false);
        }
        
        $('#deleteModal').modal('show');
    };
});
</script>
