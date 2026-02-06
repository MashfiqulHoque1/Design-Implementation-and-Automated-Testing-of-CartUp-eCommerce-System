<?php
require_once 'includes/db_connect.php';

// Get order ID from URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    redirect('index.php');
}

// Get order details
$order_query = "SELECT o.*, u.name as customer_name, u.email as customer_email 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    redirect('index.php');
}

// Get order items
$items_query = "SELECT oi.*, p.name as product_name, p.image 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?";
$stmt = $conn->prepare($items_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_items = $stmt->get_result();
?>

<?php include 'includes/header.php'; ?>

<!-- Order Confirmation Header -->
<section class="py-5 bg-success text-white text-center">
    <div class="container">
        <div class="mb-4">
            <i class="fas fa-check-circle fa-5x"></i>
        </div>
        <h1 class="display-4 mb-3">Order Confirmed!</h1>
        <p class="lead">Thank you for your purchase. Your order has been successfully placed.</p>
        <div class="mt-4">
            <h3>Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h3>
        </div>
    </div>
</section>

<!-- Order Details -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Order Information -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Order Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Order ID:</strong> #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></p>
                                <p class="mb-2"><strong>Order Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></p>
                                <p class="mb-2"><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                <p class="mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Status:</strong> 
                                    <span class="badge bg-warning">Pending</span>
                                </p>
                                <p class="mb-2"><strong>Payment Method:</strong> Credit Card</p>
                                <p class="mb-2"><strong>Shipping Address:</strong></p>
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Items</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $subtotal = 0;
                                    while ($item = $order_items->fetch_assoc()): 
                                        $item_total = $item['price'] * $item['quantity'];
                                        $subtotal += $item_total;
                                    ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="assets/images/products/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" 
                                                         class="me-3" 
                                                         alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                                         onerror="this.src='assets/images/placeholder.jpg'">
                                                    <div>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo format_price($item['price']); ?></td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td class="fw-bold"><?php echo format_price($item_total); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">Subtotal</th>
                                        <td><?php echo format_price($subtotal); ?></td>
                                    </tr>
                                    <tr>
                                        <th colspan="3">Shipping</th>
                                        <td>
                                            <?php 
                                            $shipping = $order['total_amount'] - $subtotal;
                                            echo $shipping == 0 ? 'FREE' : format_price($shipping); 
                                            ?>
                                        </td>
                                    </tr>
                                    <tr class="table-active">
                                        <th colspan="3">Total</th>
                                        <td class="fw-bold"><?php echo format_price($order['total_amount']); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Actions -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">What's Next?</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <i class="fas fa-envelope text-primary me-3 mt-1"></i>
                            <div>
                                <h6>Order Confirmation</h6>
                                <p class="text-muted small mb-0">
                                    We've sent a confirmation email to <?php echo htmlspecialchars($order['customer_email']); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-3">
                            <i class="fas fa-box text-info me-3 mt-1"></i>
                            <div>
                                <h6>Order Processing</h6>
                                <p class="text-muted small mb-0">
                                    Your order is being processed and will be shipped within 1-2 business days.
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-3">
                            <i class="fas fa-truck text-success me-3 mt-1"></i>
                            <div>
                                <h6>Shipping</h6>
                                <p class="text-muted small mb-0">
                                    You'll receive a tracking number once your order has been shipped.
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex">
                            <i class="fas fa-headset text-warning me-3 mt-1"></i>
                            <div>
                                <h6>Customer Support</h6>
                                <p class="text-muted small mb-0">
                                    Need help? Contact our support team at support@cartup.com
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="user/orders.php" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>View My Orders
                            </a>
                            <a href="shop.php" class="btn btn-primary">
                                <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                            </a>
                            <button onclick="window.print()" class="btn btn-outline-secondary">
                                <i class="fas fa-print me-2"></i>Print Order
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Security Notice -->
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-info-circle me-2"></i>Important Notice</h6>
                    <p class="mb-0 small">
                        This is a demo order confirmation. In a real application, you would receive 
                        actual order processing and shipping notifications.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recommendations -->
<section class="py-5 bg-light">
    <div class="container">
        <h4 class="text-center mb-4">You May Also Like</h4>
        <div class="row">
            <?php
            // Get some random products for recommendations
            $recommend_query = "SELECT * FROM products WHERE stock > 0 ORDER BY RAND() LIMIT 4";
            $recommend_products = $conn->query($recommend_query);
            
            while ($product = $recommend_products->fetch_assoc()):
            ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card product-card h-100">
                        <img src="assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.src='assets/images/placeholder.jpg'">
                        <div class="card-body">
                            <h6 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                            <div class="product-price"><?php echo format_price($product['price']); ?></div>
                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-eye me-1"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
