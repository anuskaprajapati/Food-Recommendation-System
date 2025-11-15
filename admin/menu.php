<?php
require_once 'config.php';
requireAdmin();

// Handle menu item actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_item'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $image = $_POST['image'];
        
        $stmt = $pdo->prepare("INSERT INTO menu_items (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $category, $image]);
    }
    elseif (isset($_POST['update_item'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $category = $_POST['category'];
        $image = $_POST['image'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        $stmt = $pdo->prepare("UPDATE menu_items SET name=?, description=?, price=?, category=?, image=?, is_available=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $category, $image, $is_available, $id]);
    }
    elseif (isset($_POST['delete_item'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);
    }
    
    header("Location: menu.php");
    exit();
}

$menu_items = $pdo->query("SELECT * FROM menu_items ORDER BY category, name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - WhisperBite Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar { background: #343a40; color: white; height: 100vh; position: fixed; }
        .sidebar .nav-link { color: #adb5bd; padding: 15px 20px; border-left: 4px solid transparent; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: #495057; border-left-color: #e65100; }
        .main-content { margin-left: 250px; padding: 20px; }
        .item-image { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="p-3"><h4>WhisperBite Admin</h4><hr></div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
                    <a class="nav-link active" href="menu.php"><i class="fas fa-utensils"></i> Menu Items</a>
                    <a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a>
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <h1>Manage Menu Items</h1>
                
                <!-- Add New Item Form -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Menu Item</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="text" name="name" class="form-control" placeholder="Item Name" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="price" class="form-control" placeholder="Price" step="0.01" required>
                                </div>
                                <div class="col-md-3">
                                    <select name="category" class="form-control" required>
                                        <option value="">Select Category</option>
                                        <option value="nepali">Nepali</option>
                                        <option value="chinese">Chinese</option>
                                        <option value="japanese">Japanese</option>
                                        <option value="korean">Korean</option>
                                        <option value="drinks">Drinks</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" name="add_item" class="btn btn-primary w-100">Add Item</button>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-9">
                                    <input type="text" name="description" class="form-control" placeholder="Description">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="image" class="form-control" placeholder="Image URL">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Menu Items Table -->
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($menu_items as $item): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                                        </td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                                        <td>NPR <?php echo number_format($item['price'], 2); ?></td>
                                        <td><?php echo ucfirst($item['category']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $item['is_available'] ? 'success' : 'danger'; ?>">
                                                <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $item['id']; ?>">Edit</button>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" name="delete_item" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modals -->
    <?php foreach ($menu_items as $item): ?>
    <div class="modal fade" id="editModal<?php echo $item['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Menu Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($item['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control"><?php echo htmlspecialchars($item['description']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control" value="<?php echo $item['price']; ?>" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label>Category</label>
                            <select name="category" class="form-control" required>
                                <option value="nepali" <?php echo $item['category'] === 'nepali' ? 'selected' : ''; ?>>Nepali</option>
                                <option value="chinese" <?php echo $item['category'] === 'chinese' ? 'selected' : ''; ?>>Chinese</option>
                                <option value="japanese" <?php echo $item['category'] === 'japanese' ? 'selected' : ''; ?>>Japanese</option>
                                <option value="korean" <?php echo $item['category'] === 'korean' ? 'selected' : ''; ?>>Korean</option>
                                <option value="drinks" <?php echo $item['category'] === 'drinks' ? 'selected' : ''; ?>>Drinks</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Image URL</label>
                            <input type="text" name="image" class="form-control" value="<?php echo htmlspecialchars($item['image']); ?>">
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="is_available" class="form-check-input" id="available<?php echo $item['id']; ?>" <?php echo $item['is_available'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="available<?php echo $item['id']; ?>">Available</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_item" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>