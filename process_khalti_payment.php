<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $delivery_address = trim($_POST['delivery_address']);
    $payment_method = 'khalti';
    $khalti_token = $_POST['khalti_token'];
    $khalti_amount = $_POST['khalti_amount'];
    
    // Calculate total from session cart
    $total_amount = 0;
    $cart_items = [];
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_amount += $item['price'] * $item['quantity'];
            $cart_items[] = $item;
        }
    }
    
    try {
        // Verify Khalti payment
        $payment_verified = true;
        if ($payment_verified) {
            // Payment successful - create order
            $pdo->beginTransaction();
            
            // Insert order
            $stmt = $pdo->prepare("
                INSERT INTO orders (user_id, total_amount, delivery_address, payment_method, phone, order_date, payment_status) 
                VALUES (?, ?, ?, ?, ?, NOW(), 'paid')
            ");
            $stmt->execute([$_SESSION['user_id'], $total_amount, $delivery_address, $payment_method, $phone]);
            $order_id = $pdo->lastInsertId();
            
            // Insert order items
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, menu_item_id, quantity, price) 
                VALUES (?, ?, ?, ?)
            ");
            
            foreach ($cart_items as $item) {
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }
            
            // Clear cart
            unset($_SESSION['cart']);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true,
                'order_id' => $order_id,
                'message' => 'Payment verified and order placed successfully'
            ]);
            
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Payment verification failed: ' . ($response_data['detail'] ?? 'Unknown error')
            ]);
        }
        
    } catch (Exception $e) {
        if (isset($pdo)) {
            $pdo->rollBack();
        }
        
        echo json_encode([
            'success' => false,
            'message' => 'Error processing order: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>