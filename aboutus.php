<?php
session_start();
require_once 'config.php';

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
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .page-header h1 {
            font-size: 36px;
            color: #e65100;
            margin-bottom: 15px;
        }
        
        .page-header p {
            font-size: 18px;
            color: #666;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .about-content {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            margin-bottom: 60px;
        }
        
        .about-text {
            flex: 1;
            min-width: 300px;
        }
        
        .about-text h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
            position: relative;
        }
        
        .about-text h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 25%;
            width: 60px;
            height: 3px;
            background: #e65100;
        }
        
        .about-text p {
            margin-bottom: 20px;
            color: #555;
            line-height: 1.8;
            text-align: justify;
        }
        
        .about-image {
            flex: 1;
            min-width: 300px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        
        .back-to-home {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #e65100;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .back-to-home:hover {
            background: #bf360c;
        }
        
        .team-section {
            padding: 60px 0;
            text-align: center;
        }
        
        .team-section h2 {
            font-size: 36px;
            color: #333;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .team-section h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #e65100;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .team-member {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
            text-align: center;
            padding: 30px 20px;
            cursor: pointer;
        }
        
        .team-member:hover {
            transform: translateY(-8px);
        }
        
        .illustration {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .chef-1 {
            background: linear-gradient(135deg, #e65100, #ff8330);
        }
        
        .chef-2 {
            background: linear-gradient(135deg, #2196F3, #03A9F4);
        }
        
        .chef-3 {
            background: linear-gradient(135deg, #4CAF50, #8BC34A);
        }
        
        .chef-4 {
            background: linear-gradient(135deg, #9C27B0, #E91E63);
        }
        
        .team-member h3 {
            margin: 15px 0 5px;
            font-size: 20px;
            color: #333;
        }
        
        .team-member p {
            color: #e65100;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .chef-link {
            color: #e65100;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            display: block;
            transition: color 0.3s;
        }

        .chef-link:hover {
            color: #bf360c;
            text-decoration: underline;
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
            
            .about-content {
                flex-direction: column;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            
            .footer-section {
                text-align: center;
            }
            
            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
            }
            
            .illustration {
                width: 120px;
                height: 120px;
                font-size: 50px;
            }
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
            <a href="cart.php">Cart 🛒<span id="cart-count" class="cart-count"><?php echo $total_items; ?></span></a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="login.php">LogIn 👤</a>
            <?php else: ?>
                <a href="logout.php">LogOut 👤</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>Our Story</h1>
            <p>Discover the journey of WhisperBite and our passion for authentic Asian cuisine</p>
        </div>

        <div class="about-content">
            <div class="about-text">
                <h2>Flavors That Speak in Silence</h2>
                <p>WhisperBite was founded in 2015 with a simple mission: to bring the authentic flavors of Asia to food lovers around the world. Our journey began in the bustling streets of Kathmandu.</p>
                <p>Today, we partner with master chefs from Nepal, China, Japan & Korea to create dishes that honor tradition while embracing innovation. Each recipe in our menu has been carefully crafted and tested to ensure an authentic culinary experience.</p>
                <p>We believe that food should not only nourish the body but also tell a story. Every bite from WhisperBite carries with it centuries of culinary tradition, techniques perfected over generations, and the love of craftspeople dedicated to their art.</p>
                <a href="index.php" class="back-to-home">← Back To Home</a>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fGFzaWFuJTIwY2hlZnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&w=600&q=60" alt="Our Kitchen">
            </div>
        </div>

        <div class="team-section">
            <h2>Meet Our Culinary Team</h2>
            <div class="team-grid">
                <div class="team-member" onclick="viewChefProfile('li-wei')">
                    <div class="illustration chef-1">
                        👨‍🍳
                    </div>
                    <a href="chef-profile.php?chef=li-wei" class="chef-link">
                        Chef Li Wei
                    </a>
                    <p>Master of Chinese Cuisine</p>
                </div>
                <div class="team-member" onclick="viewChefProfile('jimin')">
                    <div class="illustration chef-2">
                        👨‍🍳
                    </div>
                    <a href="chef-profile.php?chef=jimin" class="chef-link">
                        Chef Park Jimin
                    </a>
                    <p>Master of Korean Cuisine</p>
                </div>
                <div class="team-member" onclick="viewChefProfile('tanaka')">
                    <div class="illustration chef-3">
                        👨‍🍳
                    </div>
                    <a href="chef-profile.php?chef=tanaka" class="chef-link">
                        Chef Tanaka
                    </a>
                    <p>Master of Japanese Cuisine</p>
                </div>
                <div class="team-member" onclick="viewChefProfile('mingma')">
                    <div class="illustration chef-4">
                        👨‍🍳
                    </div>
                    <a href="chef-profile.php?chef=mingma" class="chef-link">
                        Chef Mingma Sherpa
                    </a>
                    <p>Executive Chef</p>
                </div>
            </div>
        </div>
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
        function viewChefProfile(chefId) {
            window.location.href = 'chef-profile.php?chef=' + chefId;
        }

        // Make entire team member card clickable
        document.querySelectorAll('.team-member').forEach(member => {
            member.addEventListener('click', function(e) {
                // Don't trigger if clicking on the link directly
                if (!e.target.classList.contains('chef-link') && !e.target.closest('.chef-link')) {
                    const chefLink = this.querySelector('.chef-link');
                    if (chefLink && chefLink.href) {
                        window.location.href = chefLink.href;
                    }
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const backToHomeLink = document.querySelector('.back-to-home');
            
            if (backToHomeLink) {
                backToHomeLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = 'index.php';
                });
            }
        });
    </script>
</body>
</html>