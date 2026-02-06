<?php
require_once 'db_connect.php';

// Check if user is logged in
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to manage wishlist']);
    exit;
}

$action = $_POST['action'] ?? '';
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$user_id = $_SESSION['user_id'];

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

switch ($action) {
    case 'toggle':
        // Check if product is already in wishlist
        $check_query = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        
        if ($exists) {
            // Remove from wishlist
            $delete_query = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
            $stmt = $conn->prepare($delete_query);
            $stmt->bind_param("ii", $user_id, $product_id);
            $result = $stmt->execute();
            
            if ($result) {
                echo json_encode(['success' => true, 'action' => 'removed']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove from wishlist']);
            }
        } else {
            // Add to wishlist
            $insert_query = "INSERT INTO wishlist (user_id, product_id, created_at) VALUES (?, ?, NOW())";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ii", $user_id, $product_id);
            $result = $stmt->execute();
            
            if ($result) {
                echo json_encode(['success' => true, 'action' => 'added']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add to wishlist']);
            }
        }
        break;
        
    case 'add':
        // Add to wishlist
        $check_query = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        
        if (!$exists) {
            $insert_query = "INSERT INTO wishlist (user_id, product_id, created_at) VALUES (?, ?, NOW())";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ii", $user_id, $product_id);
            $result = $stmt->execute();
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Added to wishlist']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add to wishlist']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Product already in wishlist']);
        }
        break;
        
    case 'remove':
        // Remove from wishlist
        $delete_query = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("ii", $user_id, $product_id);
        $result = $stmt->execute();
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Removed from wishlist']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove from wishlist']);
        }
        break;
        
    case 'get':
        // Get wishlist items
        $wishlist_query = "SELECT w.*, p.name, p.price, p.image 
                        FROM wishlist w 
                        JOIN products p ON w.product_id = p.id 
                        WHERE w.user_id = ? 
                        ORDER BY w.created_at DESC";
        $stmt = $conn->prepare($wishlist_query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $wishlist_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        echo json_encode(['success' => true, 'items' => $wishlist_items]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
?>
