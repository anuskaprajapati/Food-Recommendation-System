<?php
session_start();
require_once 'config.php';

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';
$step = isset($_GET['step']) ? $_GET['step'] : 'email';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if($step == 'email') {
        $email = trim($_POST['email']);
        
        if(empty($email)) {
            $error = 'Please enter your email address.';
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            try {
                // Check if email exists
                $stmt = $pdo->prepare("SELECT id, username FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if($user) {
                    // Generate reset token (in a real app, you'd send an email)
                    $reset_token = bin2hex(random_bytes(32));
                    $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
                    
                    // Store token in database
                    $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?");
                    $stmt->execute([$reset_token, $expires_at, $email]);
                    
                    // In a real application, you would send an email here
                    // For demo purposes, we'll redirect with the token
                    $_SESSION['reset_email'] = $email;
                    header("Location: forget-password.php?step=reset&token=" . $reset_token);
                    exit();
                } else {
                    $error = 'No account found with this email address.';
                }
            } catch(PDOException $e) {
                $error = 'An error occurred. Please try again.';
            }
        }
    }
    elseif($step == 'reset') {
        $token = $_POST['token'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if(empty($password) || empty($confirm_password)) {
            $error = 'Please fill in all fields.';
        } elseif(strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } else {
            try {
                // Verify token
                $stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
                $stmt->execute([$token]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if($user) {
                    // Update password and clear reset token
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?");
                    $stmt->execute([$hashed_password, $token]);
                    
                    $success = 'Password reset successfully! You can now login with your new password.';
                    $step = 'success';
                } else {
                    $error = 'Invalid or expired reset token. Please try again.';
                }
            } catch(PDOException $e) {
                $error = 'An error occurred. Please try again.';
            }
        }
    }
}

// Get cart count for header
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
    <title>Forgot Password - WhisperBite</title>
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
        
        /* Forgot Password Section */
        .forgot-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            padding: 40px 20px;
        }
        
        .forgot-box {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .forgot-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .forgot-icon {
            font-size: 60px;
            color: #e65100;
            margin-bottom: 20px;
        }
        
        .forgot-title {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }
        
        .forgot-subtitle {
            color: #666;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #e65100;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: #e65100;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            font-weight: 600;
        }
        
        .btn:hover {
            background: #bf360c;
        }
        
        .btn-secondary {
            background: #f8f5f2;
            color: #333;
            border: 2px solid #ddd;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .login-link {
            text-align: center;
            margin-top: 30px;
            color: #666;
        }
        
        .login-link a {
            color: #e65100;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .alert-error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }
        
        .alert-success {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .step {
            display: flex;
            align-items: center;
            color: #666;
            font-size: 14px;
        }
        
        .step.active {
            color: #e65100;
            font-weight: bold;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }
        
        .step.active .step-number {
            background: #e65100;
            color: white;
        }
        
        .step-line {
            width: 40px;
            height: 2px;
            background: #e0e0e0;
            margin: 0 10px;
        }
        
        .success-icon {
            font-size: 80px;
            color: #4caf50;
            margin-bottom: 20px;
            text-align: center;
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
            
            .forgot-box {
                padding: 30px 20px;
                margin: 20px;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            
            .footer-section {
                text-align: center;
            }
        }
        
        @media (max-width: 480px) {
            .forgot-box {
                padding: 25px 15px;
            }
            
            .forgot-title {
                font-size: 28px;
            }
            
            .forgot-icon {
                font-size: 50px;
            }
            
            .step {
                font-size: 12px;
            }
            
            .step-line {
                width: 20px;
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
            <a href="login.php">LogIn 👤</a>
        </nav>
    </header>

    <!-- Forgot Password Section -->
    <section class="forgot-container">
        <div class="forgot-box">
            <div class="forgot-header">
                <div class="forgot-icon">
                    <i class="fas fa-key"></i>
                </div>
                <h1 class="forgot-title">Reset Password</h1>
                <p class="forgot-subtitle">Recover access to your WhisperBite account</p>
            </div>

            <?php if(!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step <?php echo $step == 'email' ? 'active' : ''; ?>">
                    <div class="step-number">1</div>
                    <span>Enter Email</span>
                </div>
                <div class="step-line"></div>
                <div class="step <?php echo $step == 'reset' ? 'active' : ''; ?>">
                    <div class="step-number">2</div>
                    <span>New Password</span>
                </div>
                <div class="step-line"></div>
                <div class="step <?php echo $step == 'success' ? 'active' : ''; ?>">
                    <div class="step-number">3</div>
                    <span>Complete</span>
                </div>
            </div>

            <?php if($step == 'email'): ?>
                <!-- Step 1: Email Input -->
                <form method="POST" action="forgot-password.php">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required placeholder="Enter your registered email">
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-paper-plane"></i> Send Reset Link
                    </button>
                </form>

            <?php elseif($step == 'reset'): ?>
                <!-- Step 2: Password Reset -->
                <form method="POST" action="forgot-password.php?step=reset">
                    <input type="hidden" name="token" value="<?php echo $_GET['token'] ?? ''; ?>">
                    
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password" class="form-control" 
                               required placeholder="Enter new password" minlength="6">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                               required placeholder="Confirm new password">
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-sync-alt"></i> Reset Password
                    </button>
                </form>

            <?php elseif($step == 'success'): ?>
                <!-- Step 3: Success Message -->
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div style="text-align: center;">
                    <h3 style="color: #4caf50; margin-bottom: 15px;">Password Reset Successful!</h3>
                    <p style="color: #666; margin-bottom: 25px;">Your password has been reset successfully. You can now login with your new password.</p>
                    <a href="login.php" class="btn">
                        <i class="fas fa-sign-in-alt"></i> Go to Login
                    </a>
                </div>
            <?php endif; ?>

            <div class="login-link">
                Remember your password? <a href="login.php">Back to Login</a>
            </div>

            <div style="margin-top: 30px; padding: 20px; background: #f8f5f2; border-radius: 8px;">
                <h4 style="color: #333; margin-bottom: 10px;"><i class="fas fa-info-circle"></i> Need Help?</h4>
                <p style="color: #666; font-size: 14px; margin-bottom: 0;">
                    If you're having trouble resetting your password, please contact our support team at 
                    <a href="mailto:support@whisperbite.com" style="color: #e65100;">support@whisperbite.com</a>
                </p>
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

    <script>
        // Password confirmation validation
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            if(password && confirmPassword) {
                function validatePassword() {
                    if (password.value !== confirmPassword.value) {
                        confirmPassword.setCustomValidity("Passwords don't match");
                    } else {
                        confirmPassword.setCustomValidity('');
                    }
                }
                
                password.addEventListener('change', validatePassword);
                confirmPassword.addEventListener('keyup', validatePassword);
            }
        });
    </script>
</body>
</html>