<?php
require_once 'config.php';
requireAdmin();

// Handle dish actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_dish'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        try {
            $stmt = $pdo->prepare("INSERT INTO menu_items (name, description, price, category, is_available) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $category, $is_available]);
            $success = "Dish added successfully!";
        } catch (PDOException $e) {
            $error = "Error adding dish: " . $e->getMessage();
        }
    }
    
    if (isset($_POST['delete_dish'])) {
        $id = $_POST['dish_id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Dish deleted successfully!";
        } catch (PDOException $e) {
            $error = "Error deleting dish: " . $e->getMessage();
        }
    }
}

// Fetch all dishes
try {
    $dishes_stmt = $pdo->query("SELECT * FROM menu_items ORDER BY id DESC");
    $dishes = $dishes_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching dishes: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Dishes - WhisperBite Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        
        /* Card styles */
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .card h2 {
            color: var(--dark-text);
            margin-bottom: 25px;
            font-size: 1.5rem;
            border-bottom: 2px solid var(--light-bg);
            padding-bottom: 15px;
        }
        
        /* Form styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-text);
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 3px rgba(230, 81, 0, 0.1);
        }
        
        textarea {
            height: 100px;
            resize: vertical;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .checkbox-group input {
            width: auto;
            transform: scale(1.2);
        }
        
        /* Grid layout */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        /* Buttons */
        .btn {
            padding: 12px 24px;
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
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-sm {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
        
        /* Table styles */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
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
        
        /* Status indicators */
        .available { color: #28a745; }
        .unavailable { color: #dc3545; }
        
        /* Alert messages */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-table {
                font-size: 0.9rem;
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
                <a href="dashboard.php" class="nav-item">
                    <i class="fas fa-tachometer-alt nav-icon"></i> Dashboard
                </a>
                <a href="manage-orders.php" class="nav-item">
                    <i class="fas fa-shopping-cart nav-icon"></i> Manage Orders
                </a>
                <a href="manage-dishes.php" class="nav-item active">
                    <i class="fas fa-utensils nav-icon"></i> Manage Dishes
                </a>
                <a href="manage-users.php" class="nav-item">
                    <i class="fas fa-users nav-icon"></i> Manage Users
                </a>
                <a href="settings.php" class="nav-item">
                    <i class="fas fa-cog nav-icon"></i> Settings
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt nav-icon"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <div class="admin-header">
                <h1>Manage Dishes</h1>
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

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add Dish Form -->
            <div class="card">
                <h2>Add New Dish</h2>
                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Dish Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="price">Price (NPR)</label>
                            <input type="number" id="price" name="price" step="0.01" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="category">Cuisine</label>
                            <select id="category" name="category" required>
                                <option value="nepali">Nepali</option>
                                <option value="chinese">Chinese</option>
                                <option value="japanese">Japanese</option>
                                <option value="korean">Korean</option>
                                <option value="drinks">Drinks</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="is_available" name="is_available" value="1" checked>
                                <label for="is_available">Available for ordering</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="add_dish" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Dish
                    </button>
                </form>
            </div>

            <!-- Dishes List -->
            <div class="card">
                <h2>All Dishes</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($dishes)): ?>
                            <?php foreach ($dishes as $dish): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($dish['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($dish['description']); ?></td>
                                <td>NPR <?php echo number_format($dish['price'], 2); ?></td>
                                <td><?php echo ucfirst($dish['category']); ?></td>
                                <td>
                                    <?php if ($dish['is_available']): ?>
                                        <span class="available"><i class="fas fa-check-circle"></i> Available</span>
                                    <?php else: ?>
                                        <span class="unavailable"><i class="fas fa-times-circle"></i> Unavailable</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this dish?');">
                                        <input type="hidden" name="dish_id" value="<?php echo $dish['id']; ?>">
                                        <button type="submit" name="delete_dish" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: var(--light-text);">
                                    <i class="fas fa-utensils fa-2x mb-2"></i><br>
                                    No dishes found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>