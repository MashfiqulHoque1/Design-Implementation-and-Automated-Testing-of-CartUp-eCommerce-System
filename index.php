<?php
require_once 'includes/db_connect.php';

// Get featured products
$featured_products_query = "SELECT p.*, c.name as category_name FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE p.stock > 0 
                           ORDER BY p.created_at DESC 
                           LIMIT 8";
$featured_products = $conn->query($featured_products_query);

// Get categories
$categories_query = "SELECT * FROM categories ORDER BY name LIMIT 6";
$categories = $conn->query($categories_query);

// Get trending products (most ordered)
$trending_query = "SELECT p.*, c.name as category_name, COUNT(oi.product_id) as order_count 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  LEFT JOIN order_items oi ON p.id = oi.product_id 
                  LEFT JOIN orders o ON oi.order_id = o.id 
                  WHERE p.stock > 0 AND o.status != 'cancelled'
                  GROUP BY p.id 
                  ORDER BY order_count DESC 
                  LIMIT 8";
$trending_products = $conn->query($trending_query);
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section with Carousel -->
<section class="hero-carousel">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-mdb-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-mdb-target="#heroCarousel" data-mdb-slide-to="0" class="active"></button>
            <button type="button" data-mdb-target="#heroCarousel" data-mdb-slide-to="1"></button>
            <button type="button" data-mdb-target="#heroCarousel" data-mdb-slide-to="2"></button>
        </div>
        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-content">
                    <h1 class="animate-slide-up">Welcome to Cartup</h1>
                    <p class="animate-slide-up">Discover amazing products at unbeatable prices</p>
                    <div class="animate-slide-up">
                        <a href="shop.php" class="btn btn-primary btn-lg me-3">Shop Now</a>
                        <a href="#categories" class="btn btn-outline-light btn-lg">Browse Categories</a>
                    </div>
                </div>
            </div>
            
            <div class="carousel-item">
                <div class="hero-content">
                    <h1 class="animate-slide-up">Special Offers</h1>
                    <p class="animate-slide-up">Get up to 50% off on selected items</p>
                    <div class="animate-slide-up">
                        <a href="shop.php?sale=true" class="btn btn-warning btn-lg me-3">View Deals</a>
                        <a href="#featured" class="btn btn-outline-light btn-lg">Featured Products</a>
                    </div>
                </div>
            </div>
            
            <div class="carousel-item">
                <div class="hero-content">
                    <h1 class="animate-slide-up">Fast Delivery</h1>
                    <p class="animate-slide-up">Free shipping on orders over $50</p>
                    <div class="animate-slide-up">
                        <a href="shop.php" class="btn btn-success btn-lg me-3">Start Shopping</a>
                        <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-mdb-target="#heroCarousel" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#heroCarousel" data-mdb-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-5">
    <div class="container">
        <h2 class="section-title text-center">Shop by Category</h2>
        
        <div class="row">
            <?php if ($categories->num_rows > 0): ?>
                <?php while ($category = $categories->fetch_assoc()): ?>
                    <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                        <div class="category-card" onclick="window.location.href='shop.php?category=<?php echo $category['id']; ?>'">
                            <div class="category-icon">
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
                                        $icon_class = 'fa-box';
                                }
                                ?>
                                <i class="fas <?php echo $icon_class; ?>"></i>
                            </div>
                            <h5 class="category-name"><?php echo htmlspecialchars($category['name']); ?></h5>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section id="featured" class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center">Featured Products</h2>
        
        <div class="product-grid">
            <?php if ($featured_products->num_rows > 0): ?>
                <?php while ($product = $featured_products->fetch_assoc()): ?>
                    <div class="product-card animate-slide-up">
                        <div class="position-relative">
                            <img src="assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='assets/images/placeholder.jpg'">
                            <?php if ($product['stock'] < 10): ?>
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
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No featured products available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="shop.php" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Trending Products Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center">Trending Products</h2>
        
        <div class="product-grid">
            <?php if ($trending_products->num_rows > 0): ?>
                <?php while ($product = $trending_products->fetch_assoc()): ?>
                    <div class="product-card animate-slide-up">
                        <div class="position-relative">
                            <img src="assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='assets/images/placeholder.jpg'">
                            <span class="position-absolute top-0 start-0 m-2 badge bg-danger">
                                <i class="fas fa-fire me-1"></i>Trending
                            </span>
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
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No trending products available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shipping-fast fa-3x text-primary"></i>
                    </div>
                    <h5>Free Shipping</h5>
                    <p class="text-muted">Free shipping on orders over $50</p>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt fa-3x text-success"></i>
                    </div>
                    <h5>Secure Payment</h5>
                    <p class="text-muted">100% secure payment process</p>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-undo fa-3x text-warning"></i>
                    </div>
                    <h5>Easy Returns</h5>
                    <p class="text-muted">30 days return policy</p>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-headset fa-3x text-info"></i>
                    </div>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">Dedicated customer support</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="font-montserrat">Subscribe to Our Newsletter</h3>
                <p>Get the latest updates on new products and exclusive offers</p>
            </div>
            <div class="col-md-6">
                <form id="newsletter-form" class="d-flex">
                    <input type="email" class="form-control me-2" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-warning">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Back to Top Button -->
<button id="back-to-top" class="btn btn-primary position-fixed bottom-0 end-0 m-3" style="display: none;">
    <i class="fas fa-arrow-up"></i>
</button>

<?php include 'includes/footer.php'; ?>
