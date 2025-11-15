<?php
session_start();
require_once 'config.php';

if (!isset($_GET['order_id'])) {
    header("Location: menu.php");
    exit();
}

$order_id = $_GET['order_id'];
$order = [];

try {
    $stmt = $pdo->prepare("
        SELECT o.*, u.username 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        die("Order not found");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order - WhisperBite</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .tracking-container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .map-container {
            height: 400px;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid #e65100;
            margin-bottom: 20px;
        }
        #tracking-map {
            height: 100%;
            width: 100%;
        }
        .order-info {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status-timeline {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            position: relative;
        }
        .status-timeline::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #ddd;
            z-index: 1;
        }
        .status-step {
            text-align: center;
            position: relative;
            z-index: 2;
        }
        .status-dot {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ddd;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .status-step.active .status-dot {
            background: #e65100;
        }
        .status-step.completed .status-dot {
            background: #4CAF50;
        }
    </style>
</head>
<body>
    <!-- Include your header here -->
    
    <div class="tracking-container">
        <h1>Track Your Order #WB<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></h1>
        
        <div class="order-info">
            <h3>Order Status: <span style="color: #e65100;"><?php echo ucfirst($order['order_status']); ?></span></h3>
            
            <div class="status-timeline">
                <div class="status-step <?php echo in_array($order['order_status'], ['confirmed', 'preparing', 'on_the_way', 'delivered']) ? 'completed' : ''; ?> <?php echo $order['order_status'] == 'confirmed' ? 'active' : ''; ?>">
                    <div class="status-dot">✓</div>
                    <div>Confirmed</div>
                </div>
                <div class="status-step <?php echo in_array($order['order_status'], ['preparing', 'on_the_way', 'delivered']) ? 'completed' : ''; ?> <?php echo $order['order_status'] == 'preparing' ? 'active' : ''; ?>">
                    <div class="status-dot">👨‍🍳</div>
                    <div>Preparing</div>
                </div>
                <div class="status-step <?php echo in_array($order['order_status'], ['on_the_way', 'delivered']) ? 'completed' : ''; ?> <?php echo $order['order_status'] == 'on_the_way' ? 'active' : ''; ?>">
                    <div class="status-dot">🚗</div>
                    <div>On the Way</div>
                </div>
                <div class="status-step <?php echo $order['order_status'] == 'delivered' ? 'completed active' : ''; ?>">
                    <div class="status-dot">🎉</div>
                    <div>Delivered</div>
                </div>
            </div>
        </div>
        
        <div class="map-container">
            <div id="tracking-map"></div>
        </div>
        
        <div class="order-info">
            <h4>Delivery Information</h4>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
            <p><strong>Estimated Delivery:</strong> 30-45 minutes</p>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Restaurant location (fixed)
        const restaurantLat = 27.7172;
        const restaurantLng = 85.3240;
        
        // Delivery location from order
        const deliveryLat = <?php echo $order['delivery_lat'] ?: '27.7172'; ?>;
        const deliveryLng = <?php echo $order['delivery_lng'] ?: '85.3240'; ?>;
        
        // Initialize map
        const map = L.map('tracking-map').setView([restaurantLat, restaurantLng], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Add restaurant marker
        L.marker([restaurantLat, restaurantLng])
            .addTo(map)
            .bindPopup('WhisperBite Restaurant')
            .openPopup();
        
        // Add delivery location marker
        L.marker([deliveryLat, deliveryLng])
            .addTo(map)
            .bindPopup('Delivery Location');
        
        // Add line connecting restaurant to delivery location
        L.polyline([
            [restaurantLat, restaurantLng],
            [deliveryLat, deliveryLng]
        ], {color: 'red', weight: 3}).addTo(map);
        
        // Fit map to show both locations
        map.fitBounds([
            [restaurantLat, restaurantLng],
            [deliveryLat, deliveryLng]
        ]);
        
        // Simulate driver movement (for demo)
        function simulateDriverMovement() {
            // This would be replaced with real driver location updates
            console.log('Driver tracking would be implemented here');
        }
        
        simulateDriverMovement();
    </script>
</body>
</html>