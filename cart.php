<?php
require_once 'includes/db_connect.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantities'] as $product_id => $quantity) {
            if ($quantity > 0) {
                $_SESSION['cart'][$product_id] = (int)$quantity;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        showToast('Cart updated successfully!');
        redirect('cart.php');
    } elseif (isset($_POST['apply_coupon'])) {
        $coupon_code = clean_input($_POST['coupon_code']);
        // Simple coupon logic - you can extend this
        if ($coupon_code === 'SAVE10') {
            $_SESSION['coupon'] = ['code' => $coupon_code, 'discount' => 0.1];
            showToast('Coupon applied: 10% discount!');
        } else {
            showToast('Invalid coupon code', 'error');
        }
        redirect('cart.php');
    } elseif (isset($_POST['remove_coupon'])) {
        unset($_SESSION['coupon']);
        showToast('Coupon removed');
        redirect('cart.php');
    }
}

// Get cart items
$cart_items = [];
$subtotal = 0;
$total_items = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';
    $types = str_repeat('i', count($product_ids));
    
    $products_query = "SELECT p.*, c.name as category_name FROM products p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.id IN ($placeholders)";
    $stmt = $conn->prepare($products_query);
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $products = $stmt->get_result();
    
    while ($product = $products->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $item_total = $product['price'] * $quantity;
        
        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'image' => $product['image'],
            'category_name' => $product['category_name'],
            'stock' => $product['stock'],
            'item_total' => $item_total
        ];
        
        $subtotal += $item_total;
        $total_items += $quantity;
    }
}

// Calculate totals
$shipping = $subtotal > 50 ? 0 : 5.99;
$coupon_discount = 0;
if (isset($_SESSION['coupon'])) {
    $coupon_discount = $subtotal * $_SESSION['coupon']['discount'];
}
$total = $subtotal + $shipping - $coupon_discount;
?>

<?php include 'includes/header.php'; ?>

<!-- Cart Header -->
<section class="py-4 bg-light">
    <div class="container">
        <h1 class="h3 mb-0">Shopping Cart</h1>
        <p class="text-muted mb-0">
            <?php echo $total_items; ?> item<?php echo $total_items !== 1 ? 's' : ''; ?> in your cart
        </p>
    </div>
</section>

<!-- Cart Content -->
<section class="py-5">
    <div class="container">
        <?php if (!empty($cart_items)): ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <form method="POST" action="">
                        <div class="cart-table">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart_items as $item): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" 
                                                             class="cart-item-image me-3" 
                                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                             onerror="this.src='assets/images/placeholder.jpg'">
                                                        <div>
                                                            <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                            <small class="text-muted"><?php echo htmlspecialchars($item['category_name']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo format_price($item['price']); ?></td>
                                                <td>
                                                    <div class="input-group" style="width: 120px;">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm quantity-minus" 
                                                                data-product-id="<?php echo $item['id']; ?>">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <input type="number" name="quantities[<?php echo $item['id']; ?>]" 
                                                               class="form-control form-control-sm text-center cart-quantity" 
                                                               value="<?php echo $item['quantity']; ?>" 
                                                               min="1" max="<?php echo $item['stock']; ?>"
                                                               data-product-id="<?php echo $item['id']; ?>">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm quantity-plus" 
                                                                data-product-id="<?php echo $item['id']; ?>">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                    <?php if ($item['stock'] < 10): ?>
                                                        <small class="text-warning">Only <?php echo $item['stock']; ?> left</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="fw-bold"><?php echo format_price($item['item_total']); ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-outline-danger remove-from-cart" 
                                                            data-product-id="<?php echo $item['id']; ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Cart Actions -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="shop.php" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                            </a>
                            <button type="submit" name="update_cart" class="btn btn-primary">
                                <i class="fas fa-sync me-2"></i>Update Cart
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h5 class="mb-4">Order Summary</h5>
                        
                        <!-- Coupon Code -->
                        <div class="mb-4">
                            <?php if (isset($_SESSION['coupon'])): ?>
                                <div class="alert alert-success d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-tag me-2"></i>
                                        Coupon <?php echo htmlspecialchars($_SESSION['coupon']['code']); ?> applied
                                    </div>
                                    <form method="POST" action="" class="d-inline">
                                        <button type="submit" name="remove_coupon" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <form method="POST" action="" class="d-flex">
                                    <input type="text" name="coupon_code" class="form-control me-2" 
                                           placeholder="Coupon code" value="">
                                    <button type="submit" name="apply_coupon" class="btn btn-outline-primary">Apply</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Summary Details -->
                        <div class="summary-row">
                            <span>Subtotal (<?php echo $total_items; ?> items)</span>
                            <span><?php echo format_price($subtotal); ?></span>
                        </div>
                        
                        <?php if ($coupon_discount > 0): ?>
                            <div class="summary-row text-success">
                                <span>Coupon Discount</span>
                                <span>-<?php echo format_price($coupon_discount); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>
                                <?php if ($shipping == 0): ?>
                                    <span class="text-success">FREE</span>
                                <?php else: ?>
                                    <?php echo format_price($shipping); ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <?php if ($shipping > 0): ?>
                            <small class="text-muted d-block mb-3">
                                Add <?php echo format_price(50 - $subtotal); ?> more for free shipping
                            </small>
                        <?php endif; ?>
                        
                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span><?php echo format_price($total); ?></span>
                        </div>
                        
                        <!-- Checkout Button -->
                        <div class="mt-4">
                            <a href="checkout.php" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-lock me-2"></i>Proceed to Checkout
                            </a>
                            <p class="text-muted text-center mt-2 mb-0">
                                <i class="fas fa-shield-alt me-1"></i>Secure Checkout
                            </p>
                        </div>
                        
                        <!-- Security Badges -->
                        <div class="text-center mt-3">
                            <img src="https://via.placeholder.com/40x25/cccccc/666666?text=SSL" alt="SSL" class="me-2">
                            <img src="https://via.placeholder.com/40x25/cccccc/666666?text=PCI" alt="PCI" class="me-2">
                            <img src="https://via.placeholder.com/40x25/cccccc/666666?text=Safe" alt="Safe">
                        </div>
                    </div>
                    
                    <!-- Trust Badges -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h6 class="card-title">Why Shop With Us?</h6>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    100% Secure Payment
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    30 Days Return
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Fast Shipping
                                </li>
                                <li class="mb-0">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Best Price Guarantee
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Related Products -->
            <div class="mt-5">
                <h4 class="mb-4">You may also like</h4>
                <div class="row">
                    <?php
                    // Get related products based on categories in cart
                    $category_ids = array_unique(array_column($cart_items, 'category_id'));
                    if (!empty($category_ids)) {
                        $placeholders = str_repeat('?,', count($category_ids) - 1) . '?';
                        $types = str_repeat('i', count($category_ids));
                        
                        $related_query = "SELECT * FROM products 
                                        WHERE category_id IN ($placeholders) 
                                        AND id NOT IN (" . str_repeat('?,', count($product_ids) - 1) . '?) 
                                        AND stock > 0 
                                        ORDER BY RAND() LIMIT 4';
                        
                        $params = array_merge($category_ids, $product_ids);
                        $all_types = $types . str_repeat('i', count($product_ids));
                        
                        $stmt = $conn->prepare($related_query);
                        $stmt->bind_param($all_types, ...$params);
                        $stmt->execute();
                        $related_products = $stmt->get_result();
                        
                        while ($related_product = $related_products->fetch_assoc()):
                    ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card product-card h-100">
                            <img src="assets/images/products/<?php echo $related_product['image'] ?: 'placeholder.jpg'; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($related_product['name']); ?>"
                                 onerror="this.src='assets/images/placeholder.jpg'">
                            <div class="card-body">
                                <h6 class="product-title"><?php echo htmlspecialchars($related_product['name']); ?></h6>
                                <div class="product-price"><?php echo format_price($related_product['price']); ?></div>
                                <button class="btn btn-primary btn-sm w-100 add-to-cart-btn" 
                                        data-product-id="<?php echo $related_product['id']; ?>">
                                    <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php 
                        endwhile;
                    }
                    ?>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Empty Cart -->
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h3>Your cart is empty</h3>
                <p class="text-muted mb-4">Looks like you haven't added any products to your cart yet.</p>
                <a href="shop.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Quantity plus/minus buttons
    $('.quantity-minus').on('click', function() {
        const input = $(this).siblings('input');
        const currentVal = parseInt(input.val());
        if (currentVal > 1) {
            input.val(currentVal - 1);
            input.trigger('change');
        }
    });

    $('.quantity-plus').on('click', function() {
        const input = $(this).siblings('input');
        const currentVal = parseInt(input.val());
        const max = parseInt(input.attr('max')) || 999;
        if (currentVal < max) {
            input.val(currentVal + 1);
            input.trigger('change');
        }
    });
});
</script>
