<?php
require_once 'config.php';
requireAdmin();

// Get dashboard statistics
try {
    // Total orders
    $total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    
    // Pending orders
    $pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
    
    // Total revenue
    $total_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'delivered'")->fetchColumn();
    
    // Total users (excluding admins)
    $total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetchColumn();
    
    // Available menu items
    $menu_items = $pdo->query("SELECT COUNT(*) FROM menu_items WHERE is_available = 1")->fetchColumn();
    
    // Today's orders
    $today_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();
    
    // Today's revenue
    $today_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'delivered'")->fetchColumn();
    
    // Recent orders
    $recent_orders_stmt = $pdo->query("
        SELECT o.*, u.username 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC 
        LIMIT 6
    ");
    $recent_orders = $recent_orders_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Popular dishes
    $popular_dishes_stmt = $pdo->query("
        SELECT dish_name, COUNT(*) as order_count 
        FROM order_items 
        GROUP BY dish_name 
        ORDER BY order_count DESC 
        LIMIT 5
    ");
    $popular_dishes = $popular_dishes_stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error = "Error fetching dashboard data: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - WhisperBite Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-orange: #e65100;
            --dark-orange: #bf360c;
            --light-bg: #f8f5f2;
            --dark-text: #333;
            --light-text: #666;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        /* Admin Layout */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 280px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }
        
        .sidebar-header h2 {
            color: var(--primary-orange);
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            color: #bdc3c7;
            font-size: 14px;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .nav-item:hover {
            background: rgba(230, 81, 0, 0.1);
            color: white;
            border-left-color: var(--primary-orange);
        }
        
        .nav-item.active {
            background: var(--primary-orange);
            color: white;
            border-left-color: var(--primary-orange);
            box-shadow: 0 4px 15px rgba(230, 81, 0, 0.3);
        }
        
        .nav-icon {
            width: 20px;
            margin-right: 12px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        
        .admin-header {
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid var(--primary-orange);
        }
        
        .admin-header h1 {
            color: var(--dark-text);
            font-size: 2.2rem;
            font-weight: bold;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: var(--light-bg);
            padding: 12px 20px;
            border-radius: 10px;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid var(--primary-orange);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, transparent, rgba(230, 81, 0, 0.05));
            border-radius: 0 0 0 100px;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary-orange);
            opacity: 0.8;
        }
        
        .stat-number {
            font-size: 2.8rem;
            font-weight: bold;
            color: var(--primary-orange);
            margin-bottom: 5px;
            line-height: 1;
        }
        
        .stat-label {
            color: var(--light-text);
            font-size: 1rem;
            font-weight: 500;
        }
        
        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .quick-stat {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-top: 4px solid var(--primary-orange);
        }
        
        .quick-stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-orange);
            margin-bottom: 8px;
        }
        
        .quick-stat-label {
            color: var(--light-text);
            font-size: 0.9rem;
        }
        
        /* Dashboard Sections */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .dashboard-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }
        
        .card-header {
            border-bottom: 2px solid var(--light-bg);
            padding-bottom: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header h3 {
            color: var(--dark-text);
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Tables */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table th {
            background: var(--light-bg);
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid var(--primary-orange);
            color: var(--dark-text);
            font-weight: 600;
        }
        
        .admin-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-bg);
        }
        
        .admin-table tr:hover {
            background: var(--light-bg);
        }
        
        /* Status Badges */
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d1ecf1; color: #0c5460; }
        .status-preparing { background: #ffeaa7; color: #e17055; }
        .status-ready { background: #a29bfe; color: #2d3436; }
        .status-delivered { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: var(--primary-orange);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--dark-orange);
        }
        
        .btn-view {
            background: var(--primary-orange);
            color: white;
            padding: 6px 15px;
            border-radius: 6px;
            font-size: 0.85rem;
            text-decoration: none;
        }
        
        .btn-view:hover {
            background: var(--dark-orange);
        }
        
        /* Popular Items */
        .popular-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .popular-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--light-bg);
        }
        
        .popular-item:last-child {
            border-bottom: none;
        }
        
        .item-name {
            font-weight: 500;
            color: var(--dark-text);
        }
        
        .item-count {
            background: var(--primary-orange);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        /* Divider */
        .divider {
            height: 1px;
            background: var(--light-bg);
            margin: 15px 0;
            border: none;
        }
        
        /* Simple table design */
        .simple-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .simple-table th {
            text-align: left;
            padding: 12px 15px;
            border-bottom: 2px solid var(--primary-orange);
            color: var(--dark-text);
            font-weight: 600;
        }
        
        .simple-table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--light-bg);
        }
        
        .simple-table tr:last-child td {
            border-bottom: none;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .quick-stats {
                grid-template-columns: 1fr;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <h2>WhisperBite Admin</h2>
                <p>Restaurant Management System</p>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item active">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    Dashboard
                </a>
                <a href="manage-orders.php" class="nav-item">
                    <i class="fas fa-shopping-cart nav-icon"></i>
                    Manage Orders
                </a>
                <a href="manage-dishes.php" class="nav-item">
                    <i class="fas fa-utensils nav-icon"></i>
                    Manage Dishes
                </a>
                <a href="manage-users.php" class="nav-item">
                    <i class="fas fa-users nav-icon"></i>
                    Manage Users
                </a>
                <a href="settings.php" class="nav-item">
                    <i class="fas fa-cog nav-icon"></i>
                    Settings
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt nav-icon"></i>
                    Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            <div class="admin-header">
                <h1>Dashboard Overview</h1>
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <strong><?php echo $_SESSION['username']; ?></strong>
                        <div style="font-size: 0.9rem; color: var(--light-text);">Administrator</div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="quick-stats">
                <div class="quick-stat">
                    <div class="quick-stat-number"><?php echo $today_orders; ?></div>
                    <div class="quick-stat-label">Today's Orders</div>
                </div>
                <div class="quick-stat">
                    <div class="quick-stat-number">NPR <?php echo number_format($today_revenue, 2); ?></div>
                    <div class="quick-stat-label">Today's Revenue</div>
                </div>
                <div class="quick-stat">
                    <div class="quick-stat-number"><?php echo $pending_orders; ?></div>
                    <div class="quick-stat-label">Pending Orders</div>
                </div>
                <div class="quick-stat">
                    <div class="quick-stat-number"><?php echo $menu_items; ?></div>
                    <div class="quick-stat-label">Available Dishes</div>
                </div>
            </div>

            <!-- Main Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_orders; ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number"><?php echo $pending_orders; ?></div>
                    <div class="stat-label">Pending Orders</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-number">NPR <?php echo number_format($total_revenue, 2); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-label">Registered Customers</div>
                </div>
            </div>

            <!-- Charts and Popular Items -->
            <div class="dashboard-grid">
                <!-- Recent Orders -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-history"></i> Recent Orders</h3>
                        <a href="manage-orders.php" class="btn btn-primary">
                            <i class="fas fa-eye"></i> View All
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="simple-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_orders)): ?>
                                    <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><strong>#WB<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td><?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></td>
                                        <td>NPR <?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="order_details.php?order_id=<?php echo $order['id']; ?>" class="btn-view">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php if (!end($recent_orders)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <hr class="divider">
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center" style="color: var(--light-text); padding: 40px;">
                                            <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                            No orders found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                </div>
            </div>
        </div>
    </div>

<script>
            
            // Add order markers
            orders.forEach(order => {
                if (order.delivery_lat && order.delivery_lng) {
                    const marker = L.marker([order.delivery_lat, order.delivery_lng])
                        .addTo(adminMap)
                        .bindPopup(`
                            <b>Order #WB${String(order.id).padStart(6, '0')}</b><br>
                            Customer: ${order.username}<br>
                            Status: ${order.order_status}<br>
                            Amount: NPR ${order.total_amount}<br>
                            <a href="manage-orders.php?action=view&id=${order.id}" target="_blank">View Details</a>
                        `);
                    
                    // Color code based on status
                    if (order.order_status === 'on_the_way') {
                        marker.setIcon(L.icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34],
                            shadowSize: [41, 41]
                        }));
                    }
                }
            });

// Load orders every 30 seconds
loadActiveOrders();
setInterval(loadActiveOrders, 30000);
</script>
</body>
</html>