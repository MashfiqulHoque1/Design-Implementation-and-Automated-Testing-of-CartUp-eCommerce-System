<?php
require_once 'includes/db_connect.php';

// Get search query
$search_query = isset($_GET['q']) ? clean_input($_GET['q']) : '';

if (empty($search_query)) {
    redirect('index.php');
}

// Search products
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

$where_conditions = ["p.stock > 0", "(p.name LIKE ? OR p.description LIKE ?)"];
$params = ["%$search_query%", "%$search_query%"];
$types = "ss";

// Get total products
$count_query = "SELECT COUNT(DISTINCT p.id) as total 
                FROM products p 
                WHERE " . implode(" AND ", $where_conditions);
$stmt = $conn->prepare($count_query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$total_products = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$products_query = "SELECT p.*, c.name as category_name 
                   FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.id 
                   WHERE " . implode(" AND ", $where_conditions) . " 
                   ORDER BY p.created_at DESC 
                   LIMIT $per_page OFFSET $offset";
$stmt = $conn->prepare($products_query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();
?>

<?php include 'includes/header.php'; ?>

<!-- Search Header -->
<section class="py-4 bg-light">
    <div class="container">
        <h1 class="h3 mb-0">Search Results</h1>
        <p class="text-muted mb-0">
            <?php echo $total_products; ?> results found for "<?php echo htmlspecialchars($search_query); ?>"
        </p>
    </div>
</section>

<!-- Search Results -->
<section class="py-5">
    <div class="container">
        <?php if ($products->num_rows > 0): ?>
            <div class="product-grid">
                <?php while ($product = $products->fetch_assoc()): ?>
                    <div class="product-card animate-slide-up">
                        <div class="position-relative">
                            <img src="assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='assets/images/placeholder.jpg'">
                            
                            <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                                <span class="position-absolute top-0 end-0 m-2 badge bg-warning">Low Stock</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body">
                            <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price"><?php echo format_price($product['price']); ?></span>
                                <span class="badge bg-info"><?php echo htmlspecialchars($product['category_name']); ?></span>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                                <button class="btn btn-primary add-to-cart-btn" 
                                        data-product-id="<?php echo $product['id']; ?>"
                                        <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    <?php echo $product['stock'] <= 0 ? 'Out of Stock' : 'Add to Cart'; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Search results pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?q=<?php echo urlencode($search_query); ?>&page=<?php echo $page - 1; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?q=<?php echo urlencode($search_query); ?>&page=<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?q=<?php echo urlencode($search_query); ?>&page=<?php echo $page + 1; ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
            
        <?php else: ?>
            <!-- No Results -->
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-4"></i>
                <h3>No products found</h3>
                <p class="text-muted mb-4">We couldn't find any products matching "<?php echo htmlspecialchars($search_query); ?>"</p>
                <div class="mb-4">
                    <h5>Suggestions:</h5>
                    <ul class="list-unstyled">
                        <li>Check your spelling</li>
                        <li>Try more general keywords</li>
                        <li>Browse our categories</li>
                    </ul>
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="shop.php" class="btn btn-primary">Browse All Products</a>
                    <a href="categories.php" class="btn btn-outline-primary">Browse Categories</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
