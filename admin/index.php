<?php
require_once '../includes/db_connect.php';

// Redirect if not admin
if (!is_admin()) {
    session_destroy();
    header('Location: ../admin_login.php');
    exit();
}

// Get dashboard statistics
$total_users_query = "SELECT COUNT(*) as count FROM users WHERE role = 'user'";
$stmt = $conn->prepare($total_users_query);
$stmt->execute();
$total_users = $stmt->get_result()->fetch_assoc()['count'];

$total_products_query = "SELECT COUNT(*) as count FROM products";
$stmt = $conn->prepare($total_products_query);
$stmt->execute();
$total_products = $stmt->get_result()->fetch_assoc()['count'];

$total_orders_query = "SELECT COUNT(*) as count FROM orders";
$stmt = $conn->prepare($total_orders_query);
$stmt->execute();
$total_orders = $stmt->get_result()->fetch_assoc()['count'];

$total_revenue_query = "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'";
$stmt = $conn->prepare($total_revenue_query);
$stmt->execute();
$total_revenue = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

// Recent orders
$recent_orders_query = "SELECT o.*, u.name as customer_name 
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        ORDER BY o.created_at DESC 
                        LIMIT 5";
$recent_orders = $conn->query($recent_orders_query);

// Top products
$top_products_query = "SELECT p.*, COUNT(oi.product_id) as sales_count 
                       FROM products p 
                       LEFT JOIN order_items oi ON p.id = oi.product_id 
                       LEFT JOIN orders o ON oi.order_id = o.id 
                       WHERE o.status != 'cancelled'
                       GROUP BY p.id 
                       ORDER BY sales_count DESC 
                       LIMIT 5";
$top_products = $conn->query($top_products_query);

// Sales data for chart (last 7 days)
$sales_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $sales_query = "SELECT COUNT(*) as orders, COALESCE(SUM(total_amount), 0) as revenue 
                    FROM orders 
                    WHERE DATE(created_at) = ? AND status != 'cancelled'";
    $stmt = $conn->prepare($sales_query);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $sales = $stmt->get_result()->fetch_assoc();
    
    // Cap revenue at reasonable values to prevent chart issues
    $revenue = floatval($sales['revenue']);
    if ($revenue > 10000) {
        $revenue = 10000; // Cap at $10,000 for chart display
    }
    
    // Cap orders too
    $orders = intval($sales['orders']);
    if ($orders > 100) {
        $orders = 100; // Cap at 100 orders for chart display
    }
    
    $sales_data[] = [
        'date' => date('M j', strtotime($date)),
        'orders' => intval($sales['orders']),
        'revenue' => $revenue
    ];
}
?>

<?php include '../includes/header.php'; ?>

<!-- Admin Dashboard Header -->
<section class="py-4 bg-dark text-white">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">Admin Dashboard</h1>
                <p class="mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-flex justify-content-md-end gap-2">
                    <a href="../index.php" class="btn btn-outline-light">
                        <i class="fas fa-store me-2"></i>View Store
                    </a>
                    <a href="../logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Content -->
<section class="py-4">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2">
                <div class="admin-sidebar">
                    <div class="p-3">
                        <h6 class="text-white mb-3">Navigation</h6>
                        <nav class="nav flex-column">
                            <a href="index.php" class="nav-link active">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                            <a href="products.php" class="nav-link">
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
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon text-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stats-number"><?php echo $total_users; ?></div>
                            <div class="stats-label">Total Users</div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon text-success">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="stats-number"><?php echo $total_products; ?></div>
                            <div class="stats-label">Total Products</div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon text-warning">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="stats-number"><?php echo $total_orders; ?></div>
                            <div class="stats-label">Total Orders</div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="stats-card">
                            <div class="stats-icon text-info">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="stats-number"><?php echo format_price($total_revenue); ?></div>
                            <div class="stats-label">Total Revenue</div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts Section -->
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <div class="admin-content">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Sales Overview</h5>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-secondary" onclick="updateChartPeriod('week')">Week</button>
                                    <button class="btn btn-sm btn-primary" onclick="updateChartPeriod('month')">Month</button>
                                </div>
                            </div>
                            <div class="chart-container" style="height: 300px; position: relative;">
                                <canvas id="salesChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="admin-content">
                            <h5 class="mb-4">Order Status</h5>
                            <div class="chart-container" style="height: 300px; position: relative;">
                                <canvas id="orderStatusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <div class="admin-content">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5>Recent Orders</h5>
                                <a href="orders.php" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($order = $recent_orders->fetch_assoc()): ?>
                                            <tr>
                                                <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                                <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></td>
                                                <td><?php echo format_price($order['total_amount']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $order['status'] === 'delivered' ? 'success' : 
                                                             ($order['status'] === 'shipped' ? 'info' : 
                                                             ($order['status'] === 'cancelled' ? 'danger' : 'warning')); 
                                                    ?>">
                                                        <?php echo ucfirst($order['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Top Products -->
                    <div class="col-lg-4">
                        <div class="admin-content">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5>Top Products</h5>
                                <a href="products.php" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            
                            <?php while ($product = $top_products->fetch_assoc()): ?>
                                <div class="d-flex align-items-center mb-3">
                                    <img src="../assets/images/products/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" 
                                         class="me-3" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                         onerror="this.src='../assets/images/placeholder.jpg'">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0"><?php echo htmlspecialchars($product['name']); ?></h6>
                                        <small class="text-muted"><?php echo $product['sales_count']; ?> sales</small>
                                    </div>
                                    <div class="text-end">
                                        <strong><?php echo format_price($product['price']); ?></strong>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="admin-content">
                            <h5 class="mb-4">Quick Actions</h5>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <a href="add_product.php" class="btn btn-primary w-100">
                                        <i class="fas fa-plus me-2"></i>Add Product
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="add_category.php" class="btn btn-success w-100">
                                        <i class="fas fa-plus me-2"></i>Add Category
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="orders.php?status=pending" class="btn btn-warning w-100">
                                        <i class="fas fa-clock me-2"></i>Pending Orders
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="reports.php" class="btn btn-info w-100">
                                        <i class="fas fa-chart-line me-2"></i>View Reports
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_column($sales_data, 'date')); ?>,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode(array_column($sales_data, 'revenue')); ?>,
                borderColor: '#4F46E5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4F46E5',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#4F46E5',
                    borderWidth: 1,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Revenue: $' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#6B7280',
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    max: 10000,
                    grid: {
                        color: 'rgba(107, 114, 128, 0.1)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6B7280',
                        font: {
                            size: 12
                        },
                        callback: function(value) {
                            return '$' + (value / 1000) + 'k';
                        }
                    }
                }
            }
        }
    });
    
    // Order Status Chart
    const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
    <?php
    $status_query = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
    $status_result = $conn->query($status_query);
    $status_data = [];
    $status_labels = [];
    while ($row = $status_result->fetch_assoc()) {
        $status_labels[] = ucfirst($row['status']);
        // Cap the count to prevent infinite values
        $count = intval($row['count']);
        if ($count > 1000) {
            $count = 1000; // Cap at 1000
        }
        $status_data[] = $count;
    }
    
    // Ensure we have some data even if no orders
    if (empty($status_labels)) {
        $status_labels = ['Pending', 'Processing', 'Shipped', 'Delivered'];
        $status_data = [0, 0, 0, 0];
    }
    ?>
    const statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($status_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($status_data); ?>,
                backgroundColor: [
                    '#4F46E5',
                    '#10B981', 
                    '#F59E0B',
                    '#EF4444'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#4F46E5',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return label + ': ' + value + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
});
</script>
