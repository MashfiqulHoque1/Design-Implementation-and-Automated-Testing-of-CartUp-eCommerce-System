<?php
require_once 'includes/db_connect.php';

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    redirect('shop.php');
}

// Get product details
$product_query = "SELECT p.*, c.name as category_name FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = ?";
$stmt = $conn->prepare($product_query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    redirect('shop.php');
}

// Get related products
$related_query = "SELECT * FROM products 
                  WHERE category_id = ? AND id != ? AND stock > 0 
                  ORDER BY RAND() LIMIT 4";
$stmt = $conn->prepare($related_query);
$stmt->bind_param("ii", $product['category_id'], $product_id);
$stmt->execute();
$related_products = $stmt->get_result();

// Get product reviews
$reviews_query = "SELECT r.*, u.name as user_name FROM reviews r 
                  LEFT JOIN users u ON r.user_id = u.id 
                  WHERE r.product_id = ? 
                  ORDER BY r.created_at DESC";
$stmt = $conn->prepare($reviews_query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$reviews = $stmt->get_result();

// Calculate average rating
$avg_rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                     FROM reviews WHERE product_id = ?";
$stmt = $conn->prepare($avg_rating_query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$rating_data = $stmt->get_result()->fetch_assoc();
$avg_rating = $rating_data['avg_rating'] ?? 0;
$total_reviews = $rating_data['total_reviews'] ?? 0;

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!is_logged_in()) {
        showToast('Please login to submit a review', 'error');
    } else {
        $rating = (int)$_POST['rating'];
        $review_text = clean_input($_POST['review_text']);
        
        if ($rating >= 1 && $rating <= 5 && !empty($review_text)) {
            // Check if user already reviewed
            $check_review = "SELECT id FROM reviews WHERE product_id = ? AND user_id = ?";
            $stmt = $conn->prepare($check_review);
            $stmt->bind_param("ii", $product_id, $_SESSION['user_id']);
            $stmt->execute();
            
            if ($stmt->get_result()->num_rows > 0) {
                showToast('You have already reviewed this product', 'error');
            } else {
                $insert_review = "INSERT INTO reviews (product_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($insert_review);
                $stmt->bind_param("iiis", $product_id, $_SESSION['user_id'], $rating, $review_text);
                
                if ($stmt->execute()) {
                    showToast('Review submitted successfully!');
                    // Refresh the page to show the new review
                    redirect("product_detail.php?id=$product_id#reviews");
                } else {
                    showToast('Error submitting review', 'error');
                }
            }
        } else {
            showToast('Please provide both rating and review text', 'error');
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="bg-light py-2">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="shop.php">Shop</a></li>
            <li class="breadcrumb-item"><a href="shop.php?category=<?php echo $product['category_id']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </div>
</nav>

<!-- Product Detail Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6 mb-4">
                <div class="product-detail-carousel">
                    <div id="productCarousel" class="carousel slide" data-mdb-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                     class="d-block w-100" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                     id="main-product-image"
                                     onerror="this.src='assets/images/placeholder.jpg'">
                            </div>
                        </div>
                        
                        <button class="carousel-control-prev" type="button" data-mdb-target="#productCarousel" data-mdb-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-mdb-target="#productCarousel" data-mdb-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
                
                <!-- Thumbnail Gallery -->
                <div class="product-gallery d-flex gap-2 mt-3">
                    <img src="assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                         class="img-thumbnail active" 
                         alt="Thumbnail 1"
                         style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                         onclick="changeMainImage(this.src)">
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info">
                    <div class="mb-3">
                        <span class="badge bg-info"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        <?php if ($product['stock'] < 10 && $product['stock'] > 0): ?>
                            <span class="badge bg-warning">Low Stock</span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="product-detail-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <!-- Rating -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= round($avg_rating) ? 'text-warning' : 'text-muted'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="text-muted">
                            <?php echo number_format($avg_rating, 1); ?> (<?php echo $total_reviews; ?> reviews)
                        </span>
                    </div>
                    
                    <div class="product-detail-price mb-4">
                        <?php echo format_price($product['price']); ?>
                    </div>
                    
                    <div class="product-detail-description mb-4">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </div>
                    
                    <!-- Stock Information -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-box me-2 text-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>"></i>
                            <span class="<?php echo $product['stock'] > 0 ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $product['stock'] > 0 ? $product['stock'] . ' items in stock' : 'Out of Stock'; ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Add to Cart Form -->
                    <?php if ($product['stock'] > 0): ?>
                        <form id="add-to-cart-form" class="mb-4">
                            <div class="quantity-selector mb-3">
                                <label class="form-label me-3">Quantity:</label>
                                <div class="input-group" style="width: 150px;">
                                    <button type="button" class="btn btn-outline-secondary quantity-minus">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" class="form-control text-center" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                    <button type="button" class="btn btn-outline-secondary quantity-plus">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex">
                                <button type="submit" class="btn btn-primary btn-lg flex-fill">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-lg wishlist-btn" 
                                        data-product-id="<?php echo $product['id']; ?>">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            <i class="fas fa-times me-2"></i>Out of Stock
                        </button>
                    <?php endif; ?>
                    
                    <!-- Product Features -->
                    <div class="mt-4">
                        <h5>Product Features:</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                High quality materials
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Fast shipping
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                30 days return policy
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Secure payment
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Tabs Section -->
<section class="py-5 bg-light">
    <div class="container">
        <ul class="nav nav-tabs mb-4" id="productTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="description-tab" data-mdb-toggle="tab" data-mdb-target="#description" type="button" role="tab">
                    Description
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reviews-tab" data-mdb-toggle="tab" data-mdb-target="#reviews" type="button" role="tab">
                    Reviews (<?php echo $total_reviews; ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="shipping-tab" data-mdb-toggle="tab" data-mdb-target="#shipping" type="button" role="tab">
                    Shipping & Returns
                </button>
            </li>
        </ul>
        
        <div class="tab-content" id="productTabsContent">
            <!-- Description Tab -->
            <div class="tab-pane fade show active" id="description" role="tabpanel">
                <div class="row">
                    <div class="col-lg-8">
                        <h4>Product Description</h4>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                        
                        <h5 class="mt-4">Additional Information</h5>
                        <table class="table table-striped">
                            <tr>
                                <th>Category:</th>
                                <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Availability:</th>
                                <td><?php echo $product['stock'] > 0 ? 'In Stock (' . $product['stock'] . ')' : 'Out of Stock'; ?></td>
                            </tr>
                            <tr>
                                <th>Product ID:</th>
                                <td>#<?php echo str_pad($product['id'], 6, '0', STR_PAD_LEFT); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Reviews Tab -->
            <div class="tab-pane fade" id="reviews" role="tabpanel">
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Review Summary -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5>Customer Reviews</h5>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="me-3">
                                        <h2 class="mb-0"><?php echo number_format($avg_rating, 1); ?></h2>
                                        <div>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= round($avg_rating) ? 'text-warning' : 'text-muted'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="mb-0">Based on <?php echo $total_reviews; ?> reviews</p>
                                    </div>
                                </div>
                                
                                <!-- Add Review Form -->
                                <?php if (is_logged_in()): ?>
                                    <hr>
                                    <h6>Write a Review</h6>
                                    <form method="POST" action="">
                                        <div class="mb-3">
                                            <label class="form-label">Rating:</label>
                                            <div class="rating-input">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" required>
                                                    <label for="star<?php echo $i; ?>" class="text-warning" style="cursor: pointer;">
                                                        <i class="fas fa-star"></i>
                                                    </label>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Your Review:</label>
                                            <textarea class="form-control" name="review_text" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" name="submit_review" class="btn btn-primary">Submit Review</button>
                                    </form>
                                <?php else: ?>
                                    <p><a href="user/login.php">Login</a> to write a review</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Reviews List -->
                        <?php if ($reviews->num_rows > 0): ?>
                            <?php while ($review = $reviews->fetch_assoc()): ?>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($review['user_name']); ?></h6>
                                                <div class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star <?php echo $i <= $review['rating'] ? '' : 'text-muted'; ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                            </small>
                                        </div>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted">No reviews yet. Be the first to review this product!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Shipping Tab -->
            <div class="tab-pane fade" id="shipping" role="tabpanel">
                <div class="row">
                    <div class="col-lg-8">
                        <h4>Shipping Information</h4>
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6><i class="fas fa-truck me-2"></i>Standard Shipping</h6>
                                <p>5-7 business days - FREE on orders over $50</p>
                                <p>Otherwise $5.99 flat rate</p>
                            </div>
                        </div>
                        
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6><i class="fas fa-bolt me-2"></i>Express Shipping</h6>
                                <p>2-3 business days - $12.99</p>
                            </div>
                        </div>
                        
                        <h4>Return Policy</h4>
                        <div class="card">
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        30 days return policy
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        Items must be unused and in original packaging
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        Free return shipping on defective items
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-check text-success me-2"></i>
                                        Refund processed within 5-7 business days
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center">Related Products</h2>
        
        <div class="product-grid">
            <?php if ($related_products->num_rows > 0): ?>
                <?php while ($related_product = $related_products->fetch_assoc()): ?>
                    <div class="product-card animate-slide-up">
                        <img src="assets/images/products/<?php echo $related_product['image'] ?: 'placeholder.jpg'; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($related_product['name']); ?>"
                             onerror="this.src='assets/images/placeholder.jpg'">
                        <div class="card-body">
                            <h5 class="product-title"><?php echo htmlspecialchars($related_product['name']); ?></h5>
                            <p class="product-description"><?php echo htmlspecialchars(substr($related_product['description'], 0, 80)) . '...'; ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="product-price"><?php echo format_price($related_product['price']); ?></span>
                                <span class="badge bg-info"><?php echo htmlspecialchars($related_product['category_name']); ?></span>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="product_detail.php?id=<?php echo $related_product['id']; ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                                <button class="btn btn-primary btn-sm add-to-cart-btn" 
                                        data-product-id="<?php echo $related_product['id']; ?>">
                                    <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No related products found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Add to cart form submission
    $('#add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        const quantity = $(this).find('input[name="quantity"]').val();
        addToCart(<?php echo $product_id; ?>, quantity);
    });
    
    // Rating input styling
    $('.rating-input input').hide();
    $('.rating-input label').on('click', function() {
        $('.rating-input label').removeClass('text-warning').addClass('text-muted');
        $(this).prevAll('label').addBack().removeClass('text-muted').addClass('text-warning');
    });
});

function changeMainImage(src) {
    $('#main-product-image').attr('src', src);
    $('.product-gallery img').removeClass('active');
    $(event.target).addClass('active');
}
</script>
