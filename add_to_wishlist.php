<?php
session_start();
require_once 'config/database.php';
if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to wishlist']);
    exit();
}
if(isset($_POST['menu_item_id'])) {
    $menu_item_id = $_POST['$menu_item_id'];
    $user_id = $_SESSION['$user_id'];
    try {
        $stmt = $pdo -> prepare("Select id FROM wishlist WHERE user_id = ? AND menu_item_id = ?");
        $stmt -> execute([$user_id, $menu_item_id]);
        if($stmt -> rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Item already in wishlist']);
        } else {
            $stmt = $pdo -> prepare("INSERT INTO wishlist(user_id, menu_item_id) VALUES(?, ?)");
            $stmt -> execute([$user_id, $menu_item_id]);
            echo json_encode(['success' => true, 'message' => 'Item added to wishlist']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}
?>