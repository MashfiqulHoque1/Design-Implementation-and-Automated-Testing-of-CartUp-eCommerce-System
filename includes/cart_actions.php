<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$action = $_POST['action'];

switch ($action) {
    case 'add':
        add_to_cart();
        break;
    case 'update':
        update_cart();
        break;
    case 'remove':
        remove_from_cart();
        break;
    case 'clear':
        clear_cart();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function add_to_cart() {
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($product_id <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
        return;
    }
    
    // Check if product exists and has stock
    global $conn;
    $product_query = "SELECT name, stock FROM products WHERE id = ? AND stock > 0";
    $stmt = $conn->prepare($product_query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not available']);
        return;
    }
    
    if ($quantity > $product['stock']) {
        echo json_encode(['success' => false, 'message' => 'Only ' . $product['stock'] . ' items available']);
        return;
    }
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add to cart
    if (isset($_SESSION['cart'][$product_id])) {
        $new_quantity = $_SESSION['cart'][$product_id] + $quantity;
        if ($new_quantity > $product['stock']) {
            echo json_encode(['success' => false, 'message' => 'Only ' . $product['stock'] . ' items available']);
            return;
        }
        $_SESSION['cart'][$product_id] = $new_quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    $cart_count = array_sum($_SESSION['cart']);
    echo json_encode([
        'success' => true, 
        'message' => $product['name'] . ' added to cart',
        'cart_count' => $cart_count
    ]);
}

function update_cart() {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($product_id <= 0 || $quantity < 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
        return;
    }
    
    if (!isset($_SESSION['cart'][$product_id])) {
        echo json_encode(['success' => false, 'message' => 'Product not in cart']);
        return;
    }
    
    if ($quantity == 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        // Check stock
        global $conn;
        $stock_query = "SELECT stock FROM products WHERE id = ?";
        $stmt = $conn->prepare($stock_query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stock = $stmt->get_result()->fetch_assoc()['stock'];
        
        if ($quantity > $stock) {
            echo json_encode(['success' => false, 'message' => 'Only ' . $stock . ' items available']);
            return;
        }
        
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    $cart_count = array_sum($_SESSION['cart']);
    echo json_encode([
        'success' => true, 
        'message' => 'Cart updated',
        'cart_count' => $cart_count
    ]);
}

function remove_from_cart() {
    $product_id = (int)$_POST['product_id'];
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product']);
        return;
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        $cart_count = array_sum($_SESSION['cart']);
        echo json_encode([
            'success' => true, 
            'message' => 'Product removed from cart',
            'cart_count' => $cart_count
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not in cart']);
    }
}

function clear_cart() {
    unset($_SESSION['cart']);
    echo json_encode(['success' => true, 'message' => 'Cart cleared']);
}
?>
