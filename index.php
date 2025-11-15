<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhisperBite - Asian Culinary Mastery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }

        body {
            background-color:  #f8f5f2;
            color: #333;
            line-height: 1.6;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background:  #f8f5f2;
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

        /* Hero */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('images/home.jpg') center/cover no-repeat;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            color: white;
            text-align: center;
            border-radius: 12px;
            overflow: hidden;
            margin: 20px 50px;
        }

        .hero .overlay {
            position: relative;
            z-index: 1;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 32px;
            margin-bottom: 20px;
            font-weight: normal;
            line-height: 1.4;
        }

        .hero button {
            background: #e65100;
            border: none;
            color: white;
            padding: 14px 36px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            transition: background 0.3s;
            margin-top: 20px;
        }

        .hero button:hover {
            background: #bf360c;
            transform: translateY(-2px);
        }

        /* Sections */
        section {
            padding: 60px 50px;
        }

        section h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: #333;
            position: relative;
            display: inline-block;
        }

        section h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #e65100;
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
            display: block;
        }

        .card h3 {
            margin: 12px 0 5px;
            font-size: 18px;
        }

        .card p {
            margin-bottom: 12px;
            font-weight: bold;
            color: #e65100;
            font-size: 16px;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.25);
        }

        /* Categories */
        .category {
            padding: 60px 50px;
            text-align: center;
        }

        .category h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: #333;
            position: relative;
            display: inline-block;
        }

        .category h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #e65100;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .category-item {
            background: wheat;
            color: black;
            border: none;
            padding: 30px 15px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
            font-weight: bold;
            position: relative;
        }

        .category-item:hover {
            background: #ffe0b2;
            transform: translateY(-5px);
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
            
            .hero {
                margin: 10px 20px;
                height: 60vh;
            }
            
            section {
                padding: 40px 20px;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            
            .footer-section {
                text-align: center;
                .category-buttons {
                    flex-direction: column;
                    align-items: center;
                }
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
            <a href="aboutus.php">About us</a>
            <a href="menu.php">Menu</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="cart.php">Cart 🛒</a>
            <a href="logout.php">LogOut 👤</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="overlay">  
            <h1>From dragon fire to temple calm — every dish is a journey, every bite a blessing.</h1>
            <button>🍜 Order Now</button>
        </div>
    </section>

    <!-- Recommended Section -->
    <section>
        <h2>Recommended For You</h2>
        <div class="grid">
            <div class="card" onclick="redirectToCuisine('nepali')">
                <img src="images\jhol momo.jpg" alt="Jhol Momo">
                <h3>Jhol Momo</h3>
                <p>NPR 320.00</p>
            </div>
            <div class="card" onclick="redirectToCuisine('korean')">
                <img src="images\korean fried chicken.jpg" alt="Korean Fried Chicken">
                <h3>Korean Fried Chicken</h3>
                <p>NPR 420.00</p>
            </div>
            <div class="card" onclick="redirectToCuisine('chinese')">
                <img src="images/mapo tofu.jpg" alt="Mapo Tofu">
                <h3>Mapo Tofu</h3>
                <p>NPR 480.00</p>
            </div>
            <div class="card" onclick="redirectToCuisine('japanese')">
                <img src="images/takoyaki.jpg" alt="Takoyaki">
                <h3>Takoyaki</h3>
                <p>NPR 300.00</p>
            </div>
        </div>
    </section>

    <!-- Trending Section -->
    <section>
        <h2>🔥 Trending Dishes</h2>
        <div class="grid">
            <div class="card" onclick="redirectToCuisine('chinese')">
                <img src="images/saliva chicken.jpg" alt="Saliva Chicken">
                <h3>Saliva Chicken</h3>
                <p>NPR 380.00</p>
            </div>
            <div class="card" onclick="redirectToCuisine('korean')">
                <img src="images/galbi.jpg" alt="Galbi">
                <h3>Galbi</h3>
                <p>NPR 850.00</p>
            </div>
            <div class="card" onclick="redirectToCuisine('japanese')">
                <img src="images/miso ramen.jpg" alt="Miso Ramen">
                <h3>Miso Ramen</h3>
                <p>NPR 500.00</p>
            </div>
            <div class="card" onclick="redirectToCuisine('nepali')">
                <img src="images/thukpa.jpg" alt="Thukpa">
                <h3>Thukpa</h3>
                <p>NPR 380.00</p>
            </div>
        </div>
    </section>

    <!-- Categories -->
        <section>
            <h2>Browse by Category</h2>
            <div class="category-grid">
            <button class="category-item" onclick="window.location.href='menu.php#nepali'">NP Nepali</button>
            <button class="category-item" onclick="window.location.href='menu.php#chinese'">CN Chinese</button>
            <button class="category-item" onclick="window.location.href='menu.php#japanese'">JP Japanese</button>
            <button class="category-item" onclick="window.location.href='menu.php#korean'">KR Korean</button>
            <button class="category-item" onclick="window.location.href='menu.php#drinks'">🥤 Drinks</button>
        </div>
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
           function redirectToMenu() {
            window.location.href = 'menu.php';
        }
        
        // Add event listener to the Order Now button
        document.querySelector('.hero button').addEventListener('click', redirectToMenu);
        function redirectToCuisine(cuisine) {
        window.location.href = 'menu.php#' + cuisine;
    }
    </script>
</html>