<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=checkout");
    exit();
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Initialize variables
$total_amount = 0;
$user_details = [];
$cart_items = [];

// Get user details
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_details = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Calculate total and get cart items from session (not database)
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        // Use the cart items directly from session
        $item['subtotal'] = $item['price'] * $item['quantity'];
        $total_amount += $item['subtotal'];
        $cart_items[] = $item;
    }
}

// Handle form submission
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $delivery_address = trim($_POST['delivery_address']);
    $payment_method = $_POST['payment_method'];
    
    // Get coordinates from map
    $delivery_lat = $_POST['delivery_lat'] ?? null;
    $delivery_lng = $_POST['delivery_lng'] ?? null;
    
    // Validation
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($delivery_address)) $errors[] = "Delivery address is required";
    if (empty($payment_method)) $errors[] = "Payment method is required";
    
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            
            // Insert order with coordinates and status
            $stmt = $pdo->prepare("
                INSERT INTO orders (user_id, total_amount, delivery_address, payment_method, phone, order_date, delivery_lat, delivery_lng, order_status) 
                VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, 'confirmed')
            ");
            $stmt->execute([$_SESSION['user_id'], $total_amount, $delivery_address, $payment_method, $phone, $delivery_lat, $delivery_lng]);
            $order_id = $pdo->lastInsertId();
            
            // Insert order items with menu_item_id instead of product_id
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, menu_item_id, quantity, price) 
                VALUES (?, ?, ?, ?)
            ");
            
            foreach ($cart_items as $item) {
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }
            
            // Clear cart
            unset($_SESSION['cart']);
            
            $pdo->commit();
            
            // Redirect to success page
            header("Location: order_success.php?order_id=" . $order_id);
            exit();
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Order failed: " . $e->getMessage();
        }
    }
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
    <title>Checkout - WhisperBite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Add Khalti Script -->
<script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>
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
        
        .checkout-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .checkout-title {
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }
        
        .checkout-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: #e65100;
        }
        
        .summary-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: #e65100;
            box-shadow: none;
        }
        
        .btn-primary {
            background: #e65100;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
        }
        
        .btn-primary:hover {
            background: #bf360c;
        }
        
        .btn-khalti {
            background: #5C2D91;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            color: white;
        }
        
        .btn-khalti:hover {
            background: #4a2473;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            font-weight: bold;
            font-size: 18px;
            padding: 15px 20px;
        }
        
        footer {
            background: #333;
            color: white;
            padding: 40px 50px;
            text-align: center;
            margin-top: 50px;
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
            
            .checkout-container {
                padding: 0 15px;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
            
            .footer-section {
                text-align: center;
            }
        }
         .map-container {
        height: 300px;
        margin-bottom: 20px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid #e0e0e0;
    }
    #delivery-map {
        height: 100%;
        width: 100%;
    }
    .map-help {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 10px;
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
            <a href="cart.php">Cart 🛒 <span id="cart-count" class="cart-count"><?php echo $total_items; ?></span></a>
            <a href="logout.php">LogOut 👤</a>
        </nav>
    </header>
    
    <div class="checkout-container">
        <h1 class="checkout-title">Checkout</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error_msg): ?>
                        <li><?php echo $error_msg; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <form method="POST" id="checkout-form">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Delivery Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ($user_details['username'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ($user_details['email'] ?? ''); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                            </div>
                            
                            <div class="form-group">
    <label for="delivery_address" class="form-label">Delivery Address *</label>
   
    <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" required 
              placeholder="Enter your complete delivery address"><?php echo isset($_POST['delivery_address']) ? htmlspecialchars($_POST['delivery_address']) : ''; ?></textarea>
    <input type="hidden" id="delivery_lat" name="delivery_lat">
    <input type="hidden" id="delivery_lng" name="delivery_lng">
</div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Payment Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                                    <label class="form-check-label" for="cod">
                                        Cash on Delivery
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="khalti" value="khalti">
                                    <label class="form-check-label" for="khalti">
                                        Pay with Khalti
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                                    <label class="form-check-label" for="card">
                                        Credit/Debit Card
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Card details (hidden by default) -->
                            <div id="card-details" style="display: none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="card_number" class="form-label">Card Number</label>
                                            <input type="text" class="form-control" id="card_number" name="card_number" placeholder="1234 5678 9012 3456">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="expiry" class="form-label">Expiry Date</label>
                                            <input type="text" class="form-control" id="expiry" name="expiry" placeholder="MM/YY">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="cvv" class="form-label">CVV</label>
                                            <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                  <button type="button" id="place-order-btn" class="btn btn-primary btn-lg w-100">Place Order</button>
            </div>
            
            <div class="col-md-4">
                <div class="summary-card">
                    <h5>Order Summary</h5>
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <small>Qty: <?php echo $item['quantity']; ?></small>
                            </div>
                            <span>NPR <?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong>NPR <?php echo number_format($total_amount, 2); ?></strong>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="cart.php" class="btn btn-outline-secondary w-100">Back to Cart</a>
                </div>
            </div>
        </div>
    </div>
    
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
// Khalti simulation since test keys are not working
function showKhaltiModal() {
    const modal = `
        <div id="khalti-modal" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; display:flex; justify-content:center; align-items:center;">
            <div style="background:white; padding:30px; border-radius:10px; width:90%; max-width:400px; text-align:center;">
                <h3 style="color:#5C2D91; margin-bottom:20px;">KHALTI PAYMENT</h3>
                <div style="margin-bottom:15px;">
                    <input type="tel" id="khalti-mobile" placeholder="Mobile Number" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:6px; margin-bottom:10px;" value="9800000002">
                    <input type="password" id="khalti-mpin" placeholder="Khalti MPIN" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:6px;" value="1111">
                </div>
                <div style="margin:20px 0; font-weight:bold;">
                    Amount: NPR <?php echo number_format($total_amount, 2); ?>
                </div>
                <button onclick="processKhaltiPayment()" style="background:#5C2D91; color:white; border:none; padding:12px 30px; border-radius:6px; width:100%; font-weight:bold; cursor:pointer; margin-bottom:10px;">
                    PAY Rs. <?php echo number_format($total_amount, 2); ?>/-
                </button>
                <button onclick="closeKhaltiModal()" style="background:#ccc; color:#333; border:none; padding:12px 30px; border-radius:6px; width:100%; cursor:pointer;">
                    Cancel
                </button>
                <div style="margin-top:15px; font-size:12px; color:#666;">
                    <a href="#" style="color:#5C2D91; text-decoration:none;">Forgot your Khalti PIN?</a><br>
                    <a href="#" style="color:#5C2D91; text-decoration:none;">SET KHALTI PIN</a>
                </div>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modal);
}

function processKhaltiPayment() {
    const mobile = document.getElementById('khalti-mobile').value;
    const mpin = document.getElementById('khalti-mpin').value;
    
    if (!mobile || !mpin) {
        alert('Please enter mobile number and MPIN');
        return;
    }
    
    if (mobile === '9800000002' && mpin === '1111') {
        // Show processing state
        const btn = document.getElementById('place-order-btn');
        btn.innerHTML = 'Processing Payment...';
        btn.disabled = true;
        
        // Simulate successful payment after 2 seconds
        setTimeout(() => {
            const payload = {
                token: 'simulated_token_' + Date.now(),
                amount: <?php echo $total_amount * 100; ?>
            };
            verifyPayment(payload);
            closeKhaltiModal();
        }, 2000);
    } else {
        alert('Use test credentials: Mobile: 9800000002, MPIN: 1111');
    }
}

function closeKhaltiModal() {
    const modal = document.getElementById('khalti-modal');
    if (modal) modal.remove();
}

// Show/hide card details based on payment method
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const cardDetails = document.getElementById('card-details');
        if (this.value === 'card') {
            cardDetails.style.display = 'block';
        } else {
            cardDetails.style.display = 'none';
        }
    });
});

// Place order button handler
document.getElementById('place-order-btn').addEventListener('click', function() {
    // Validate form first
    const form = document.getElementById('checkout-form');
    const formData = new FormData(form);
    
    // Basic validation
    const name = formData.get('name');
    const email = formData.get('email');
    const phone = formData.get('phone');
    const address = formData.get('delivery_address');
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    
    if (!name || !email || !phone || !address) {
        alert('Please fill in all required fields before placing your order.');
        return;
    }
    
    if (paymentMethod === 'khalti') {
        // Show our Khalti simulation modal
        showKhaltiModal();
    } else {
        // For COD and Card payments, submit the form normally
        form.submit();
    }
});

// Verify payment with server
function verifyPayment(payload) {
    const form = document.getElementById('checkout-form');
    const formData = new FormData(form);
    
    // Add Khalti payment data
    formData.append('khalti_token', payload.token);
    formData.append('khalti_amount', payload.amount);
    
    // Submit to Khalti processor
    fetch('process_khalti_payment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'order_success.php?order_id=' + data.order_id;
        } else {
            alert('Payment verification failed: ' + data.message);
            // Reset button
            const btn = document.getElementById('place-order-btn');
            btn.innerHTML = 'Place Order';
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Payment verification error. Please contact support.');
        // Reset button
        const btn = document.getElementById('place-order-btn');
        btn.innerHTML = 'Place Order';
        btn.disabled = false;
    });
}
</script>
</body>
</html>