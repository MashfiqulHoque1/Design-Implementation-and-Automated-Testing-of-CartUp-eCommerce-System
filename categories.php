<?php
require_once 'includes/db_connect.php';

// Simple categories listing page for frontend
$categories_query = "SELECT c.*, COUNT(p.id) as product_count 
                    FROM categories c 
                    LEFT JOIN products p ON c.id = p.category_id 
                    GROUP BY c.id 
                    ORDER BY c.name";
$categories = $conn->query($categories_query);
?>

<?php include 'includes/header.php'; ?>

<!-- Categories Header -->
<section class="py-4 bg-light">
    <div class="container">
        <h1 class="h3 mb-0">Shop by Category</h1>
        <p class="text-muted mb-0">Browse our wide range of product categories</p>
    </div>
</section>

<!-- Categories Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <?php if ($categories->num_rows > 0): ?>
                <?php while ($category = $categories->fetch_assoc()): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="category-card h-100" onclick="window.location.href='shop.php?category=<?php echo $category['id']; ?>'">
                            <div class="category-icon mb-3">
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
                            <p class="text-muted"><?php echo $category['product_count']; ?> products</p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <h4>No categories available</h4>
                    <p class="text-muted">Check back later for new categories.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
