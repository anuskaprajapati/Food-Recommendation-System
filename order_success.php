<?php
session_start();
require_once 'config.php';

// Check if order_id is provided
if (!isset($_GET['order_id'])) {
    header("Location: menu.php");
    exit();
}

$order_id = $_GET['order_id'];
$order_details = [];
$order_items = [];
$error = '';

try {
    // Get order details
    $stmt = $pdo->prepare("
        SELECT o.*, u.username, u.email 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
    $order_details = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order_details) {
        $error = "Order not found. Please check your order ID.";
    } else {
        // Get order items - using the correct column names from your database
        $stmt = $pdo->prepare("
            SELECT oi.*, mi.name as item_name
            FROM order_items oi 
            LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order_id]);
        $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
} catch (PDOException $e) {
    $error = "We're experiencing technical difficulties. Please contact support if the issue persists.";
}

// Clear cart after successful order
if (empty($error) && $order_details) {
    $_SESSION['cart'] = [];
}

// Get cart count for header
$total_items = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
    }
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);

// Calculate delivery time (30-45 minutes from order time or current time)
if ($order_details && isset($order_details['created_at'])) {
    $delivery_time = date('g:i A', strtotime($order_details['created_at'] . ' +35 minutes'));
} else {
    $delivery_time = date('g:i A', strtotime('+35 minutes'));
}

// Calculate order totals
$subtotal = $order_details['total_amount'] ?? 0;
$delivery_fee = 100.00;
$tax_rate = 0.13;
$tax_amount = $subtotal * $tax_rate;
$total_amount = $subtotal + $delivery_fee + $tax_amount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - WhisperBite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }
        
        body {
            background-color: #f8f5f2;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header Styles */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: #f8f5f2;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #e65100;
            letter-spacing: 1px;
        }
        
        header nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        header nav a:hover {
            color: #e65100;
        }
        
        .cart-count {
            background: #e65100;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            position: relative;
            top: -10px;
            left: -5px;
        }
        
        /* Success Container */
        .success-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 0 20px;
            text-align: center;
        }
        
        .success-icon {
            font-size: 80px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .success-title {
            font-size: 36px;
            margin-bottom: 15px;
            color: #333;
        }
        
        .success-subtitle {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }
        
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: left;
        }
        
        .order-header {
            border-bottom: 2px solid #e65100;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .order-number {
            font-size: 24px;
            color: #e65100;
            font-weight: bold;
        }
        
        .order-date {
            color: #666;
            font-size: 14px;
        }
        
        .order-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .order-items {
            width: 100%;
            border-collapse: collapse;
        }
        
        .order-items th {
            background: #f8f5f2;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #e65100;
        }
        
        .order-items td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .order-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-total {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #e65100;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #e65100;
            color: white;
        }
        
        .btn-primary:hover {
            background: #bf360c;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
        }
        
        .delivery-info {
            background: #e8f5e8;
            border: 1px solid #4CAF50;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .delivery-time {
            font-size: 20px;
            font-weight: bold;
            color: #2e7d32;
            margin-bottom: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }
        
        /* Footer */
        footer {
            background: #333;
            color: white;
            padding: 40px 50px;
            text-align: center;
            margin-top: 50px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            flex-wrap: wrap;
        }

        .footer-section {
            flex: 1;
            text-align: left;
            padding: 0 20px;
        }
        
        .footer-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #e65100;
        }

        .footer-section p, .footer-section a {
            color: #ccc;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #e65100;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-icons a {
            font-size: 20px;
        }
        
        .copyright {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #555;
        }
        
        /* Error Message */
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 15px 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #c62828;
            text-align: center;
        }
        
        /* Responsive Design */
        @media (max-width: 900px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
            }
            
            header nav {
                margin-top: 15px;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            header nav a {
                margin: 5px 10px;
            }
            
            .success-container {
                padding: 0 15px;
            }
            
            .order-card {
                padding: 20px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            
            .footer-section {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">WhisperBite - Asian Culinary Mastery</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="aboutus.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="cart.php">Cart 🛒<span id="cart-count" class="cart-count"><?php echo $total_items; ?></span></a>
            <?php if ($is_logged_in): ?>
                <a href="logout.php">LogOut 👤</a>
            <?php else: ?>
                <a href="login.php">LogIn 👤</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Success Content -->
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1 class="success-title">Order Confirmed!
            <span class="status-badge status-confirmed">Confirmed</span>
        </h1>
        <p class="success-subtitle">Thank you for your order. We're preparing your food with care.</p>
        
        <!-- Delivery Info -->
        <div class="delivery-info">
            <div class="delivery-time">
                <i class="fas fa-clock"></i> Estimated Delivery: <?php echo $delivery_time; ?>
            </div>
            <p>We'll notify you when your order is on the way.</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($order_details && empty($error)): ?>
            <!-- Order Details Card -->
            <div class="order-card">
                <div class="order-header">
                    <div class="order-number">Order #WB<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></div>
                    <div class="order-date">
                        Ordered on <?php echo date('F j, Y \a\t g:i A', strtotime($order_details['created_at'])); ?>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="order-section">
                    <div class="section-title">
                        <i class="fas fa-utensils"></i> Order Items
                    </div>
                    <table class="order-items">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($order_items)): ?>
                                <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td>
                                        <?php 
                                        // Safely get the item name
                                        if (isset($item['item_name']) && !empty($item['item_name'])) {
                                            echo htmlspecialchars($item['item_name']);
                                        } else {
                                            echo 'Menu Item';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>NPR <?php echo number_format($item['price'], 2); ?></td>
                                    <td>NPR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: #666;">No items found in this order</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Order Summary -->
                <div class="order-summary">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>NPR <?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee:</span>
                        <span>NPR 100.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (13%):</span>
                        <span>NPR <?php echo number_format($tax_amount, 2); ?></span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total Amount:</span>
                        <span>NPR <?php echo number_format($total_amount, 2); ?></span>
                    </div>
                </div>
                
                <!-- Order Status -->
                <div class="order-section">
                    <div class="section-title">
                        <i class="fas fa-info-circle"></i> Order Status
                    </div>
                    <p><strong>Current Status:</strong> 
                        <span class="status-badge status-confirmed"><?php echo ucfirst($order_details['status']); ?></span>
                    </p>
                    <p><strong>Payment Method:</strong> <?php echo ucfirst($order_details['payment_method'] ?? 'Cash on Delivery'); ?></p>
                    <?php if ($is_logged_in && isset($order_details['username'])): ?>
                        <p><strong>Customer:</strong> <?php echo htmlspecialchars($order_details['username']); ?></p>
                    <?php endif; ?>
                    <?php if (isset($order_details['delivery_address'])): ?>
                        <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order_details['delivery_address']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="menu.php" class="btn btn-primary">
                    <i class="fas fa-utensils"></i> Order Again
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
            <div style="text-align: center; margin: 20px 0;">
    <a href="order_tracking.php?order_id=<?php echo $order_id; ?>" class="btn btn-primary">
        <i class="fas fa-map-marker-alt"></i> Track Your Order Live
    </a>
</div>
            <!-- Support Info -->
            <div style="margin-top: 30px; padding: 20px; background: #f8f5f2; border-radius: 8px;">
                <h3 style="margin-bottom: 10px;"><i class="fas fa-headset"></i> Need Help?</h3>
                <p style="color: #666; margin-bottom: 0;">
                    Contact our support team at <a href="tel:+9779810000045" style="color: #e65100;">+977 9810000045</a> 
                    or email <a href="mailto:support@whisperbite.com" style="color: #e65100;">support@whisperbite.com</a>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>WhisperBite - Asian Culinary Mastery</h3>
                <p>Flavors That Speak in Silence</p>
                <p>Asian Culinary Mastery, Delivered with Grace</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="aboutus.php">About Us</a>
                <a href="menu.php">Menu</a>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> Bhaktapur, Nepal</p>
                <p><i class="fas fa-phone"></i> (+977) 9810000045</p>
                <p><i class="fas fa-envelope"></i> info@whisperbite.com</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2025 WhisperBite. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Clear cart after successful order
        if (typeof(Storage) !== "undefined") {
            localStorage.removeItem('cart');
        }
        
        // Update cart count to 0
        document.getElementById('cart-count').textContent = '0';
    </script>
</body>
</html>