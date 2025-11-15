<?php
session_start();
require_once 'config.php';

// Initialize wishlist array in session if not exists
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Add item to wishlist if parameters are passed
if (isset($_GET['dish']) && isset($_GET['price']) && isset($_GET['image'])) {
    $dish_name = $_GET['dish'];
    $price = $_GET['price'];
    $image = $_GET['image'];
    
    // Check if item already exists in wishlist
    $item_exists = false;
    foreach ($_SESSION['wishlist'] as $item) {
        if ($item['name'] === $dish_name) {
            $item_exists = true;
            break;
        }
    }
    
    // Add to wishlist if not already there
    if (!$item_exists) {
        $_SESSION['wishlist'][] = [
            'name' => $dish_name,
            'price' => $price,
            'image' => $image,
            'added_date' => date('Y-m-d H:i:s')
        ];
        $success_message = "{$dish_name} added to wishlist!";
    } else {
        $info_message = "{$dish_name} is already in your wishlist!";
    }
}

// Remove item from wishlist
if (isset($_GET['remove'])) {
    $remove_index = $_GET['remove'];
    if (isset($_SESSION['wishlist'][$remove_index])) {
        $removed_item = $_SESSION['wishlist'][$remove_index];
        unset($_SESSION['wishlist'][$remove_index]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // Reindex array
        $success_message = "{$removed_item['name']} removed from wishlist!";
    }
}

// Clear entire wishlist
if (isset($_GET['clear_all'])) {
    $item_count = count($_SESSION['wishlist']);
    $_SESSION['wishlist'] = [];
    $success_message = "All {$item_count} items removed from wishlist!";
}

// Add item to cart from wishlist
if (isset($_GET['add_to_cart'])) {
    $item_index = $_GET['add_to_cart'];
    if (isset($_SESSION['wishlist'][$item_index])) {
        $item = $_SESSION['wishlist'][$item_index];
        
        // Add to cart session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Check if item already in cart
        $cart_item_index = -1;
        foreach ($_SESSION['cart'] as $index => $cart_item) {
            if ($cart_item['name'] === $item['name']) {
                $cart_item_index = $index;
                break;
            }
        }
        
        if ($cart_item_index >= 0) {
            // Update quantity if already in cart
            $_SESSION['cart'][$cart_item_index]['quantity'] += 1;
        } else {
            // Add new item to cart
            $_SESSION['cart'][] = [
                'name' => $item['name'],
                'price' => $item['price'],
                'image' => $item['image'],
                'quantity' => 1
            ];
        }
        
        $success_message = "{$item['name']} added to cart!";
    }
}

$total_items = 0;
if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) AS total_items FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_items = $result['total_items'];
} else {
    if(isset($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $item) {
            $total_items += $item['quantity'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - WhisperBite</title>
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
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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
        
        /* Wishlist Banner */
        .wishlist-banner {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/korean fried chicken.jpg') center/cover no-repeat;
            height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin: 20px 50px;
            border-radius: 12px;
        }
        
        .banner-content h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }
        
        .banner-content p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Messages */
        .message {
            padding: 15px 20px;
            margin: 20px 50px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        /* Wishlist Section */
        .wishlist-section {
            padding: 40px 50px;
        }
        
        .section-title {
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: #e65100;
        }
        
        /* Wishlist Grid */
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        /* Wishlist Item with Image */
        .wishlist-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .wishlist-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        
        .item-info {
            flex: 1;
        }
        
        .item-info h3 {
            font-size: 20px;
            margin-bottom: 8px;
            color: #333;
        }
        
        .item-info .price {
            font-size: 18px;
            font-weight: bold;
            color: #e65100;
            margin-bottom: 5px;
        }
        
        .item-info .date {
            font-size: 12px;
            color: #888;
        }
        
        .item-actions {
            display: flex;
            gap: 10px;
            flex-shrink: 0;
        }
        
        .remove-btn, .add-to-cart-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 14px;
        }
        
        .remove-btn {
            background: #dc3545;
            color: white;
        }
        
        .remove-btn:hover {
            background: #c82333;
        }
        
        .add-to-cart-btn {
            background: #e65100;
            color: white;
        }
        
        .add-to-cart-btn:hover {
            background: #bf360c;
        }
        
        /* Empty Wishlist */
        .empty-wishlist {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .empty-wishlist i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-wishlist h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #666;
        }
        
        .empty-wishlist p {
            color: #888;
            margin-bottom: 20px;
        }
        
        .browse-btn {
            background: #e65100;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .browse-btn:hover {
            background: #bf360c;
        }
        
        /* Clear All Button */
        .clear-all-container {
            text-align: center;
            margin-top: 30px;
        }
        
        .clear-all-btn {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .clear-all-btn:hover {
            background: #5a6268;
        }
        
        /* Footer */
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
            
            .wishlist-banner {
                margin: 10px 20px;
                height: 60vh;
            }
            
            .wishlist-section {
                padding: 40px 20px;
            }
            
            .wishlist-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .item-actions {
                justify-content: center;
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
            <a href="wishlist.php" class="active">Wishlist</a>
            <a href="cart.php">Cart 🛒<span id="cart-count" class="cart-count"><?php echo $total_items; ?></span></a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="login.php">LogIn 👤</a>
                <?php else: ?>
            <a href="logout.php">LogOut 👤</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Messages -->
    <?php if(isset($success_message)): ?>
        <div class="message success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if(isset($info_message)): ?>
        <div class="message info"><?php echo $info_message; ?></div>
    <?php endif; ?>

    <!-- Wishlist Banner -->
    <section class="wishlist-banner">
        <div class="banner-content">
            <h1>My Wishlist</h1>
            <p>Save your favorite dishes for later</p>
        </div>
    </section>

    <!-- Wishlist Section -->
    <section class="wishlist-section">
        <h2 class="section-title">Saved Items</h2>
        
        <?php if(empty($_SESSION['wishlist'])): ?>
            <div class="empty-wishlist">
                <i class="fas fa-heart"></i>
                <h3>Your wishlist is empty</h3>
                <p>Start adding your favorite dishes from our menu!</p>
                <a href="menu.php" class="browse-btn">Browse Menu</a>
            </div>
        <?php else: ?>
            <div class="wishlist-grid">
                <?php foreach($_SESSION['wishlist'] as $index => $item): ?>
                    <div class="wishlist-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                        <div class="item-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <div class="price">NPR <?php echo number_format($item['price'], 2); ?></div>
                            <div class="date">Added on: <?php echo date('M j, Y', strtotime($item['added_date'])); ?></div>
                        </div>
                        <div class="item-actions">
                            <button class="add-to-cart-btn" onclick="addToCartFromWishlist(<?php echo $index; ?>)">
                                Add to Cart
                            </button>
                            <button class="remove-btn" onclick="removeFromWishlist(<?php echo $index; ?>)">
                                Remove
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="clear-all-container">
                <button class="clear-all-btn" onclick="clearWishlist()">
                    Clear All Items
                </button>
            </div>
        <?php endif; ?>
    </section>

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
    function removeFromWishlist(index) {
        if (confirm('Are you sure you want to remove this item from your wishlist?')) {
            window.location.href = 'wishlist.php?remove=' + index;
        }
    }
    
    function clearWishlist() {
        if (confirm('Are you sure you want to clear your entire wishlist?')) {
            window.location.href = 'wishlist.php?clear_all=1';
        }
    }
    
    function addToCartFromWishlist(index) {
        // Redirect to add item to cart
        window.location.href = 'wishlist.php?add_to_cart=' + index;
    }
    </script>
</body>
</html>