<?php
require_once 'config.php';
requireAdmin();

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT o.*, u.username 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.order_status IN ('confirmed', 'preparing', 'on_the_way')
        AND o.delivery_lat IS NOT NULL 
        AND o.delivery_lng IS NOT NULL
        ORDER BY o.created_at DESC
    ");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($orders);
} catch (PDOException $e) {
    echo json_encode([]);
}
?>