<?php
require_once '../includes/db_connect.php';

// Redirect if not admin
if (!is_admin()) {
    redirect('../admin_login.php');
}

// Handle product actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_product'])) {
        $product_id = (int)$_POST['product_id'];
        
        // Delete product
        $delete_query = "DELETE FROM products WHERE id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $product_id);
        
        if ($stmt->execute()) {
            showToast('Product deleted successfully');
        } else {
            showToast('Error deleting product', 'error');
        }
        
        redirect('products.php');
    }
}

// Get products with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Build query
$where_conditions = ["1=1"];
$params = [];
$types = "";

if (!empty($search)) {
    $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_param = "%" . $search . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if ($category_filter > 0) {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $category_filter;
    $types .= "i";
}

$where_clause = "WHERE " . implode(" AND ", $where_conditions);

// Get total products
$count_query = "SELECT COUNT(*) as total FROM products p $where_clause";
$stmt = $conn->prepare($count_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total_products = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$products_query = "SELECT p.*, c.name as category_name FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.id 
                   $where_clause 
                   ORDER BY p.created_at DESC 
                   LIMIT $per_page OFFSET $offset";
$stmt = $conn->prepare($products_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories = $conn->query($categories_query);
?>

<?php include '../includes/header.php'; ?>

<!-- Admin Products Header -->
<section class="py-4 bg-dark text-white">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Manage Products</h1>
                <p class="mb-0">View, edit, and manage your product inventory</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="add_product.php" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Add New Product
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Products Content -->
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
                <!-- Filters -->
                <div class="admin-content mb-4">
                    <form method="GET" action="">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Search Products</label>
                                <input type="text" name="search" class="form-control" 
                                       value="<?php echo htmlspecialchars($search); ?>" 
                                       placeholder="Search by name or description...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    <?php while ($category = $categories->fetch_assoc()): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                                <?php echo $category_filter == $category['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="products.php" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-times me-2"></i>Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Products Table -->
                <div class="admin-content">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($product = $products->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <img src="../assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                                 onerror="this.src='../assets/images/placeholder.jpg'">
                                        </td>
                                        <td>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($product['name']); ?></h6>
                                            <small class="text-muted"><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . '...'; ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                        </td>
                                        <td><?php echo format_price($product['price']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $product['stock'] > 10 ? 'success' : ($product['stock'] > 0 ? 'warning' : 'danger'); ?>">
                                                <?php echo $product['stock']; ?> units
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                                <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($product['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-primary" 
                                                        onclick="editProduct(<?php echo $product['id']; ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="confirmDelete(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Products pagination" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                    
                    <?php if ($products->num_rows === 0): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-box fa-3x text-muted mb-3"></i>
                            <h5>No products found</h5>
                            <p class="text-muted">Try adjusting your search criteria or add new products.</p>
                            <a href="add_product.php" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Product
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
            </div>
            <form method="POST" action="edit_product.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="product_id" id="editProductId">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Product Name *</label>
                                <input type="text" name="name" id="editProductName" class="form-control" 
                                       placeholder="Enter product name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Product Description *</label>
                                <textarea name="description" id="editProductDescription" class="form-control" rows="4" 
                                          placeholder="Enter product description" required></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Category *</label>
                                    <select name="category_id" id="editProductCategory" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <?php 
                                        $categories_query = "SELECT * FROM categories ORDER BY name";
                                        $categories_result = $conn->query($categories_query);
                                        while ($category = $categories_result->fetch_assoc()): 
                                        ?>
                                            <option value="<?php echo $category['id']; ?>">
                                                <?php echo htmlspecialchars($category['name']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Price ($) *</label>
                                    <input type="number" name="price" id="editProductPrice" class="form-control" 
                                           placeholder="0.00" step="0.01" min="0" required>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Stock Quantity *</label>
                                    <input type="number" name="stock" id="editProductStock" class="form-control" 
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
                                               id="editImageUrl">
                                        <small class="text-muted">Enter image URL</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Current Product</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <img id="editProductImage" src="" alt="Product" 
                                             style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;"
                                             onerror="this.src='../assets/images/placeholder.jpg'">
                                        <h6 id="editProductPreviewName"></h6>
                                        <p id="editProductPreviewPrice" class="mb-0"></p>
                                        <span id="editProductPreviewStock" class="badge"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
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
                <p>Are you sure you want to delete "<span id="deleteProductName"></span>"?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                <form method="POST" action="" id="deleteForm">
                    <input type="hidden" name="product_id" id="deleteProductId">
                    <button type="submit" name="delete_product" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Delete confirmation
    window.confirmDelete = function(productId, productName) {
        $('#deleteProductId').val(productId);
        $('#deleteProductName').text(productName);
        $('#deleteModal').modal('show');
    };
    
    // Edit product
    window.editProduct = function(productId) {
        // Load product data via AJAX
        $.ajax({
            url: 'get_product.php',
            method: 'POST',
            data: { product_id: productId },
            dataType: 'json',
            success: function(product) {
                // Fill modal with product data
                $('#editProductId').val(product.id);
                $('#editProductName').val(product.name);
                $('#editProductDescription').val(product.description);
                $('#editProductCategory').val(product.category_id);
                $('#editProductPrice').val(product.price);
                $('#editProductStock').val(product.stock);
                $('#editImageUrl').val(''); // Clear URL field
                
                // Update preview
                $('#editProductImage').attr('src', '../assets/images/products/' + (product.image || 'placeholder.jpg'));
                $('#editProductPreviewName').text(product.name);
                $('#editProductPreviewPrice').text('$' + parseFloat(product.price).toFixed(2));
                
                var stockBadge = $('#editProductPreviewStock');
                if (product.stock > 0) {
                    stockBadge.text(product.stock + ' in stock').removeClass('bg-danger').addClass('bg-success');
                } else {
                    stockBadge.text('Out of Stock').removeClass('bg-success').addClass('bg-danger');
                }
                
                // Show modal
                $('#editProductModal').modal('show');
            },
            error: function() {
                showToast('Error loading product data', 'error');
            }
        });
    };
    
    // URL image preview for edit modal
    $('#editImageUrl').on('input', function() {
        const url = $(this).val();
        if (url && isValidUrl(url)) {
            $('#editProductImage').attr('src', url);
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
});
</script>
