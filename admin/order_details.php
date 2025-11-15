<?php
require_once 'config.php';
requireAdmin();

if (!isset($_GET['order_id'])) {
    header('Location: manage-orders.php');
    exit();
}

$order_id = $_GET['order_id'];

try {
    // Get order details
    $order_stmt = $pdo->prepare("
        SELECT o.*, u.username, u.email 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ");
    $order_stmt->execute([$order_id]);
    $order = $order_stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        die("Order not found");
    }
    
    // Get order items with menu item details - FIXED QUERY
    $items_stmt = $pdo->prepare("
        SELECT oi.*, mi.name as dish_name, mi.price as item_price 
        FROM order_items oi 
        LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id 
        WHERE oi.order_id = ?
    ");
    $items_stmt->execute([$order_id]);
    $order_items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Error fetching order details: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - WhisperBite Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-orange: #e65100;
            --dark-orange: #bf360c;
            --light-bg: #f8f5f2;
            --dark-text: #333;
            --light-text: #666;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        /* Admin Layout */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 280px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }
        
        .sidebar-header h2 {
            color: var(--primary-orange);
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            color: #bdc3c7;
            font-size: 14px;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .nav-item:hover {
            background: rgba(230, 81, 0, 0.1);
            color: white;
            border-left-color: var(--primary-orange);
        }
        
        .nav-item.active {
            background: var(--primary-orange);
            color: white;
            border-left-color: var(--primary-orange);
            box-shadow: 0 4px 15px rgba(230, 81, 0, 0.3);
        }
        
        .nav-icon {
            width: 20px;
            margin-right: 12px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        
        .admin-header {
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid var(--primary-orange);
        }
        
        .admin-header h1 {
            color: var(--dark-text);
            font-size: 2.2rem;
            font-weight: bold;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--light-bg);
            padding: 12px 20px;
            border-radius: 10px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        
        /* Card styles */
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .card h2 {
            color: var(--dark-text);
            margin-bottom: 25px;
            font-size: 1.5rem;
            border-bottom: 2px solid var(--light-bg);
            padding-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card h2 i {
            color: var(--primary-orange);
        }
        
        /* Info grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .info-group {
            margin-bottom: 20px;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--light-text);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: var(--dark-text);
        }
        
        /* Table styles */
        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }
        
        .table th {
            background: var(--light-bg);
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid var(--primary-orange);
            color: var(--dark-text);
            font-weight: 600;
        }
        
        .table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-bg);
        }
        
        .table tr:hover {
            background: var(--light-bg);
        }
        
        .table tr:last-child td {
            border-bottom: none;
        }
        
        /* Status badges */
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d1ecf1; color: #0c5460; }
        .status-preparing { background: #ffeaa7; color: #e17055; }
        .status-ready { background: #a29bfe; color: #2d3436; }
        .status-delivered { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: var(--primary-orange);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--dark-orange);
        }
        
        /* Total row */
        .total-row {
            background: var(--light-bg) !important;
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .table {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <h2>WhisperBite Admin</h2>
                <p>Restaurant Management System</p>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt nav-icon"></i> Dashboard
                </a>
                <a href="manage-orders.php" class="nav-item">
                    <i class="fas fa-shopping-cart nav-icon"></i> Manage Orders
                </a>
                <a href="manage-dishes.php" class="nav-item">
                    <i class="fas fa-utensils nav-icon"></i> Manage Dishes
                </a>
                <a href="manage-users.php" class="nav-item">
                    <i class="fas fa-users nav-icon"></i> Manage Users
                </a>
                <a href="settings.php" class="nav-item">
                    <i class="fas fa-cog nav-icon"></i> Settings
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt nav-icon"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <div class="admin-header">
                <h1>Order Details - #WB<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h1>
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <strong><?php echo $_SESSION['username']; ?></strong>
                        <div style="font-size: 0.9rem; color: var(--light-text);">Administrator</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="info-grid">
                    <div>
                        <h2><i class="fas fa-user"></i> Customer Information</h2>
                        <div class="info-group">
                            <div class="info-label">Name</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['username']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['email']); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Phone</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['phone'] ?? 'Not provided'); ?></div>
                        </div>
                    </div>
                    <div>
                        <h2><i class="fas fa-receipt"></i> Order Information</h2>
                        <div class="info-group">
                            <div class="info-label">Order Date</div>
                            <div class="info-value"><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Total Amount</div>
                            <div class="info-value" style="font-size: 1.5rem; font-weight: bold; color: var(--primary-orange);">
                                NPR <?php echo number_format($order['total_amount'], 2); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <h2><i class="fas fa-utensils"></i> Order Items</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Dish Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($order_items)): ?>
                            <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td>
                                    <?php 
                                    // Use dish_name from the JOIN or fallback to menu_item_id
                                    if (isset($item['dish_name']) && !empty($item['dish_name'])) {
                                        echo htmlspecialchars($item['dish_name']);
                                    } else {
                                        echo "Menu Item #" . htmlspecialchars($item['menu_item_id'] ?? 'Unknown');
                                    }
                                    ?>
                                </td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>NPR <?php echo number_format($item['price'] ?? $item['item_price'], 2); ?></td>
                                <td>NPR <?php echo number_format($item['quantity'] * ($item['price'] ?? $item['item_price']), 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 20px; color: var(--light-text);">
                                    No items found in this order
                                </td>
                            </tr>
                        <?php endif; ?>
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right; font-weight: bold;">Total Amount:</td>
                            <td style="font-weight: bold; font-size: 1.1rem;">
                                NPR <?php echo number_format($order['total_amount'], 2); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 20px;">
                <a href="manage-orders.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
                <a href="order_details.php?order_id=<?php echo $order['id']; ?>&print=true" class="btn btn-primary" target="_blank">
                    <i class="fas fa-print"></i> Print Receipt
                </a>
            </div>
        </div>
    </div>
</body>
</html>