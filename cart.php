<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart from direct POST (if needed)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    // Check if item already exists in cart
    $item_exists = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += $quantity;
            $item_exists = true;
            break;
        }
    }
    
    // If item doesn't exist, add it to cart
    if (!$item_exists) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => (float)$product_price,
            'image' => $product_image,
            'quantity' => $quantity
        ];
    }
    
    // Redirect to prevent form resubmission
    header("Location: cart.php");
    exit();
}

// Process cart actions (update/remove)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'update' && isset($_POST['index']) && isset($_POST['quantity'])) {
        $index = (int)$_POST['index'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity < 1) $quantity = 1;
        
        if (isset($_SESSION['cart'][$index])) {
            $_SESSION['cart'][$index]['quantity'] = $quantity;
        }
    } 
    elseif ($action === 'remove' && isset($_POST['index'])) {
        $index = (int)$_POST['index'];
        
        if (isset($_SESSION['cart'][$index])) {
            array_splice($_SESSION['cart'], $index, 1);
        }
    }
    
    // Return JSON response for AJAX requests
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

// Debug: Check what's in the cart
error_log("Cart contents: " . print_r($_SESSION['cart'], true));

// Calculate cart totals
$cart_items = $_SESSION['cart'];
$subtotal = 0;
$total_items = 0;

foreach ($cart_items as $item) {
    if (isset($item['price']) && isset($item['quantity'])) {
        $item_total = $item['price'] * $item['quantity'];
        $subtotal += $item_total;
        $total_items += $item['quantity'];
    }
}

$delivery_fee = 100;
$tax = $subtotal * 0.13;
$total = $subtotal + $delivery_fee + $tax;

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - WhisperBite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing cart styles */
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
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: #f8f5f2;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        .cart-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .cart-title {
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }
        .cart-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: #e65100;
        }
        .cart-empty {
            text-align: center;
            padding: 50px 0;
        }
        .cart-empty i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        .cart-empty p {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }
        .continue-shopping {
            display: inline-block;
            background: #e65100;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }
        .continue-shopping:hover {
            background: #bf360c;
        }
        .cart-items {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .cart-item {
            display: flex;
            padding: 20px;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .cart-item-image {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 20px;
        }
        .cart-item-details {
            flex-grow: 1;
        }
        .cart-item-name {
            font-size: 18px;
            margin-bottom: 5px;
            color: #333;
        }
        .cart-item-price {
            font-size: 16px;
            color: #e65100;
            font-weight: bold;
        }
        .cart-item-quantity {
            display: flex;
            align-items: center;
            margin: 0 20px;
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
        .quantity-btn {
            background: #f1f1f1;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .quantity-input {
            width: 40px;
            text-align: center;
            margin: 0 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
        }
        .cart-item-total {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin: 0 20px;
            min-width: 80px;
            text-align: right;
        }
        .remove-item {
            background: #ff5252;
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cart-summary {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        .summary-title {
            font-size: 20px;
            margin-bottom: 20px;
            color: #333;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .summary-label {
            color: #666;
        }
        .summary-value {
            font-weight: 500;
        }
        .summary-total {
            border-top: 1px solid #eee;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
        }
        .checkout-btn {
            display: block;
            width: 100%;
            background: #e65100;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 20px;
        }
        .checkout-btn:hover {
            background: #bf360c;
        }
        footer {
            background: #333;
            color: white;
            padding: 40px 50px;
            text-align: center;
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
        
        /* Responsive styles */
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
            .cart-container {
                padding: 0 15px;
            }
            .cart-item {
                flex-wrap: wrap;
            }
            .cart-item-image {
                margin-bottom: 15px;
            }
            .cart-item-details {
                width: 100%;
                margin-bottom: 15px;
            }
            .cart-item-quantity {
                margin: 0 10px 0 0;
            }
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            .footer-section {
                text-align: center;
            }
        }
        
        @media (max-width: 600px) {
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .cart-item-quantity {
                margin: 15px 0;
            }
            .cart-item-total {
                margin: 0 0 15px 0;
                text-align: left;
            }
        }

        /* Debug info - remove in production */
        .debug-info {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">WhisperBite - Asian Culinary Mastery</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="aboutus.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="cart.php">Cart 🛒 <span id="cart-count" class="cart-count"><?php echo $total_items; ?></span></a>
            <?php if ($is_logged_in): ?>
                <a href="logout.php">LogOut 👤</a>
            <?php else: ?>
                <a href="login.php">LogIn 👤</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="cart-container">
        <h1 class="cart-title">Your Cart</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="cart-empty">
                <i class="fas fa-shopping-cart"></i>
                <p>Your cart is empty</p>
                <a href="menu.php" class="continue-shopping">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div id="cart-with-items">
                <div class="cart-items">
                    <?php foreach ($cart_items as $index => $item): ?>
                        <div class="cart-item">
                            <?php if (isset($item['image']) && !empty($item['image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-image">
                            <?php else: ?>
                                <div class="cart-item-image" style="background: #eee; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-utensils" style="color: #ccc; font-size: 24px;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="cart-item-details">
                                <h3 class="cart-item-name"><?php echo htmlspecialchars($item['name'] ?? 'Unknown Item'); ?></h3>
                                <p class="cart-item-price">NPR <?php echo number_format($item['price'] ?? 0, 2); ?></p>
                            </div>
                            <div class="cart-item-quantity">
                                <button class="quantity-btn" onclick="changeQuantity(<?php echo $index; ?>, -1)">-</button>
                                <input type="number" class="quantity-input" value="<?php echo $item['quantity'] ?? 1; ?>" min="1" onchange="updateQuantity(<?php echo $index; ?>, this.value)">
                                <button class="quantity-btn" onclick="changeQuantity(<?php echo $index; ?>, 1)">+</button>
                            </div>
                            <div class="cart-item-total">NPR <?php echo number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2); ?></div>
                            <button class="remove-item" onclick="removeItem(<?php echo $index; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <h3 class="summary-title">Order Summary</h3>
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value">NPR <?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Delivery Fee</span>
                        <span class="summary-value">NPR <?php echo number_format($delivery_fee, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Tax (13%)</span>
                        <span class="summary-value">NPR <?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="summary-row summary-total">
                        <span class="summary-label">Total</span>
                        <span class="summary-value">NPR <?php echo number_format($total, 2); ?></span>
                    </div>
                    <button class="checkout-btn" id="checkout-btn">Proceed to Checkout</button>
                </div>
            </div>
        <?php endif; ?>
    </div>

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
        // Functions to update cart via AJAX
        function changeQuantity(index, delta) {
            const quantityInput = document.querySelectorAll('.quantity-input')[index];
            const newQuantity = parseInt(quantityInput.value) + delta;
            
            if (newQuantity < 1) return;
            
            updateCartItem(index, newQuantity);
        }
        
        function updateQuantity(index, value) {
            const quantity = parseInt(value);
            updateCartItem(index, isNaN(quantity) || quantity < 1 ? 1 : quantity);
        }
        
        function removeItem(index) {
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'cart.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        location.reload();
                    }
                };
                xhr.send('action=remove&index=' + index);
            }
        }
        
        function updateCartItem(index, newQuantity) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'cart.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    location.reload();
                }
            };
            xhr.send('action=update&index=' + index + '&quantity=' + newQuantity);
        }
        
        // Checkout button event
        document.addEventListener('DOMContentLoaded', function() {
            const checkoutBtn = document.getElementById('checkout-btn');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', function() {
                    <?php if (!empty($cart_items)): ?>
                        <?php if ($is_logged_in): ?>
                            window.location.href = 'checkout.php';
                        <?php else: ?>
                            window.location.href = 'login.php?redirect=checkout';
                        <?php endif; ?>
                    <?php else: ?>
                        alert('Your cart is empty. Please add items to your cart before checking out.');
                    <?php endif; ?>
                });
            }
        });
    </script>
</body>
</html>