<?php
session_start();
require_once 'config.php';

// Get all available menu items
$menu_items = $pdo->query("SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, name")->fetchAll(PDO::FETCH_ASSOC);

// Get cart count for header
$total_items = 0;
if (isset($_SESSION['user_id'])) {
    // For logged-in users, get from database
    try {
        $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) AS total_items FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $total_items = $result['total_items'];
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        $total_items = 0;
    }
} else {
    // For guest users, get from session
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_items += $item['quantity'];
        }
    }
}
?>