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
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background: #f8f5f2;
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
            font-size: 16px;
        }
        
        header nav a:hover {
            color: #e65100;
        }
        
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 50px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .hero-content {
            flex: 1;
            padding-right: 40px;
        }
        
        .hero-content h2 {
            font-size: 22px;
            color: #e65100;
            margin-bottom: 15px;
            font-weight: normal;
            font-style: italic;
        }
        
        .hero-content h1 {
            font-size: 42px;
            margin-bottom: 20px;
            color: #333;
            line-height: 1.2;
        }
        
        .hero-content p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #666;
        }
        
        .hero button {
            background: #e65100;
            border: none;
            color: white;
            padding: 16px 40px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(230, 81, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .hero button:hover {
            background: #bf360c;
            transform: translateY(-2px);
        }
        
        .hero-image {
            flex: 1;
            text-align: center;
        }
        
        .hero-image img {
            width: 100%;
            max-width: 380px;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .features {
            display: flex;
            justify-content: space-between;
            padding: 60px 50px;
            background: white;
            border-radius: 15px;
            margin: 40px 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .feature {
            text-align: center;
            flex: 1;
            padding: 0 20px;
        }
        
        .feature i {
            font-size: 36px;
            color: #e65100;
            margin-bottom: 15px;
        }
        
        .feature h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .feature p {
            color: #666;
        }
        
        .popular-dishes {
            padding: 60px 50px;
            text-align: center;
        }
        
        .section-title {
            font-size: 32px;
            margin-bottom: 40px;
            color: #333;
            position: relative;
            display: inline-block;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #e65100;
        }
        
        .dishes {
            display: flex;
            justify-content: space-between;
            gap: 25px;
        }
        
        .dish {
            flex: 1;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        
        .dish:hover {
            transform: translateY(-5px);
        }
        
        .dish img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .dish-content {
            padding: 20px;
        }
        
        .dish h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .dish p {
            color: #666;
            margin-bottom: 15px;
        }
        
        .dish .price {
            font-size: 20px;
            color: #e65100;
            font-weight: bold;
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
        
        @media (max-width: 900px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }
            
            .hero-content {
                padding-right: 0;
                margin-bottom: 40px;
            }
            
            header {
                padding: 15px 20px;
                flex-direction: column;
            }
            
            header nav {
                margin-top: 15px;
            }
            
            header nav a {
                margin: 0 10px;
            }
            
            .features, .dishes {
                flex-direction: column;
                gap: 30px;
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
    <header>
        <div class="logo">WhisperBite - Asian Culinary Mastery</div>
        <nav>
             <a href="index.php">Home</a>
            <a href="aboutus.php">About us</a>
            <a href="menu.php">Menu</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="cart.php">Cart 🛒</a>
            <a href="login.php">LogOut 👤</a>
        </nav>
    </header>
    
    <section class="hero">
        <div class="hero-content">
            <h2>Flavors That Speak in Silence</h2>
            <h1>Asian Culinary Mastery,<br>Delivered with Grace</h1>
            <p>Order now and let every bite tell a story of grace</p>
            <button><i class="fas fa-utensils"></i> Order Now</button>
        </div>
        <div class="hero-image">
            <!-- Placeholder for food image - replace with your actual image -->
            <img src="images\kimchi fried rice.jpg" alt="Kimchi Fried Rice">
        </div>
    </section>
    
    <section class="features">
        <div class="feature">
            <i class="fas fa-truck"></i>
            <h3>Fast Delivery</h3>
            <p>Fresh meals delivered to your door in under 30 minutes</p>
        </div>
        <div class="feature">
            <i class="fas fa-star"></i>
            <h3>Premium Quality</h3>
            <p>Only the finest ingredients from local markets</p>
        </div>
        <div class="feature">
            <i class="fas fa-utensils"></i>
            <h3>Authentic Recipes</h3>
            <p>Traditional recipes passed down for generations</p>
        </div>
    </section>
    
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>WhisperBite - Asian Culinary Mastery</h3>
                <p>Flavors That Speak in Silence</p>
                <p>Asian Culinary Mastery, Delivered with Grace</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="login.php">Home</a>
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
        function redirectToLogin() {
            window.location.href = 'login.php';
        }
        document.querySelector('.hero button').addEventListener('click', redirectToLogin);
    </script>
</body>
</html>