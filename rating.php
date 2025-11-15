<?php
session_start();
require_once 'config.php';

// Initialize ratings array in session if not exists
if (!isset($_SESSION['ratings'])) {
    $_SESSION['ratings'] = [];
}

// Handle rating submission
if (isset($_POST['submit_rating'])) {
    $item_id = $_POST['item_id'];
    $item_name = $_POST['item_name'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];
    
    // Check if item already rated
    $item_rated = false;
    foreach ($_SESSION['ratings'] as $index => $rated_item) {
        if ($rated_item['item_id'] === $item_id) {
            $_SESSION['ratings'][$index] = [
                'item_id' => $item_id,
                'item_name' => $item_name,
                'rating' => $rating,
                'review' => $review,
                'rated_date' => date('Y-m-d H:i:s')
            ];
            $item_rated = true;
            $success_message = "Rating updated for {$item_name}!";
            break;
        }
    }
    
    // Add new rating if not already rated
    if (!$item_rated) {
        $_SESSION['ratings'][] = [
            'item_id' => $item_id,
            'item_name' => $item_name,
            'rating' => $rating,
            'review' => $review,
            'rated_date' => date('Y-m-d H:i:s')
        ];
        $success_message = "Thank you for rating {$item_name}!";
    }
}

// Get item details from URL parameters
$item_id = $_GET['item_id'] ?? '';
$item_name = $_GET['item_name'] ?? '';

// Check if item exists in database
$item_details = null;
if ($item_id) {
    try {
        $stmt = $pdo->prepare("SELECT name, price, image FROM menu_items WHERE id = ?");
        $stmt->execute([$item_id]);
        $item_details = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $error_message = "Error fetching item details: " . $e->getMessage();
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
        
        /* Rating Banner */
        .rating-banner {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('images/saliva chicken.jpg') center/cover no-repeat;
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
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Rating Section */
        .rating-section {
            padding: 40px 50px;
            max-width: 800px;
            margin: 0 auto;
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
        
        /* Item Card */
        .item-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .item-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        
        .item-info h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .item-info .price {
            font-size: 20px;
            font-weight: bold;
            color: #e65100;
        }
        
        /* Rating Form */
        .rating-form {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
            font-size: 18px;
        }
        
        .rating-stars {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .star {
            font-size: 32px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .star:hover,
        .star.active {
            color: #ffc107;
        }
        
        .rating-text {
            font-size: 16px;
            color: #666;
            margin-top: 5px;
        }
        
        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            resize: vertical;
            min-height: 120px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        textarea:focus {
            outline: none;
            border-color: #e65100;
        }
        
        .submit-btn {
            background: #e65100;
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            transition: background 0.3s;
            display: block;
            margin: 0 auto;
        }
        
        .submit-btn:hover {
            background: #bf360c;
        }
        
        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        /* My Ratings Section */
        .my-ratings-section {
            padding: 40px 50px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .ratings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .rating-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .rating-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .rating-item-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        
        .rating-stars-display {
            color: #ffc107;
            font-size: 18px;
        }
        
        .rating-review {
            color: #666;
            line-height: 1.5;
            margin-bottom: 10px;
        }
        
        .rating-date {
            font-size: 12px;
            color: #888;
            text-align: right;
        }
        
        /* Empty Ratings */
        .empty-ratings {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        .empty-ratings i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-ratings h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #666;
        }
        
        .empty-ratings p {
            color: #888;
            margin-bottom: 20px;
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
            
            .rating-banner {
                margin: 10px 20px;
                height: 30vh;
            }
            
            .rating-section, .my-ratings-section {
                padding: 30px 20px;
            }
            
            .item-card {
                flex-direction: column;
                text-align: center;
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
    
    <?php if(isset($error_message)): ?>
        <div class="message error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <!-- Rating Banner -->
    <section class="rating-banner">
        <div class="banner-content">
            <h1>Rate Your Experience</h1>
            <p>Share your thoughts about our dishes</p>
        </div>
    </section>

    <?php if($item_details): ?>
    <!-- Rating Section -->
    <section class="rating-section">
        <h2 class="section-title">Rate This Dish</h2>
        
        <div class="item-card">
            <img src="<?php echo htmlspecialchars($item_details['image']); ?>" alt="<?php echo htmlspecialchars($item_details['name']); ?>" class="item-image">
            <div class="item-info">
                <h3><?php echo htmlspecialchars($item_details['name']); ?></h3>
                <div class="price">NPR <?php echo number_format($item_details['price'], 2); ?></div>
            </div>
        </div>
        
        <form class="rating-form" method="POST">
            <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($item_id); ?>">
            <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($item_details['name']); ?>">
            
            <div class="form-group">
                <label>Your Rating</label>
                <div class="rating-stars">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <span class="star" data-rating="<?php echo $i; ?>">★</span>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="rating-value" required>
                <div class="rating-text" id="rating-text">Select a rating</div>
            </div>
            
            <div class="form-group">
                <label for="review">Your Review (Optional)</label>
                <textarea name="review" id="review" placeholder="Share your experience with this dish..."></textarea>
            </div>
            
            <button type="submit" name="submit_rating" class="submit-btn" id="submit-btn" disabled>
                Submit Rating
            </button>
        </form>
    </section>
    <?php else: ?>
    <section class="rating-section">
        <div class="message error">
            Item not found. Please go back to the menu and select a valid item to rate.
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <a href="menu.php" class="submit-btn" style="text-decoration: none; display: inline-block;">Back to Menu</a>
        </div>
    </section>
    <?php endif; ?>

    <!-- My Ratings Section -->
    <section class="my-ratings-section">
        <h2 class="section-title">My Ratings</h2>
        
        <?php if(empty($_SESSION['ratings'])): ?>
            <div class="empty-ratings">
                <i class="fas fa-star"></i>
                <h3>No ratings yet</h3>
                <p>Start rating dishes from our menu to see them here!</p>
            </div>
        <?php else: ?>
            <div class="ratings-grid">
                <?php foreach($_SESSION['ratings'] as $rating): ?>
                    <div class="rating-item">
                        <div class="rating-item-header">
                            <div class="rating-item-name"><?php echo htmlspecialchars($rating['item_name']); ?></div>
                            <div class="rating-stars-display">
                                <?php echo str_repeat('★', $rating['rating']); ?>
                            </div>
                        </div>
                        <?php if(!empty($rating['review'])): ?>
                            <div class="rating-review">"<?php echo htmlspecialchars($rating['review']); ?>"</div>
                        <?php endif; ?>
                        <div class="rating-date">Rated on: <?php echo date('M j, Y', strtotime($rating['rated_date'])); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>WhisperBite  - Asian Culinary Mastery</h3>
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
        const stars = document.querySelectorAll('.star');
        const ratingValue = document.getElementById('rating-value');
        const ratingText = document.getElementById('rating-text');
        const submitBtn = document.getElementById('submit-btn');
        
        const ratingTexts = {
            1: 'Poor',
            2: 'Fair',
            3: 'Good',
            4: 'Very Good',
            5: 'Excellent'
        };
        
        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                ratingValue.value = rating;
                
                // Update stars appearance
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= rating) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
                
                // Update rating text
                ratingText.textContent = ratingTexts[rating];
                
                // Enable submit button
                submitBtn.disabled = false;
            });
            
            star.addEventListener('mouseover', function() {
                const rating = this.getAttribute('data-rating');
                stars.forEach(s => {
                    if (s.getAttribute('data-rating') <= rating) {
                        s.style.color = '#ffc107';
                    } else {
                        s.style.color = '#ddd';
                    }
                });
            });
            
            star.addEventListener('mouseout', function() {
                const currentRating = ratingValue.value;
                stars.forEach(s => {
                    if (currentRating && s.getAttribute('data-rating') <= currentRating) {
                        s.style.color = '#ffc107';
                    } else {
                        s.style.color = '#ddd';
                    }
                });
            });
        });
    });
    </script>
</body>
</html>