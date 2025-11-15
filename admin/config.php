<?php
session_start();
require_once '../config.php'; // Your main config file

function requireAdmin() {
    if(!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
        header("Location: index.php");
        exit();
    }
}

// Check if menu_items table has is_available column, if not add it
try {
    $pdo->query("SELECT is_available FROM menu_items LIMIT 1");
} catch (Exception $e) {
    // Add the column if it doesn't exist
    $pdo->exec("ALTER TABLE menu_items ADD COLUMN is_available BOOLEAN DEFAULT 1");
}
?>