<?php
require_once '../includes/db_connect.php';

// Redirect if not logged in
if (!is_logged_in()) {
    showToast('Please login to view your orders', 'error');
    redirect('login.php?redirect=orders.php');
}

// Get user's orders
$orders_query = "SELECT o.*, COUNT(oi.id) as item_count 
                FROM orders o 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                WHERE o.user_id = ? 
                GROUP BY o.id 
                ORDER BY o.created_at DESC";
$stmt = $conn->prepare($orders_query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$orders = $stmt->get_result();

// Handle order cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $order_id = (int)$_POST['order_id'];
    
    // Check if order belongs to user and is in pending status
    $check_query = "SELECT status FROM orders WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    
    if ($order && $order['status'] === 'pending') {
        // Update order status
        $update_query = "UPDATE orders SET status = 'cancelled' WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("i", $order_id);
        
        if ($stmt->execute()) {
            // Restore product stock
            $items_query = "SELECT product_id, quantity FROM order_items WHERE order_id = ?";
            $stmt = $conn->prepare($items_query);
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $items = $stmt->get_result();
            
            while ($item = $items->fetch_assoc()) {
                $restore_stock_query = "UPDATE products SET stock = stock + ? WHERE id = ?";
                $stmt = $conn->prepare($restore_stock_query);
                $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $stmt->execute();
            }
            
            showToast('Order cancelled successfully');
            redirect('orders.php');
        } else {
            showToast('Error cancelling order', 'error');
        }
    } else {
        showToast('Order cannot be cancelled', 'error');
    }
}
?>

<?php include '../includes/header.php'; ?>

<!-- Orders Header -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">My Orders</h1>
                <p class="text-muted mb-0">View and manage your order history</p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-flex justify-content-md-end gap-2">
                    <a href="profile.php" class="btn btn-outline-primary">
                        <i class="fas fa-user me-2"></i>My Profile
                    </a>
                    <a href="../shop.php" class="btn btn-primary">
                        <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Orders Content -->
<section class="py-5">
    <div class="container">
        <?php if ($orders->num_rows > 0): ?>
            <!-- Filter Tabs -->
            <div class="mb-4">
                <ul class="nav nav-tabs" id="orderTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-orders-tab" data-mdb-toggle="tab" data-mdb-target="#all-orders" type="button" role="tab">
                            All Orders (<?php echo $orders->num_rows; ?>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pending-orders-tab" data-mdb-toggle="tab" data-mdb-target="#pending-orders" type="button" role="tab">
                            Pending
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="shipped-orders-tab" data-mdb-toggle="tab" data-mdb-target="#shipped-orders" type="button" role="tab">
                            Shipped
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="delivered-orders-tab" data-mdb-toggle="tab" data-mdb-target="#delivered-orders" type="button" role="tab">
                            Delivered
                        </button>
                    </li>
                </ul>
            </div>
            
            <!-- Tab Content -->
            <div class="tab-content" id="orderTabsContent">
                <!-- All Orders -->
                <div class="tab-pane fade show active" id="all-orders" role="tabpanel">
                    <?php displayOrders($orders, 'all'); ?>
                </div>
                
                <!-- Pending Orders -->
                <div class="tab-pane fade" id="pending-orders" role="tabpanel">
                    <?php
                    $pending_orders = [];
                    $orders->data_seek(0);
                    while ($order = $orders->fetch_assoc()) {
                        if ($order['status'] === 'pending') {
                            $pending_orders[] = $order;
                        }
                    }
                    displayOrders($pending_orders, 'pending');
                    ?>
                </div>
                
                <!-- Shipped Orders -->
                <div class="tab-pane fade" id="shipped-orders" role="tabpanel">
                    <?php
                    $shipped_orders = [];
                    $orders->data_seek(0);
                    while ($order = $orders->fetch_assoc()) {
                        if ($order['status'] === 'shipped') {
                            $shipped_orders[] = $order;
                        }
                    }
                    displayOrders($shipped_orders, 'shipped');
                    ?>
                </div>
                
                <!-- Delivered Orders -->
                <div class="tab-pane fade" id="delivered-orders" role="tabpanel">
                    <?php
                    $delivered_orders = [];
                    $orders->data_seek(0);
                    while ($order = $orders->fetch_assoc()) {
                        if ($order['status'] === 'delivered') {
                            $delivered_orders[] = $order;
                        }
                    }
                    displayOrders($delivered_orders, 'delivered');
                    ?>
                </div>
            </div>
            
        <?php else: ?>
            <!-- No Orders -->
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag fa-4x text-muted mb-4"></i>
                <h3>No Orders Yet</h3>
                <p class="text-muted mb-4">You haven't placed any orders yet. Start shopping to see your order history here.</p>
                <a href="../shop.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
function displayOrders($orders, $filter) {
    global $conn;
    
    if (empty($orders)) {
        echo '<div class="text-center py-4">';
        echo '<p class="text-muted">No ' . $filter . ' orders found.</p>';
        echo '</div>';
        return;
    }
    
    foreach ($orders as $order):
        // Get order items
        $items_query = "SELECT oi.*, p.name as product_name, p.image 
                        FROM order_items oi 
                        LEFT JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ? 
                        LIMIT 3";
        $stmt = $conn->prepare($items_query);
        $stmt->bind_param("i", $order['id']);
        $stmt->execute();
        $order_items = $stmt->get_result();
        
        $status_class = '';
        switch ($order['status']) {
            case 'pending':
                $status_class = 'status-pending';
                break;
            case 'shipped':
                $status_class = 'status-shipped';
                break;
            case 'delivered':
                $status_class = 'status-delivered';
                break;
            case 'cancelled':
                $status_class = 'status-cancelled';
                break;
        }
    ?>
        <div class="order-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h6 class="mb-1">Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h6>
                    <p class="text-muted mb-0">
                        Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?> • 
                        <?php echo $order['item_count']; ?> items
                    </p>
                </div>
                <div class="text-end">
                    <span class="order-status <?php echo $status_class; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                    <div class="fw-bold mt-2"><?php echo format_price($order['total_amount']); ?></div>
                </div>
            </div>
            
            <!-- Order Items Preview -->
            <div class="mb-3">
                <div class="row">
                    <?php while ($item = $order_items->fetch_assoc()): ?>
                        <div class="col-md-4 col-sm-6 mb-2">
                            <div class="d-flex align-items-center">
                                <img src="../assets/images/products/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" 
                                     class="me-2" 
                                     alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                     style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;"
                                     onerror="this.src='../assets/images/placeholder.jpg'">
                                <div>
                                    <small class="d-block"><?php echo htmlspecialchars($item['product_name']); ?></small>
                                    <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <!-- Order Actions -->
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        Shipping to: <?php echo htmlspecialchars(substr($order['shipping_address'], 0, 50)) . '...'; ?>
                    </small>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                        <i class="fas fa-eye me-1"></i>View Details
                    </button>
                    <?php if ($order['status'] === 'pending'): ?>
                        <form method="POST" action="" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <button type="submit" name="cancel_order" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-times me-1"></i>Cancel
                            </button>
                        </form>
                    <?php endif; ?>
                    <?php if ($order['status'] === 'delivered'): ?>
                        <button class="btn btn-sm btn-outline-success" onclick="reorderItems(<?php echo $order['id']; ?>)">
                            <i class="fas fa-redo me-1"></i>Reorder
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach;
}
?>

<?php include '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // View order details (modal)
    window.viewOrderDetails = function(orderId) {
        // In a real application, this would open a modal with full order details
        showToast('Order details modal would open here for order #' + orderId);
    };
    
    // Reorder items
    window.reorderItems = function(orderId) {
        // In a real application, this would add items back to cart
        showToast('Items from order #' + orderId + ' added to cart');
    };
});
</script>
