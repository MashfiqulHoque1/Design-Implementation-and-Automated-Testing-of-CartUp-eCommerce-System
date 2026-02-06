<?php
require_once 'includes/db_connect.php';

// Get filter parameters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search_query = isset($_GET['q']) ? clean_input($_GET['q']) : '';
$sort_by = isset($_GET['sort']) ? clean_input($_GET['sort']) : 'newest';
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Build base query
$where_conditions = ["p.stock > 0"];
$params = [];
$types = "";

// Add category filter
if ($category_id > 0) {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

// Add search filter
if (!empty($search_query)) {
    $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_param = "%" . $search_query . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

// Add price filter
if ($max_price > 0) {
    $where_conditions[] = "p.price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

$where_clause = "WHERE " . implode(" AND ", $where_conditions);

// Add sorting
$order_by = "ORDER BY ";
switch ($sort_by) {
    case 'price_low':
        $order_by .= "p.price ASC";
        break;
    case 'price_high':
        $order_by .= "p.price DESC";
        break;
    case 'name_asc':
        $order_by .= "p.name ASC";
        break;
    case 'name_desc':
        $order_by .= "p.name DESC";
        break;
    case 'popular':
        $order_by .= "order_count DESC";
        break;
    default:
        $order_by .= "p.created_at DESC";
}

// Get total products count
$count_query = "SELECT COUNT(DISTINCT p.id) as total 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN order_items oi ON p.id = oi.product_id 
                LEFT JOIN orders o ON oi.order_id = o.id 
                $where_clause";

$stmt = $conn->prepare($count_query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total_result = $stmt->get_result();
$total_products = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$products_query = "SELECT p.*, c.name as category_name, COUNT(oi.product_id) as order_count 
                   FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.id 
                   LEFT JOIN order_items oi ON p.id = oi.product_id 
                   LEFT JOIN orders o ON oi.order_id = o.id 
                   $where_clause 
                   GROUP BY p.id 
                   $order_by 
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

// Get price range
$price_range_query = "SELECT MIN(price) as min_price, MAX(price) as max_price FROM products WHERE stock > 0";
$price_range = $conn->query($price_range_query)->fetch_assoc();
$min_price = $price_range['min_price'] ?? 0;
$max_price_range = $price_range['max_price'] ?? 1000;
?>

<?php include 'includes/header.php'; ?>

<!-- Shop Header -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">
                    <?php if (!empty($search_query)): ?>
                        Search Results for "<?php echo htmlspecialchars($search_query); ?>"
                    <?php elseif ($category_id > 0): ?>
                        <?php 
                        $category_name = '';
                        foreach ($categories as $cat) {
                            if ($cat['id'] == $category_id) {
                                $category_name = $cat['name'];
                                break;
                            }
                        }
                        echo htmlspecialchars($category_name);
                        ?>
                    <?php else: ?>
                        All Products
                    <?php endif; ?>
                </h1>
                <p class="text-muted mb-0">
                    Showing <?php echo min($per_page, $total_products); ?> of <?php echo $total_products; ?> products
                </p>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-md-end align-items-center gap-3">
                    <div class="d-flex align-items-center">
                        <label class="me-2">Sort by:</label>
                        <select id="sort-products" class="form-select form-select-sm">
                            <option value="newest" <?php echo $sort_by == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="price_low" <?php echo $sort_by == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort_by == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name_asc" <?php echo $sort_by == 'name_asc' ? 'selected' : ''; ?>>Name: A to Z</option>
                            <option value="name_desc" <?php echo $sort_by == 'name_desc' ? 'selected' : ''; ?>>Name: Z to A</option>
                            <option value="popular" <?php echo $sort_by == 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                        </select>
                    </div>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary btn-sm active" data-view="grid">
                            <i class="fas fa-th"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-view="list">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-lg-3 col-md-4">
                <div class="filter-sidebar">
                    <h5 class="filter-title">Filters</h5>
                    
                    <!-- Clear Filters -->
                    <div class="mb-4">
                        <a href="shop.php" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="fas fa-times me-2"></i>Clear All Filters
                        </a>
                    </div>
                    
                    <!-- Categories -->
                    <div class="filter-group">
                        <label class="form-label">Categories</label>
                        <div class="category-filter">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn <?php echo $category_id == 0 ? 'btn-primary' : 'btn-outline-secondary'; ?> btn-sm" 
                                        onclick="window.location.href='shop.php<?php echo isset($_GET['q']) ? '?q=' . urlencode($_GET['q']) : ''; ?><?php echo isset($_GET['sort']) ? (isset($_GET['q']) ? '&sort=' : '?sort=') . urlencode($_GET['sort']) : ''; ?><?php echo isset($_GET['max_price']) ? (isset($_GET['q']) || isset($_GET['sort']) ? '&max_price=' : '?max_price=') . urlencode($_GET['max_price']) : ''; ?>'">
                                    All Categories
                                </button>
                                <?php foreach ($categories as $category): ?>
                                    <button type="button" class="btn <?php echo $category_id == $category['id'] ? 'btn-primary' : 'btn-outline-secondary'; ?> btn-sm" 
                                            onclick="window.location.href='shop.php?category=<?php echo $category['id']; ?><?php echo isset($_GET['q']) ? '&q=' . urlencode($_GET['q']) : ''; ?><?php echo isset($_GET['sort']) ? '&sort=' . urlencode($_GET['sort']) : ''; ?><?php echo isset($_GET['max_price']) ? '&max_price=' . urlencode($_GET['max_price']) : ''; ?>'">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Price Range -->
                    <div class="filter-group">
                        <label class="form-label">Price Range</label>
                        <input type="range" class="form-range" id="price-range" 
                               min="<?php echo $min_price; ?>" 
                               max="<?php echo $max_price_range; ?>" 
                               value="<?php echo $max_price > 0 ? $max_price : $max_price_range; ?>"
                               step="10">
                        <div class="d-flex justify-content-between">
                            <span>$<?php echo $min_price; ?></span>
                            <span id="price-display">$<?php echo $max_price > 0 ? $max_price : $max_price_range; ?></span>
                        </div>
                    </div>
                    
                    <!-- Stock Status -->
                    <div class="filter-group">
                        <label class="form-label">Availability</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="in-stock" checked>
                            <label class="form-check-label" for="in-stock">
                                In Stock Only
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9 col-md-8">
                <?php if ($products->num_rows > 0): ?>
                    <div class="product-grid" id="products-container">
                        <?php 
                        while ($product = $products->fetch_assoc()): 
                        ?>
                            <div class="product-card animate-slide-up">
                                <div class="position-relative">
                                    <img src="assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         onerror="this.src='assets/images/placeholder.jpg'">
                                    
                                    <!-- Badges -->
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <?php if ($product['order_count'] > 5): ?>
                                            <span class="badge bg-danger me-1">
                                                <i class="fas fa-fire me-1"></i>Hot
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                                            <span class="badge bg-warning">Low Stock</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Quick Actions -->
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <button class="btn btn-sm btn-light wishlist-btn" 
                                                data-product-id="<?php echo $product['id']; ?>"
                                                data-mdb-toggle="tooltip" title="Add to wishlist">
                                            <i class="far fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="mb-2">
                                        <span class="badge bg-info"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                    </div>
                                    <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="product-price"><?php echo format_price($product['price']); ?></span>
                                        <small class="text-muted"><?php echo $product['stock']; ?> in stock</small>
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                        <button class="btn btn-primary btn-sm add-to-cart-btn" 
                                                data-product-id="<?php echo $product['id']; ?>"
                                                <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                            <i class="fas fa-shopping-cart me-1"></i>
                                            <?php echo $product['stock'] <= 0 ? 'Out of Stock' : 'Add to Cart'; ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Product pagination" class="mt-4">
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
                    
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4>No products found</h4>
                        <p class="text-muted">Try adjusting your filters or search terms</p>
                        <a href="shop.php" class="btn btn-primary">Browse All Products</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // DEBUG: Check how many products are loaded
    console.log('DEBUG: Products loaded:', $('#products-container .product-card').length);
    console.log('DEBUG: Container width:', $('#products-container').width());
    console.log('DEBUG: Window width:', $(window).width());
    
    // Category filter - simplified approach
    $('input[name="category"]').change(function() {
        var categoryId = $(this).val();
        var currentUrl = window.location.href.split('?')[0];
        var params = new URLSearchParams(window.location.search);
        
        console.log('Category changed to:', categoryId);
        
        if (categoryId && categoryId !== '0') {
            params.set('category', categoryId);
        } else {
            params.delete('category');
        }
        
        var newUrl = currentUrl + '?' + params.toString();
        console.log('Redirecting to:', newUrl);
        
        window.location.href = newUrl;
    });
    
    // Price range filter
    $('#price-range').on('input', function() {
        const maxPrice = $(this).val();
        $('#price-display').text('$' + maxPrice);
    });
    
    $('#price-range').on('change', function() {
        const maxPrice = $(this).val();
        const url = new URL(window.location);
        
        if (maxPrice && maxPrice !== '<?php echo $max_price_range; ?>') {
            url.searchParams.set('max_price', maxPrice);
        } else {
            url.searchParams.delete('max_price');
        }
        
        window.location.href = url.toString();
    });
    
    // Sort products
    $('#sort-products').on('change', function() {
        const sortBy = $(this).val();
        const url = new URL(window.location);
        
        if (sortBy && sortBy !== 'newest') {
            url.searchParams.set('sort', sortBy);
        } else {
            url.searchParams.delete('sort');
        }
        
        window.location.href = url.toString();
    });
    
    // View toggle
    $('.btn-group button').on('click', function() {
        $('.btn-group button').removeClass('active');
        $(this).addClass('active');
        
        const view = $(this).data('view');
        const container = $('#products-container');
        
        if (view === 'list') {
            container.removeClass('product-grid').addClass('product-list');
        } else {
            container.removeClass('product-list').addClass('product-grid');
        }
    });
});
</script>
