<?php
session_start();

// Check if user confirmed logout
if (isset($_POST['confirm_logout'])) {
    // Unset all session variables
    $_SESSION = array();

    // If it's desired to kill the session, also delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Destroy the session
    session_destroy();

    // Redirect to login page with logout message
    header("Location: login.php?message=logout_success");
    exit();
}

// If user cancelled logout, redirect back to home
if (isset($_POST['cancel_logout'])) {
    header("Location: index.php");
    exit();
}

// If user accesses directly via GET, show confirmation page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - WhisperBite</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .logout-container {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        
        .logout-icon {
            font-size: 80px;
            color: #e65100;
            margin-bottom: 25px;
        }
        
        .logout-title {
            font-size: 32px;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .logout-message {
            color: #666;
            margin-bottom: 35px;
            font-size: 18px;
            line-height: 1.8;
        }
        
        .button-group {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        
        .btn {
            padding: 15px 35px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            min-width: 160px;
            justify-content: center;
        }
        
        .btn-confirm {
            background: #e65100;
            color: white;
        }
        
        .btn-confirm:hover {
            background: #bf360c;
            transform: translateY(-2px);
        }
        
        .btn-cancel {
            background: #f8f5f2;
            color: #333;
            border: 2px solid #ddd;
        }
        
        .btn-cancel:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }
        
        .user-info {
            background: #f8f5f2;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #e65100;
        }
        
        .user-info p {
            margin: 8px 0;
            color: #666;
            font-size: 16px;
        }
        
        .user-info strong {
            color: #333;
        }
        
        .not-logged-in {
            background: #fff3e0;
            padding: 25px;
            border-radius: 10px;
            margin-top: 20px;
            border: 1px solid #ff9800;
        }
        
        .not-logged-in a {
            color: #e65100;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
            display: inline-block;
            padding: 10px 20px;
            background: white;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .not-logged-in a:hover {
            background: #e65100;
            color: white;
        }
        
        @media (max-width: 480px) {
            .logout-container {
                padding: 30px 20px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                padding: 12px 25px;
            }
            
            .logout-icon {
                font-size: 60px;
            }
            
            .logout-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        
        <h1 class="logout-title">Logout Confirmation</h1>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="user-info">
                <p><strong>Currently logged in as:</strong></p>
                <p style="font-size: 18px; color: #e65100; margin: 10px 0;"><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email'] ?? 'N/A'); ?></p>
                <p><strong>Member since:</strong> <?php echo isset($_SESSION['join_date']) ? date('F Y', strtotime($_SESSION['join_date'])) : 'Recently'; ?></p>
            </div>
            
            <p class="logout-message">
                Are you sure you want to logout from your WhisperBite account?<br>
                You'll need to login again to access your cart, wishlist, and personalized features.
            </p>
            
            <form method="POST" class="button-group">
                <button type="submit" name="confirm_logout" class="btn btn-confirm">
                    <i class="fas fa-sign-out-alt"></i> Yes, Logout
                </button>
                <button type="submit" name="cancel_logout" class="btn btn-cancel">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </form>
            
        <?php else: ?>
            <div class="not-logged-in">
                <i class="fas fa-info-circle" style="font-size: 48px; color: #ff9800; margin-bottom: 15px;"></i>
                <p style="font-size: 18px; color: #666; margin-bottom: 15px;">You are not currently logged in.</p>
                <p style="color: #666; margin-bottom: 20px;">Please login to access your account features.</p>
                <a href="login.php">
                    <i class="fas fa-sign-in-alt"></i> Go to Login Page
                </a>
            </div>
            
            <div class="button-group" style="margin-top: 25px;">
                <a href="index.php" class="btn btn-cancel">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>