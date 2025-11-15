<?php 
session_start();
require_once 'config.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart action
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
    
    // Set success message
    $_SESSION['cart_message'] = "{$product_name} added to cart successfully!";
    
    // Return JSON response for AJAX
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true, 
            'message' => "{$product_name} added to cart!",
            'total_items' => array_sum(array_column($_SESSION['cart'], 'quantity'))
        ]);
        exit;
    }
    
    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

try {
    $stmt = $pdo->prepare("
    SELECT id, name, description, price, category, image
    FROM menu_items
    WHERE is_available = 1
    ORDER BY
    CASE category
    WHEN 'nepali' THEN 1
    WHEN 'chinese' THEN 2
    WHEN 'japanese' THEN 3
    WHEN 'korean' THEN 4
    WHEN 'drinks' THEN 5
    END,
    name
    ");
    $stmt->execute();
    $menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $items_by_category = [];
    foreach($menu_items as $item) {
        $items_by_category[$item['category']][] = $item;
    }
} catch(PDOException $e) {
    die("Database error: ". $e->getMessage());
}

// Get cart count for header
$total_items = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhisperBite - Asian Culinary Mastery</title>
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
        
        /* Menu Banner */
        .menu-banner {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/sushi.jpg') center/cover no-repeat;
            height: 70vh;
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
        
        /* Categories Navigation */
        .categories-nav {
            background: white;
            padding: 20px;
            margin: 0 50px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 80px;
            z-index: 999;
        }
        
        .categories-nav ul {
            display: flex;
            justify-content: center;
            list-style: none;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .categories-nav a {
            text-decoration: none;
            color: #333;
            padding: 10px 20px;
            border-radius: 30px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .categories-nav a:hover, 
        .categories-nav a.active {
            background: #e65100;
            color: white;
        }
        
        /* Menu Sections */
        .menu-section {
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
        
        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        
        /* Menu Item */
        .menu-item {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .menu-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }
        
        .item-content {
            padding: 20px;
        }
        
        /* Dish Header with Heart Icon */
        .dish-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .item-content h3 {
            font-size: 20px;
            color: #333;
            margin: 0;
        }
        
        .heart-icon {
            cursor: pointer;
            font-size: 20px;
            transition: color 0.3s;
            margin-left: 10px;
        }
        
        .heart-icon:hover {
            color: #e65100;
        }
        
        .item-content p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        /* Price, Rating and Cart Container */
        .price-rating-cart-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .price-cart-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            color: #e65100;
            flex: 1;
        }

        .rating-container {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .star-icon {
            cursor: pointer;
            font-size: 30px;
            color: #ffc107;
            transition: color 0.3s;
        }

        .star-icon:hover {
            color: #ff9800;
        }

        .rating-text {
            font-size: 14px;
            color: #666;
        }

        .add-to-cart {
            background: #e65100;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
            white-space: nowrap;
        }

        .add-to-cart:hover {
            background: #bf360c;
        }
        
        /* Category Sections */
        #nepali, #chinese, #japanese, #korean, #drinks {
            scroll-margin-top: 150px;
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
            
            .menu-banner, .categories-nav {
                margin: 10px 20px;
            }
            
            .menu-section {
                padding: 30px 20px;
            }
            
            .categories-nav ul {
                flex-direction: column;
                align-items: center;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            
            .footer-section {
                text-align: center;
            }
        }
        .cart-notification {
            position: fixed;
            top: 100px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            z-index: 1000;
            display: none;
            animation: fadeIn 0.5s, fadeOut 0.5s 2.5s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-20px); }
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
        
        .add-to-cart:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .add-to-cart.loading {
            background: #ff9800;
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
            <a href="menu.php" class="active">Menu</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="cart.php">Cart 🛒<span id="cart-count" class="cart-count"><?php echo $total_items; ?></span></a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php">LogOut 👤</a>
            <?php else: ?>
                <a href="login.php">LogIn 👤</a>
            <?php endif; ?>
        </nav>
    </header>
    
    <!-- Cart Notification -->
    <div id="cart-notification" class="cart-notification">
        Item added to cart!
    </div>

    <!-- Menu Banner -->
    <section class="menu-banner">
        <div class="banner-content">
            <h1>Our Exquisite Menu</h1>
            <p>Discover the authentic flavors of Asia with our carefully crafted dishes</p>
        </div>
    </section>

    <!-- Categories Navigation -->
    <div class="categories-nav">
        <ul>
            <li><a href="#nepali" class="active">Nepali</a></li>
            <li><a href="#chinese">Chinese</a></li>
            <li><a href="#japanese">Japanese</a></li>
            <li><a href="#korean">Korean</a></li>
            <li><a href="#drinks">Drinks</a></li>
        </ul>
    </div>

    <!-- Menu Sections -->
    <?php 
    $categories = [
        'nepali' => 'Nepali Cuisine',
        'chinese' => 'Chinese Cuisine', 
        'japanese' => 'Japanese Cuisine',
        'korean' => 'Korean Cuisine',
        'drinks' => 'Drinks'
    ];
    
    foreach ($categories as $category => $title): 
        if (isset($items_by_category[$category])): 
    ?>
        <section id="<?php echo $category; ?>" class="menu-section">
            <h2 class="section-title"><?php echo $title; ?></h2>
            <div class="menu-grid">
                <?php foreach ($items_by_category[$category] as $item): ?>
                    <div class="menu-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="item-content">
                            <div class="dish-header">
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <span class="heart-icon" onclick="addToWishlist('<?php echo htmlspecialchars($item['name']); ?>', '<?php echo $item['price']; ?>', '<?php echo htmlspecialchars($item['image']); ?>', event)">❤️</span>
                            </div>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="price-rating-cart-container">
                                <div class="price-cart-row">
                                    <span class="price">NPR <?php echo number_format($item['price'], 2); ?></span>
                                    <button class="add-to-cart" 
                                            data-id="<?php echo $item['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($item['name']); ?>"
                                            data-price="<?php echo $item['price']; ?>"
                                            data-image="<?php echo htmlspecialchars($item['image']); ?>">
                                        Add to Cart
                                    </button>
                                </div>
                                <div class="rating-container">
                                    <span class="rating-text">Rate this item:</span>
                                    <span class="star-icon" onclick="rateItem('<?php echo $item['id']; ?>', '<?php echo htmlspecialchars($item['name']); ?>', event)">★</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php 
        endif;
    endforeach; 
    ?>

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
    document.addEventListener('DOMContentLoaded', function() {
        // Add to cart functionality
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.getAttribute('data-id');
                const itemName = this.getAttribute('data-name');
                const itemPrice = this.getAttribute('data-price');
                const itemImage = this.getAttribute('data-image');
                const originalText = this.innerHTML;
                
                // Show loading state
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
                this.classList.add('loading');
                this.disabled = true;
                
                // Send AJAX request to add item to cart
                const formData = new FormData();
                formData.append('add_to_cart', 'true');
                formData.append('product_id', itemId);
                formData.append('product_name', itemName);
                formData.append('product_price', itemPrice);
                formData.append('product_image', itemImage);
                formData.append('quantity', 1);
                formData.append('ajax', 'true');
                
                fetch('menu.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    // Reset button state
                    button.innerHTML = originalText;
                    button.classList.remove('loading');
                    button.disabled = false;
                    
                    if (data.success) {
                        // Show notification
                        const notification = document.getElementById('cart-notification');
                        notification.textContent = data.message;
                        notification.style.display = 'block';
                        
                        // Update cart count
                        document.getElementById('cart-count').textContent = data.total_items;
                        
                        // Add visual feedback
                        button.style.backgroundColor = '#4CAF50';
                        setTimeout(() => {
                            button.style.backgroundColor = '';
                        }, 1000);
                        
                        // Auto-hide notification
                        setTimeout(() => {
                            notification.style.display = 'none';
                        }, 3000);

                          // AUTO-REDIRECT TO CART PAGE AFTER 2 SECONDS - ONLY ON SUCCESS
                        setTimeout(() => {
                        window.location.href = 'cart.php';
                        }, 2000);
    
                        
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                
                .catch(error => {
                    // Reset button state
                    button.innerHTML = originalText;
                    button.classList.remove('loading');
                    button.disabled = false;
                    alert('Network error occurred');
                });
            });
        });
        
        // Smooth scrolling for category navigation
        const categoryLinks = document.querySelectorAll('.categories-nav a');
        categoryLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all links
                categoryLinks.forEach(l => l.classList.remove('active'));
                
                // Add active class to clicked link
                this.classList.add('active');
                
                // Scroll to the section
                const targetId = this.getAttribute('href');
                document.querySelector(targetId).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Update active category based on scroll position
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.menu-section');
            const navLinks = document.querySelectorAll('.categories-nav a');
            
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (pageYOffset >= (sectionTop - 200)) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${currentSection}`) {
                    link.classList.add('active');
                }
            });
        });
    });

    // Add to Wishlist Function
    function addToWishlist(dishName, price, image, event) {
        event.stopPropagation();
        window.location.href = 'wishlist.php?dish=' + encodeURIComponent(dishName) + '&price=' + encodeURIComponent(price) + '&image=' + encodeURIComponent(image);
    }

    // Rate Item Function
    function rateItem(itemId, itemName, event) {
        event.stopPropagation();
        window.location.href = 'rating.php?item_id=' + encodeURIComponent(itemId) + '&item_name=' + encodeURIComponent(itemName);
    }
    </script>
</body>
</html>