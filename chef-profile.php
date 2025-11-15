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

// Chefs data
$chefs = [
    [
        'id' => 'li-wei',
        'name' => 'Chef Li Wei',
        'title' => 'Master Chef & Culinary Director',
        'specialty' => 'Chinese & Asian Fusion',
        'experience' => '15+ years',
        'image' => 'images/chefs/chef-li-wei.jpg',
        'bio' => 'Born and raised in Beijing, Chef Li Wei brings over 15 years of culinary expertise in traditional and modern Asian cuisine. Trained in the finest kitchens of Shanghai and Tokyo, Chef Li Wei has mastered the art of balancing authentic flavors with contemporary presentation. His signature dishes reflect a deep understanding of Chinese culinary heritage while embracing innovative techniques.',
        'quote' => '"Cooking is the language of the soul - let every bite whisper stories of ancient traditions."',
        'expertise' => ['Sichuan Cuisine', 'Peking Duck', 'Dim Sum', 'Wok Cooking', 'Tea Pairing'],
        'achievements' => ['Michelin Star 2022', 'Asian Chef of the Year 2021', 'Golden Wok Award 2020'],
        'story' => 'Chef Li Wei began his culinary journey at age 15, apprenticing under renowned Master Chef Zhang in Beijing. After mastering traditional techniques, he traveled throughout Asia to study regional variations before bringing his expertise to WhisperBite.',
        'signature_dishes' => ['Dragon Phoenix Lobster', 'Sichuan Mapo Tofu', 'Peking Duck with Golden Skin']
    ],
    [
        'id' => 'tanaka',
        'name' => 'Chef Tanaka',
        'title' => 'Sushi Master',
        'specialty' => 'Japanese & Sushi',
        'experience' => '12+ years',
        'image' => 'images/chefs/chef-tanaka.jpg',
        'bio' => 'Hailing from Osaka, Chef Tanaka mastered the art of sushi under renowned masters in Tokyo. His precision and dedication to traditional techniques are unmatched. With an unwavering commitment to quality, Chef Tanaka personally selects every piece of fish and grain of rice that enters his kitchen.',
        'quote' => '"In sushi, every grain of rice tells a story of patience and perfection."',
        'expertise' => ['Edomae Sushi', 'Kaiseki', 'Ramen Artistry', 'Tempura', 'Sashimi Preparation'],
        'achievements' => ['Sushi Master Award 2023', 'Japanese Culinary Excellence 2022', 'Tokyo Food Festival Gold 2021'],
        'story' => 'Trained in the rigorous traditions of Tokyo\'s Tsukiji market, Chef Tanaka brings authentic Edomae sushi techniques to WhisperBite. His philosophy centers on respecting ingredients and honoring seasonal changes.',
        'signature_dishes' => ['Omakase Sushi Experience', 'Black Cod Misozuke', 'Tokyo-style Ramen']
    ],
    [
        'id' => 'mingma',
        'name' => 'Chef Mingma Sherpa',
        'title' => 'Nepali Cuisine Specialist',
        'specialty' => 'Himalayan & Nepali',
        'experience' => '10+ years',
        'image' => 'images/chefs/chef-mingma.jpg',
        'bio' => 'Born in the Himalayas, Chef Mingma brings authentic Nepali flavors passed down through generations. His dishes reflect the rich cultural heritage of Nepal while incorporating modern culinary techniques. Chef Mingma is passionate about preserving traditional Himalayan recipes while making them accessible to global audiences.',
        'quote' => '"Our food carries the warmth of Himalayan hospitality and ancient mountain wisdom."',
        'expertise' => ['Momo Crafting', 'Thakali Cuisine', 'Himalayan Spices', 'Traditional Pickles', 'Mountain Herbs'],
        'achievements' => ['Nepali Chef of the Year 2023', 'Himalayan Culinary Award 2022', 'Sustainable Cooking Award 2021'],
        'story' => 'Growing up in a small village near Everest, Chef Mingma learned cooking from his grandmother. He later trained in Kathmandu before bringing the authentic taste of Nepal to WhisperBite.',
        'signature_dishes' => ['Himalayan Lamb Momos', 'Thakali Thali Set', 'Yak Cheese Appetizers']
    ],
    [
        'id' => 'jimin',
        'name' => 'Chef Park Jimin',
        'title' => 'Korean BBQ Master',
        'specialty' => 'Korean & BBQ',
        'experience' => '8+ years',
        'image' => 'images/chefs/chef-jimin.jpg',
        'bio' => 'From Seoul, Chef Park Jimin specializes in the vibrant and bold flavors of Korean cuisine. His BBQ techniques and kimchi recipes are legendary. Chef Park combines traditional Korean cooking with modern presentation, creating dishes that are both authentic and innovative.',
        'quote' => '"Korean food is about balance - the harmony of spicy, sweet, sour, and savory."',
        'expertise' => ['Korean BBQ', 'Kimchi Fermentation', 'Bibimbap', 'Street Food', 'Banchan Preparation'],
        'achievements' => ['Korean Culinary Star 2023', 'BBQ Master 2022', 'Seoul Food Festival Winner 2021'],
        'story' => 'Trained in Seoul\'s bustling food markets, Chef Park brings the energy and flavor of Korean street food to WhisperBite. His family has been in the restaurant business for three generations.',
        'signature_dishes' => ['Galbi BBQ Platter', 'Army Stew (Budae Jjigae)', 'Royal Bibimbap']
    ]
];

// Get the requested chef
$chef_id = $_GET['chef'] ?? '';
$current_chef = null;

foreach($chefs as $chef) {
    if($chef['id'] === $chef_id) {
        $current_chef = $chef;
        break;
    }
}

// If chef not found, redirect to chefs page
if(!$current_chef) {
    header('Location: chef-profile.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_chef['name']; ?> - WhisperBite</title>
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
        
        /* Chef Profile Section */
        .chef-profile {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            margin-bottom: 30px;
            color: #e65100;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .back-button:hover {
            color: #bf360c;
        }
        
        .back-button i {
            margin-right: 8px;
        }
        
        .profile-container {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .chef-image-section {
            flex: 1;
            min-width: 300px;
            position: relative;
        }
        
        .chef-main-image {
            width: 100%;
            height: 400px;
            background: linear-gradient(45deg, #e65100, #ff9800);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 120px;
        }
        
        .chef-main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .chef-info-section {
            flex: 2;
            min-width: 300px;
            padding: 40px;
        }
        
        .chef-name {
            font-size: 36px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .chef-title {
            color: #e65100;
            font-weight: bold;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .chef-specialty {
            color: #666;
            margin-bottom: 20px;
            font-size: 16px;
        }
        
        .chef-bio {
            color: #555;
            margin-bottom: 25px;
            line-height: 1.8;
            text-align: justify;
        }
        
        .chef-quote {
            background: #f8f5f2;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #e65100;
            font-style: italic;
            color: #666;
            margin-bottom: 30px;
            font-size: 18px;
        }
        
        .detail-section {
            margin-bottom: 30px;
        }
        
        .detail-section h3 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #333;
            position: relative;
            padding-bottom: 8px;
        }
        
        .detail-section h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: #e65100;
        }
        
        .expertise-list, .achievements-list, .dishes-list {
            list-style: none;
        }
        
        .expertise-list li, .achievements-list li, .dishes-list li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }
        
        .expertise-list li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #e65100;
            font-weight: bold;
        }
        
        .achievements-list li:before {
            content: '🏆';
            position: absolute;
            left: 0;
        }
        
        .dishes-list li:before {
            content: '🍽️';
            position: absolute;
            left: 0;
        }
        
        .chef-story {
            background: #f8f5f2;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        /* Individual Chef Colors */
        .chef-profile[data-chef="li-wei"] .chef-main-image {
            background: linear-gradient(45deg, #e65100, #ff6b35);
        }
        
        .chef-profile[data-chef="tanaka"] .chef-main-image {
            background: linear-gradient(45deg, #4CAF50, #8BC34A);
        }
        
        .chef-profile[data-chef="mingma"] .chef-main-image {
            background: linear-gradient(45deg, #9C27B0, #E91E63);
        }
        
        .chef-profile[data-chef="jimin"] .chef-main-image {
            background: linear-gradient(45deg, #2196F3, #03A9F4);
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
            
            .chef-profile {
                padding: 0 15px;
            }
            
            .profile-container {
                flex-direction: column;
            }
            
            .chef-info-section {
                padding: 25px;
            }
            
            .chef-name {
                font-size: 28px;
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
                <a href="logout.php">LogOut 👤</a>
            <?php else: ?>
                <a href="login.php">LogIn 👤</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Chef Profile Section -->
    <section class="chef-profile" data-chef="<?php echo $current_chef['id']; ?>">
        <a href="aboutus.php" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to About Us
        </a>
        
        <div class="profile-container">
            <div class="chef-image-section">
                <div class="chef-main-image">
                    <?php if(file_exists($current_chef['image'])): ?>
                        <img src="<?php echo $current_chef['image']; ?>" alt="<?php echo $current_chef['name']; ?>">
                    <?php else: ?>
                        👨‍🍳
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="chef-info-section">
                <h1 class="chef-name"><?php echo $current_chef['name']; ?></h1>
                <div class="chef-title"><?php echo $current_chef['title']; ?></div>
                <div class="chef-specialty">Specialty: <?php echo $current_chef['specialty']; ?></div>
                <div class="chef-specialty">Experience: <?php echo $current_chef['experience']; ?></div>
                
                <p class="chef-bio"><?php echo $current_chef['bio']; ?></p>
                
                <div class="chef-quote">
                    "<?php echo $current_chef['quote']; ?>"
                </div>
                
                <div class="detail-section">
                    <h3>Culinary Expertise</h3>
                    <ul class="expertise-list">
                        <?php foreach($current_chef['expertise'] as $skill): ?>
                            <li><?php echo $skill; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="detail-section">
                    <h3>Signature Dishes</h3>
                    <ul class="dishes-list">
                        <?php foreach($current_chef['signature_dishes'] as $dish): ?>
                            <li><?php echo $dish; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="detail-section">
                    <h3>Achievements & Awards</h3>
                    <ul class="achievements-list">
                        <?php foreach($current_chef['achievements'] as $achievement): ?>
                            <li><?php echo $achievement; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="chef-story">
                    <h3>Chef's Story</h3>
                    <p><?php echo $current_chef['story']; ?></p>
                </div>
            </div>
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
</body>
</html>