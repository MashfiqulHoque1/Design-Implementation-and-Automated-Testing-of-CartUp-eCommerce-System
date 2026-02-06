<?php
require_once '../includes/db_connect.php';

echo "<h2>Sales Data Debug</h2>";

// Get the same data as the dashboard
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
    
    $sales_data[] = [
        'date' => date('M j', strtotime($date)),
        'orders' => $sales['orders'],
        'revenue' => $sales['revenue']
    ];
}

echo "<h3>Raw Sales Data:</h3>";
echo "<table border='1'>";
echo "<tr><th>Date</th><th>Orders</th><th>Revenue</th></tr>";
foreach ($sales_data as $data) {
    echo "<tr>";
    echo "<td>" . $data['date'] . "</td>";
    echo "<td>" . $data['orders'] . "</td>";
    echo "<td>$" . number_format($data['revenue'], 2) . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h3>JSON Data for Chart:</h3>";
echo "<pre>";
echo "Labels: " . json_encode(array_column($sales_data, 'date')) . "\n";
echo "Revenue: " . json_encode(array_column($sales_data, 'revenue')) . "\n";
echo "Orders: " . json_encode(array_column($sales_data, 'orders')) . "\n";
echo "</pre>";

// Check for any orders with very high amounts
echo "<h3>Check for High Order Values:</h3>";
$high_orders_query = "SELECT id, total_amount, created_at FROM orders WHERE total_amount > 10000 ORDER BY total_amount DESC LIMIT 10";
$high_orders = $conn->query($high_orders_query);
echo "<table border='1'>";
echo "<tr><th>Order ID</th><th>Total Amount</th><th>Date</th></tr>";
while ($order = $high_orders->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $order['id'] . "</td>";
    echo "<td>$" . number_format($order['total_amount'], 2) . "</td>";
    echo "<td>" . $order['created_at'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
