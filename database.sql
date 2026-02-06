-- Cartup eCommerce Database
-- Generated for PostgreSQL

-- Create database
CREATE DATABASE cartup_dummmy_ecommerce_db;

-- Use database
\c cartup_dummmy_ecommerce_db

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
  id SERIAL PRIMARY KEY,
  name varchar(100) NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp()
);
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products table
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `stock` (`stock`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `shipping_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Order items table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reviews table (for product reviews)
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `review_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_uc_review` UNIQUE (`product_id`,`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample categories
INSERT IGNORE INTO `categories` (`id`, `name`) VALUES
(1, 'Electronics'),
(2, 'Clothing'),
(3, 'Books'),
(4, 'Home & Garden'),
(5, 'Sports'),
(6, 'Toys');

-- Insert sample admin user
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Admin', 'admin@cartup.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample regular user
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(2, 'Test User', 'user@cartup.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Insert sample products
INSERT IGNORE INTO `products` (`id`, `name`, `description`, `category_id`, `price`, `stock`, `image`) VALUES
(1, 'Laptop Pro 15"', 'High-performance laptop with 16GB RAM and 512GB SSD. Perfect for work and gaming with stunning display and long battery life.', 1, 999.99, 50, 'laptop.jpg'),
(2, 'Wireless Headphones', 'Premium noise-cancelling wireless headphones with superior sound quality and 30-hour battery life.', 1, 199.99, 100, 'headphones.jpg'),
(3, 'Cotton T-Shirt', 'Comfortable 100% cotton t-shirt available in multiple colors. Perfect for casual wear.', 2, 19.99, 200, 'tshirt.jpg'),
(4, 'JavaScript Guide', 'Complete guide to modern JavaScript development. Covers ES6+, async programming, and best practices.', 3, 29.99, 75, 'book.jpg'),
(5, 'Garden Tools Set', 'Complete garden tools set with 5 essential pieces. Includes shovel, rake, pruners, and more.', 4, 49.99, 30, 'garden.jpg'),
(6, 'Yoga Mat', 'Non-slip exercise yoga mat with extra cushioning. Perfect for yoga, pilates, and floor exercises.', 5, 24.99, 150, 'yoga.jpg'),
(7, 'Smart Watch', 'Fitness tracker with heart rate monitor, GPS, and smartphone integration. Water-resistant design.', 1, 149.99, 80, 'watch.jpg'),
(8, 'Denim Jeans', 'Classic fit denim jeans made from premium quality denim. Comfortable and durable.', 2, 39.99, 120, 'jeans.jpg'),
(9, 'Programming Book Bundle', 'Collection of 5 essential programming books covering Python, JavaScript, and web development.', 3, 89.99, 25, 'book_bundle.jpg'),
(10, 'Running Shoes', 'Professional running shoes with advanced cushioning and breathable mesh upper.', 5, 79.99, 60, 'shoes.jpg'),
(11, 'Coffee Maker', 'Automatic drip coffee maker with programmable timer and thermal carafe.', 4, 89.99, 40, 'coffee.jpg'),
(12, 'Bluetooth Speaker', 'Portable waterproof Bluetooth speaker with 360-degree sound and 12-hour battery.', 1, 59.99, 90, 'speaker.jpg');

-- Insert sample reviews
INSERT IGNORE INTO `reviews` (`product_id`, `user_id`, `rating`, `review_text`) VALUES
(1, 2, 5, 'Amazing laptop! Fast performance and beautiful display. Worth every penny.'),
(1, 2, 4, 'Great laptop for work. Battery life is excellent. Highly recommended.'),
(2, 2, 5, 'Best headphones I''ve ever owned. Noise cancellation is incredible.'),
(3, 2, 4, 'Very comfortable t-shirt. Good quality cotton and fits well.'),
(4, 2, 5, 'Excellent JavaScript book. Well-written and comprehensive.'),
(7, 2, 4, 'Good smartwatch with lots of features. Battery could be better though.');

-- Insert sample orders
INSERT IGNORE INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `shipping_address`) VALUES
(1, 2, 1099.98, 'delivered', '123 Main St, City, State 12345'),
(2, 2, 299.98, 'shipped', '123 Main St, City, State 12345'),
(3, 2, 59.98, 'pending', '123 Main St, City, State 12345');

-- Insert sample order items
INSERT IGNORE INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 999.99),
(1, 2, 1, 99.99),
(2, 7, 1, 149.99),
(2, 12, 1, 149.99),
(3, 6, 1, 24.99),
(3, 12, 1, 34.99);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS `idx_products_category` ON `products` (`category_id`);
CREATE INDEX IF NOT EXISTS `idx_products_stock` ON `products` (`stock`);
CREATE INDEX IF NOT EXISTS `idx_products_name` ON `products` (`name`);
CREATE INDEX IF NOT EXISTS `idx_orders_user` ON `orders` (`user_id`);
CREATE INDEX IF NOT EXISTS `idx_orders_status` ON `orders` (`status`);
CREATE INDEX IF NOT EXISTS `idx_orders_created` ON `orders` (`created_at`);
CREATE INDEX IF NOT EXISTS `idx_users_email` ON `users` (`email`);
CREATE INDEX IF NOT EXISTS `idx_users_role` ON `users` (`role`);
CREATE INDEX IF NOT EXISTS `idx_reviews_product` ON `reviews` (`product_id`);
CREATE INDEX IF NOT EXISTS `idx_reviews_user` ON `reviews` (`user_id`);

-- Set auto increment values
ALTER TABLE `categories` AUTO_INCREMENT = 7;
ALTER TABLE `users` AUTO_INCREMENT = 3;
ALTER TABLE `products` AUTO_INCREMENT = 13;
ALTER TABLE `orders` AUTO_INCREMENT = 4;
ALTER TABLE `order_items` AUTO_INCREMENT = 8;
ALTER TABLE `reviews` AUTO_INCREMENT = 6;
