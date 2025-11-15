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
        $payload = [
            'token' => $khalti_token,
            'amount' => $khalti_amount
        ];
        
        $headers = [
            'Authorization: key e8dcc9d111c54327a26b318e2b459c61', // Replace with your Khalti secret key
            'Content-Type: application/json',
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://khalti.com/api/v2/payment/verify/');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $response_data = json_decode($response, true);
        
        if ($http_code === 200 && $response_data['state']['name'] === 'Completed') {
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