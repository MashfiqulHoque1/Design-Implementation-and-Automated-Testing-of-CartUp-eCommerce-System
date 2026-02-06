<?php
// Database setup script
$host = 'localhost';
$username = 'root';
$password = '';

// Create connection without database
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS cartup_dummy_ecommerce_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db('cartup_dummy_ecommerce_db');

// Create categories table
$sql = "CREATE TABLE IF NOT EXISTS categories (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'categories' created successfully<br>";
} else {
    echo "Error creating table 'categories': " . $conn->error . "<br>";
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully<br>";
} else {
    echo "Error creating table 'users': " . $conn->error . "<br>";
}

// Create products table
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT(11),
    price DECIMAL(10,2) NOT NULL,
    stock INT(11) DEFAULT 0,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'products' created successfully<br>";
} else {
    echo "Error creating table 'products': " . $conn->error . "<br>";
}

// Create orders table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11),
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'orders' created successfully<br>";
} else {
    echo "Error creating table 'orders': " . $conn->error . "<br>";
}

// Create order_items table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11),
    product_id INT(11),
    quantity INT(11) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'order_items' created successfully<br>";
} else {
    echo "Error creating table 'order_items': " . $conn->error . "<br>";
}

// Insert sample categories
$categories = [
    ['Electronics'],
    ['Clothing'],
    ['Books'],
    ['Home & Garden'],
    ['Sports'],
    ['Toys']
];

foreach ($categories as $category) {
    $sql = "INSERT IGNORE INTO categories (name) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category[0]);
    $stmt->execute();
}

// Insert sample admin user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO users (name, email, password, role) VALUES ('Admin', 'admin@cartup.com', ?, 'admin')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $admin_password);
$stmt->execute();

// Insert sample products
$products = [
    ['Laptop Pro 15"', 'High-performance laptop with 16GB RAM and 512GB SSD', 1, 999.99, 50, 'laptop.jpg'],
    ['Wireless Headphones', 'Premium noise-cancelling wireless headphones', 1, 199.99, 100, 'headphones.jpg'],
    ['Cotton T-Shirt', 'Comfortable 100% cotton t-shirt', 2, 19.99, 200, 'tshirt.jpg'],
    ['JavaScript Guide', 'Complete guide to modern JavaScript', 3, 29.99, 75, 'book.jpg'],
    ['Garden Tools Set', 'Complete garden tools set with 5 pieces', 4, 49.99, 30, 'garden.jpg'],
    ['Yoga Mat', 'Non-slip exercise yoga mat', 5, 24.99, 150, 'yoga.jpg'],
    ['Smart Watch', 'Fitness tracker with heart rate monitor', 1, 149.99, 80, 'watch.jpg'],
    ['Denim Jeans', 'Classic fit denim jeans', 2, 39.99, 120, 'jeans.jpg']
];

foreach ($products as $product) {
    $sql = "INSERT IGNORE INTO products (name, description, category_id, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssidis", $product[0], $product[1], $product[2], $product[3], $product[4], $product[5]);
    $stmt->execute();
}

echo "<br><strong>Database setup completed successfully!</strong><br>";
echo "<a href='index.php'>Go to Home Page</a>";

$conn->close();
?>
