# Cartup - Modern eCommerce Website

A complete, modern eCommerce website built with PHP, MySQL, HTML, CSS, JavaScript, jQuery, Bootstrap 5, and MDBootstrap (Material Design for Bootstrap).

## Features

### Frontend (User Website)
- **Home Page**: Hero section with banner slider, featured categories, and trending products grid
- **Shop Page**: Product listing with category filter, search bar, sorting options
- **Product Detail Page**: Product images carousel, price, description, reviews section, "Add to Cart" button, related products
- **Cart Page**: View cart items, update quantity, remove items, display subtotal and total
- **Checkout Page**: Billing/shipping form with mock payment confirmation
- **User Authentication**: Login, Signup, and Forgot Password pages connected to MySQL database
- **User Dashboard**: Profile management, order history, logout feature
- **Responsive Design**: Fully responsive, elegant UI with animations and shadows

### Backend (PHP + MySQL)
- **Database**: `cartup_dummy_ecommerce_db` with optimized tables
- **Tables**:
  - `users` (id, name, email, password, role, created_at)
  - `products` (id, name, description, category_id, price, stock, image, created_at)
  - `orders` (id, user_id, total_amount, status, shipping_address, created_at)
  - `order_items` (id, order_id, product_id, quantity, price)
  - `categories` (id, name, created_at)
- **Backend Files**: db_connect.php, cart_actions.php, authentication system
- **Session Management**: PHP sessions for cart management and user login

### Admin Panel
- **Admin Login**: Separate admin login with role validation
- **Dashboard**: Total users, products, orders, and sales chart using Chart.js
- **Product Management**: Add, edit, delete products with image upload
- **Category Management**: Add, edit, delete categories
- **Order Management**: View orders, update order status (pending, shipped, delivered)
- **User Management**: View or delete users (admin protection)
- **Clean UI**: Sidebar navigation with MDBootstrap and responsive layout

for debug: http://localhost/Cartup%20Ecommerce%20Dummy%20project/debug_admin.php
for fixing admin: http://localhost/Cartup%20Ecommerce%20Dummy%20project/fix_admin.php
Admin panel: http://localhost/Cartup%20Ecommerce%20Dummy%20project/admin_login.php 

## Technology Stack

- **Frontend**:
  - HTML5 & CSS3
  - JavaScript & jQuery
  - Bootstrap 5
  - MDBootstrap (Material Design for Bootstrap)
  - Poppins & Montserrat fonts
  - Chart.js for analytics

- **Backend**:
  - PHP 8+
  - MySQL/MariaDB
  - PHP Sessions
  - Prepared Statements (SQL Injection Protection)
  - Password Hashing

## Installation

### Prerequisites
- XAMPP, WAMP, MAMP, or similar web server environment
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache recommended)

### Setup Instructions

1. **Clone/Download** the project to your web server's htdocs directory:
   ```
   C:\xampp\htdocs\Cartup Ecommerce Dummy project\
   ```

2. **Database Setup**:
   - Start Apache and MySQL from XAMPP Control Panel
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Run the setup script: `http://localhost/Cartup%20Ecommerce%20Dummy%20project/setup_database.php`
   - This will create the database, tables, and insert sample data

3. **File Permissions**:
   - Ensure the `assets/images/` directory is writable for product image uploads
   - Set appropriate permissions if needed

4. **Access the Website**:
   - Frontend: `http://localhost/Cartup%20Ecommerce%20Dummy%20project/`
   - Admin Panel: `http://localhost/Cartup%20Ecommerce%20Dummy%20project/admin_login.php`

## Demo Credentials

### Admin Account
- **Email**: admin@cartup.com
- **Password**: admin123

### User Account
- **Email**: user@cartup.com
- **Password**: password123

## Project Structure

```
Cartup Ecommerce Dummy project/
├── assets/
│   ├── css/
│   │   └── style.css          # Custom styles
│   ├── js/
│   │   └── main.js            # JavaScript functionality
│   └── images/
│       └── products/          # Product images
├── includes/
│   ├── db_connect.php         # Database connection
│   ├── header.php             # Header template
│   ├── footer.php             # Footer template
│   └── cart_actions.php       # Cart functionality
├── user/
│   ├── login.php              # User login
│   ├── signup.php             # User registration
│   ├── profile.php            # User profile
│   ├── orders.php             # User orders
│   └── forgot_password.php    # Password reset
├── admin/
│   ├── index.php              # Admin dashboard
│   ├── products.php           # Product management
│   ├── add_product.php        # Add product
│   ├── orders.php             # Order management
│   └── users.php              # User management
├── index.php                  # Home page
├── shop.php                   # Shop page
├── product_detail.php         # Product details
├── cart.php                   # Shopping cart
├── checkout.php               # Checkout process
├── categories.php             # Categories listing
├── contact.php                # Contact page
├── search.php                 # Search results
├── admin_login.php            # Admin login
├── logout.php                 # Logout
├── setup_database.php         # Database setup
└── README.md                  # This file
```

## Features Highlights

### Shopping Experience
- **Product Browsing**: Filter by category, search, sort by price/popularity
- **Product Details**: Image gallery, descriptions, reviews, related products
- **Shopping Cart**: Add/remove items, update quantities, apply coupons
- **Checkout**: Multi-step checkout with form validation
- **Order Tracking**: View order history and status

### User Features
- **Account Management**: Register, login, update profile
- **Order History**: Track all past and current orders
- **Wishlist**: Save favorite products (framework included)
- **Secure Authentication**: Password hashing, session management

### Admin Features
- **Dashboard**: Real-time statistics and charts
- **Product Management**: CRUD operations with image upload
- **Order Management**: Update order status, view details
- **User Management**: View customers, manage accounts
- **Analytics**: Sales charts, order statistics

### Design & UX
- **Modern UI**: Material Design components with MDBootstrap
- **Responsive**: Mobile-first design, works on all devices
- **Animations**: Smooth transitions and hover effects
- **Typography**: Poppins and Montserrat fonts for clean appearance
- **Color Scheme**: Professional blue and white palette

## Security Features

- **SQL Injection Prevention**: Prepared statements for all database queries
- **XSS Protection**: Input sanitization and output escaping
- **Password Security**: Bcrypt hashing for user passwords
- **Session Management**: Secure session handling
- **Admin Protection**: Role-based access control
- **Input Validation**: Client and server-side validation

## Customization

### Adding New Features
- Follow the existing code structure and naming conventions
- Use prepared statements for database operations
- Implement proper error handling and validation
- Follow responsive design principles

### Styling
- Custom styles in `assets/css/style.css`
- MDBootstrap components for consistent UI
- Easy color customization via CSS variables

### Database
- Add new tables following the existing naming convention
- Use foreign keys for data integrity
- Include created_at timestamps for auditing

## Browser Support

- Chrome (Latest)
- Firefox (Latest)
- Safari (Latest)
- Edge (Latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is for educational and demonstration purposes. Feel free to use and modify as needed.

## Support

For questions or issues:
- Check the code comments
- Review the database structure
- Test with demo credentials
- Ensure proper server configuration

---

**Note**: This is a demonstration project. For production use, implement additional security measures, payment gateway integration, and thorough testing.
