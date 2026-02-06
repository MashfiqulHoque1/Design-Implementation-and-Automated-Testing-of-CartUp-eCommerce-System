<?php
require_once 'includes/db_connect.php';

echo "Database connection: " . ($conn->connect_error ? 'Failed' : 'Success') . PHP_EOL;

// Check total products
$result = $conn->query('SELECT COUNT(*) as count FROM products');
$count = $result->fetch_assoc()['count'];
echo "Total products in database: " . $count . PHP_EOL;

// Check products with stock
$result = $conn->query('SELECT COUNT(*) as count FROM products WHERE stock > 0');
$count = $result->fetch_assoc()['count'];
echo "Products with stock > 0: " . $count . PHP_EOL;

// Show all products
$result = $conn->query('SELECT id, name, category_id, price, stock FROM products');
echo "All products:" . PHP_EOL;
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . ", Name: " . $row['name'] . ", Category: " . $row['category_id'] . ", Stock: " . $row['stock'] . PHP_EOL;
}

// Test the shop query
echo PHP_EOL . "Testing shop query:" . PHP_EOL;
$per_page = 12;
$offset = 0;
$where_conditions = ["p.stock > 0"];
$where_clause = "WHERE " . implode(" AND ", $where_conditions);
$order_by = "ORDER BY p.created_at DESC";

$products_query = "SELECT p.*, c.name as category_name, COUNT(oi.product_id) as order_count 
                   FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.id 
                   LEFT JOIN order_items oi ON p.id = oi.product_id 
                   LEFT JOIN orders o ON oi.order_id = o.id 
                   $where_clause 
                   GROUP BY p.id 
                   $order_by 
                   LIMIT $per_page OFFSET $offset";

echo "Query: " . $products_query . PHP_EOL;
$products = $conn->query($products_query);
echo "Query result count: " . $products->num_rows . PHP_EOL;

while ($product = $products->fetch_assoc()) {
    echo "Product: " . $product['name'] . " (ID: " . $product['id'] . ")" . PHP_EOL;
}
?>
