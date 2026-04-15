<?php
require_once '../includes/auth.php';
require_once '../includes/products.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$categories = getAllCategories();
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $category_id = intval($_POST['category_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $description = $_POST['description'] ?? '';
    $specifications = $_POST['specifications'] ?? '';
    $stock = intval($_POST['stock'] ?? 0);
    
    $filename = '';
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $file = $_FILES['image'];
        $filename = uniqid() . '_' . basename($file['name']);
        $target = '../assets/images/products/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            $message = 'Failed to upload image';
            $filename = '';
        }
    }
    
    if ($name && $category_id && $price && $description && !$message) {
        $conn = getDBConnection();
        $name = $conn->real_escape_string($name);
        $description = $conn->real_escape_string($description);
        $specifications = $conn->real_escape_string($specifications);
        
        $query = "INSERT INTO products (name, category_id, price, description, specifications, image, stock) 
                  VALUES ('$name', $category_id, $price, '$description', '$specifications', '$filename', $stock)";
        
        if ($conn->query($query) === TRUE) {
            $success = true;
            $message = 'Product added successfully!';
            header('Refresh: 2; url=products.php');
        } else {
            $message = 'Error adding product: ' . $conn->error;
        }
        $conn->close();
    } elseif (!$message) {
        $message = 'Please fill in all required fields';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - PhoneHub Admin</title>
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
        .sidebar a:hover {
            background-color: #FF9900;
        }
        .main-content {
            padding: 30px;
        }
        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            max-width: 600px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .form-container h1 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
        }
        .form-group textarea {
            resize: vertical;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #FF9900;
            color: white;
        }
        .btn-secondary {
            background-color: #666;
            color: white;
            margin-left: 10px;
        }
        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .image-preview {
            margin-top: 10px;
            max-width: 200px;
        }
        .image-preview img {
            width: 100%;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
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
            <div style="margin-bottom: 20px;">
                <a href="products.php" style="display: inline-block; padding: 10px 20px; background-color: #666; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">← Back to Products</a>
            </div>
            <div class="form-container">
                <h1>➕ Add New Product</h1>
                
                <?php if ($message): ?>
                    <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Product Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (৳) *</label>
                        <input type="number" id="price" name="price" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock Quantity *</label>
                        <input type="number" id="stock" name="stock" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="specifications">Specifications</label>
                        <textarea id="specifications" name="specifications" rows="4" placeholder="Enter specifications separated by commas (e.g., CPU: Snapdragon 8, RAM: 8GB, Storage: 128GB)"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Product Image</label>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this, 'preview')">
                        <div id="preview" class="image-preview"></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Product</button>
                    <a href="products.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Product Preview">';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
