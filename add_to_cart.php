<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input
    if (!isset($_POST['item_id']) || !is_numeric($_POST['item_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
        exit;
    }
    
    $item_id = (int)$_POST['item_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($quantity < 1) {
        $quantity = 1;
    }
    
    try {
        // Check if item exists and is available
        $stmt = $pdo->prepare("SELECT id, name, price, image, is_available FROM menu_items WHERE id = ?");
        $stmt->execute([$item_id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$item) {
            echo json_encode(['success' => false, 'message' => 'Item not found']);
            exit;
        }
        
        if (!$item['is_available']) {
            echo json_encode(['success' => false, 'message' => 'Item is not available']);
            exit;
        }
        
        if (isset($_SESSION['user_id'])) {
            // User is logged in - use database cart
            $user_id = $_SESSION['user_id'];
            
            // Add to cart table
            $stmt = $pdo->prepare("
                INSERT INTO cart (user_id, item_id, quantity) 
                VALUES (:user_id, :item_id, :quantity)
                ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)
            ");
            $stmt->execute([
                'user_id' => $user_id,
                'item_id' => $item_id,
                'quantity' => $quantity
            ]);
            
            // Get updated cart count
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) AS total_items FROM cart WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $total_items = $result['total_items'];
            
        } else {
            // Guest user - use session cart
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            // Check if item already in cart
            $item_index = -1;
            foreach ($_SESSION['cart'] as $index => $cart_item) {
                if ($cart_item['id'] == $item_id) {
                    $item_index = $index;
                    break;
                }
            }
            
            // Update quantity if item exists, else add new item
            if ($item_index >= 0) {
                $_SESSION['cart'][$item_index]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][] = [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'image' => $item['image'],
                    'quantity' => $quantity
                ];
            }
            
            // Calculate total items
            $total_items = 0;
            foreach ($_SESSION['cart'] as $cart_item) {
                $total_items += $cart_item['quantity'];
            }
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Item added to cart successfully',
            'total_items' => $total_items,
            'item_name' => $item['name']
        ]);
        
    } catch(PDOException $e) {
        error_log("Database error in add_to_cart.php: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error occurred']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>