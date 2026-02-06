<?php
require_once 'includes/db_connect.php';

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

// Redirect if not logged in
if (!is_logged_in()) {
    showToast('Please login to proceed with checkout', 'error');
    redirect('user/login.php?redirect=checkout.php');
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

// Get user information
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Validate form data
    $first_name = clean_input($_POST['first_name']);
    $last_name = clean_input($_POST['last_name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);
    $city = clean_input($_POST['city']);
    $state = clean_input($_POST['state']);
    $zip_code = clean_input($_POST['zip_code']);
    $country = clean_input($_POST['country']);
    $payment_method = clean_input($_POST['payment_method']);
    
    $errors = [];
    
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || 
        empty($address) || empty($city) || empty($state) || empty($zip_code) || empty($country)) {
        $errors[] = "Please fill in all required fields";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if (empty($payment_method)) {
        $errors[] = "Please select a payment method";
    }
    
    if (empty($errors)) {
        // Create order
        $shipping_address = "$address, $city, $state $zip_code, $country";
        
        $conn->begin_transaction();
        
        try {
            // Insert order
            $order_query = "INSERT INTO orders (user_id, total_amount, status, shipping_address) VALUES (?, ?, 'pending', ?)";
            $stmt = $conn->prepare($order_query);
            $stmt->bind_param("ids", $_SESSION['user_id'], $total, $shipping_address);
            $stmt->execute();
            $order_id = $conn->insert_id;
            
            // Insert order items
            foreach ($cart_items as $item) {
                $order_item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($order_item_query);
                $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                $stmt->execute();
                
                // Update product stock
                $update_stock_query = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt = $conn->prepare($update_stock_query);
                $stmt->bind_param("ii", $item['quantity'], $item['id']);
                $stmt->execute();
            }
            
            $conn->commit();
            
            // Clear cart
            unset($_SESSION['cart']);
            unset($_SESSION['coupon']);
            
            showToast('Order placed successfully! Order ID: #' . str_pad($order_id, 6, '0', STR_PAD_LEFT));
            redirect("order_confirmation.php?id=$order_id");
            
        } catch (Exception $e) {
            $conn->rollback();
            showToast('Error placing order. Please try again.', 'error');
        }
    } else {
        foreach ($errors as $error) {
            showToast($error, 'error');
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Checkout Header -->
<section class="py-4 bg-light">
    <div class="container">
        <h1 class="h3 mb-0">Checkout</h1>
        <p class="text-muted mb-0">Complete your order details</p>
    </div>
</section>

<!-- Checkout Progress -->
<section class="py-3 bg-white border-bottom">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <small class="text-muted">Step 1</small>
                        <div class="fw-bold">Cart</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px;">
                        2
                    </div>
                    <div>
                        <small class="text-muted">Step 2</small>
                        <div class="fw-bold">Checkout</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="bg-light text-muted rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px;">
                        3
                    </div>
                    <div>
                        <small class="text-muted">Step 3</small>
                        <div class="fw-bold text-muted">Confirmation</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Checkout Content -->
<section class="py-5">
    <div class="container">
        <form method="POST" action="" id="checkout-form">
            <div class="row">
                <!-- Billing Information -->
                <div class="col-lg-8">
                    <div class="checkout-form mb-4">
                        <h4 class="mb-4">Billing Information</h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Street Address *</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State *</label>
                                <input type="text" name="state" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">ZIP Code *</label>
                                <input type="text" name="zip_code" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Country *</label>
                            <select name="country" class="form-select" required>
                                <option value="">Select Country</option>
                                <option value="US">United States</option>
                                <option value="CA">Canada</option>
                                <option value="UK">United Kingdom</option>
                                <option value="AU">Australia</option>
                                <option value="BD">Bangladesh</option>
                                <!-- Add more countries as needed -->
                            </select>
                        </div>
                        
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="same_as_shipping" checked>
                            <label class="form-check-label" for="same_as_shipping">
                                Shipping address same as billing address
                            </label>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="checkout-form">
                        <h4 class="mb-4">Payment Method</h4>
                        
                        <div class="payment-methods">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card" checked>
                                <label class="form-check-label d-flex align-items-center" for="credit_card">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Credit/Debit Card
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label d-flex align-items-center" for="paypal">
                                    <i class="fab fa-paypal me-2"></i>
                                    PayPal
                                </label>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash_on_delivery" value="cash_on_delivery">
                                <label class="form-check-label d-flex align-items-center" for="cash_on_delivery">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    Cash on Delivery
                                </label>
                            </div>
                        </div>
                        
                        <!-- Credit Card Form (shown when credit card is selected) -->
                        <div id="credit-card-form">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Card Number</label>
                                    <input type="text" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="text" class="form-control" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">CVV</label>
                                    <input type="text" class="form-control" placeholder="123" maxlength="3">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h5 class="mb-4">Order Summary</h5>
                        
                        <!-- Order Items -->
                        <div class="mb-4">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center">
                                        <img src="assets/images/products/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" 
                                             class="me-3" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                             onerror="this.src='assets/images/placeholder.jpg'">
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                        </div>
                                    </div>
                                    <span><?php echo format_price($item['item_total']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Summary Details -->
                        <div class="summary-row">
                            <span>Subtotal</span>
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
                        
                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span><?php echo format_price($total); ?></span>
                        </div>
                        
                        <!-- Place Order Button -->
                        <div class="mt-4">
                            <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-lock me-2"></i>Place Order
                            </button>
                            <p class="text-muted text-center mt-2 mb-0">
                                <i class="fas fa-shield-alt me-1"></i>Your payment information is secure and encrypted
                            </p>
                        </div>
                        
                        <!-- Security Information -->
                        <div class="alert alert-info mt-3">
                            <h6><i class="fas fa-info-circle me-2"></i>Security Notice</h6>
                            <p class="mb-0 small">
                                This is a demo checkout process. No actual payment will be processed. 
                                In a production environment, you would integrate with a real payment gateway.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Show/hide credit card form based on payment method
    $('input[name="payment_method"]').on('change', function() {
        if ($(this).val() === 'credit_card') {
            $('#credit-card-form').slideDown();
        } else {
            $('#credit-card-form').slideUp();
        }
    });
    
    // Format card number input
    $('input[placeholder*="1234"]').on('input', function() {
        let value = $(this).val().replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        $(this).val(formattedValue);
    });
    
    // Format expiry date input
    $('input[placeholder="MM/YY"]').on('input', function() {
        let value = $(this).val().replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4);
        }
        $(this).val(value);
    });
    
    // Only allow numbers in CVV
    $('input[placeholder="123"]').on('input', function() {
        $(this).val($(this).val().replace(/\D/g, ''));
    });
    
    // Form validation
    $('#checkout-form').on('submit', function(e) {
        const paymentMethod = $('input[name="payment_method"]:checked').val();
        
        if (paymentMethod === 'credit_card') {
            const cardNumber = $('input[placeholder*="1234"]').val();
            const expiryDate = $('input[placeholder="MM/YY"]').val();
            const cvv = $('input[placeholder="123"]').val();
            
            if (cardNumber.replace(/\s/g, '').length < 13) {
                e.preventDefault();
                showToast('Please enter a valid card number', 'error');
                return;
            }
            
            if (!expiryDate.match(/^\d{2}\/\d{2}$/)) {
                e.preventDefault();
                showToast('Please enter a valid expiry date (MM/YY)', 'error');
                return;
            }
            
            if (cvv.length < 3) {
                e.preventDefault();
                showToast('Please enter a valid CVV', 'error');
                return;
            }
        }
    });
});
</script>
