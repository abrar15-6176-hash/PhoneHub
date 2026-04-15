<?php
require_once '../includes/auth.php';
require_once '../includes/products.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$productId = intval($_GET['id'] ?? 0);

if ($productId <= 0) {
    header('Location: products.php');
    exit();
}

$product = getProductById($productId);

if (!$product) {
    header('Location: products.php');
    exit();
}

$categories = getAllCategories();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $categoryId = intval($_POST['category_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $description = $_POST['description'] ?? '';
    $specifications = $_POST['specifications'] ?? '';

    if (empty($name) || $categoryId <= 0 || $price <= 0) {
        $error = 'Please fill in all required fields with valid values.';
    } else {
        $conn = getDBConnection();
        $name = $conn->real_escape_string($name);
        $description = $conn->real_escape_string($description);
        $specifications = $conn->real_escape_string($specifications);

        // Handle image upload
        $imageName = $product['image'];
        if (!empty($_FILES['image']['name'])) {
            $targetDir = '../assets/images/products/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $imageFile = $_FILES['image'];
            $imageName = time() . '_' . basename($imageFile['name']);
            $targetPath = $targetDir . $imageName;

            if (move_uploaded_file($imageFile['tmp_name'], $targetPath)) {
                // Delete old image if exists
                if ($product['image'] && file_exists($targetDir . $product['image'])) {
                    unlink($targetDir . $product['image']);
                }
            } else {
                $error = 'Failed to upload image.';
            }
        }

        if (empty($error)) {
            $query = "UPDATE products SET 
                      name = '$name', 
                      category_id = $categoryId, 
                      price = $price, 
                      stock = $stock, 
                      description = '$description', 
                      specifications = '$specifications', 
                      image = '$imageName' 
                      WHERE id = $productId";

            if ($conn->query($query) === TRUE) {
                $message = 'Product updated successfully!';
                $product = getProductById($productId);
            } else {
                $error = 'Failed to update product.';
            }
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - PhoneHub Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background-color: #232F3E;
            color: white;
            padding: 20px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 15px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #FF9900;
        }
        .main-content {
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .content-section {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            padding: 12px 24px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            display: inline-block;
            text-decoration: none;
            margin-right: 10px;
        }
        .btn-primary {
            background-color: #FF9900;
            color: white;
        }
        .btn-primary:hover {
            background-color: #e68900;
        }
        .btn-secondary {
            background-color: #666;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #555;
        }
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .back-button {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <a href="../index.php" style="text-decoration: none; color: white;">
                <h2>📊 PhoneHub Admin</h2>
            </a>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php" class="active">📦 Products</a></li>
                <li><a href="orders.php">📋 Orders</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="categories.php">🏷️ Categories</a></li>
                <li><a href="settings.php">⚙️ Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="back-button">
                <a href="products.php" class="btn btn-secondary">← Back to Products</a>
            </div>

            <div class="header">
                <h1>✏️ Edit Product</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="content-section">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Product Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (৳) *</label>
                        <input type="number" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock Quantity *</label>
                        <input type="number" id="stock" name="stock" value="<?php echo $product['stock']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="specifications">Specifications</label>
                        <textarea id="specifications" name="specifications"><?php echo htmlspecialchars($product['specifications'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Product Image</label>
                        <?php if ($product['image']): ?>
                            <p style="margin-bottom: 10px;">Current image:</p>
                            <img src="../assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="Product" style="width: 150px; height: 150px; object-fit: cover; border-radius: 4px; margin-bottom: 10px; display: block;">
                        <?php endif; ?>
                        <input type="file" id="image" name="image" accept="image/*">
                        <small>Leave empty to keep current image</small>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary">💾 Update Product</button>
                        <a href="products.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
