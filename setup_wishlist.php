<?php
require_once 'includes/db_connect.php';

// Create wishlist table if it doesn't exist
$create_table = "CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
)";

if ($conn->query($create_table)) {
    echo "Wishlist table created successfully or already exists.<br>";
} else {
    echo "Error creating wishlist table: " . $conn->error . "<br>";
}

// Check if table has data
$check_data = "SELECT COUNT(*) as count FROM wishlist";
$result = $conn->query($check_data);
$row = $result->fetch_assoc();
echo "Wishlist items: " . $row['count'] . "<br>";

echo "Wishlist setup complete!";
?>
