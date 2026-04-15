<?php
require_once '../includes/auth.php';
require_once '../includes/products.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$message = '';
$error = '';
$categories = getAllCategories();

// Handle add/edit category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $categoryId = intval($_POST['category_id'] ?? 0);
    
    if (empty($name)) {
        $error = 'Category name is required.';
    } else {
        $conn = getDBConnection();
        $name = $conn->real_escape_string($name);
        $description = $conn->real_escape_string($description);
        
        // Handle image upload
        $imageName = '';
        if (!empty($_FILES['image']['name'])) {
            $targetDir = '../assets/images/categories/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            
            $imageFile = $_FILES['image'];
            $imageName = time() . '_' . basename($imageFile['name']);
            $targetPath = $targetDir . $imageName;
            
            if (move_uploaded_file($imageFile['tmp_name'], $targetPath)) {
                // Delete old image if exists
                if ($categoryId > 0) {
                    $oldCat = $conn->query("SELECT * FROM categories WHERE id = $categoryId");
                    if ($oldCat && $oldCat->num_rows > 0) {
                        $oldData = $oldCat->fetch_assoc();
                        if (!empty($oldData['image']) && file_exists($targetDir . $oldData['image'])) {
                            unlink($targetDir . $oldData['image']);
                        }
                    }
                }
            } else {
                $error = 'Failed to upload image.';
            }
        }
        
        if (empty($error)) {
            if ($categoryId > 0) {
                // Update
                $imageSet = !empty($imageName) ? ", image = '$imageName'" : '';
                $query = "UPDATE categories SET name = '$name', description = '$description' $imageSet WHERE id = $categoryId";
                $message = 'Category updated successfully!';
            } else {
                // Insert
                $imageVal = !empty($imageName) ? "'$imageName'" : "NULL";
                $query = "INSERT INTO categories (name, description, image) VALUES ('$name', '$description', $imageVal)";
                $message = 'Category added successfully!';
            }
            
            if ($conn->query($query) === TRUE) {
                $categories = getAllCategories();
                $_POST = [];
            } else {
                $error = 'Database error: ' . $conn->error;
            }
        }
        $conn->close();
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $catId = intval($_GET['delete']);
    $conn = getDBConnection();
    
    // Get category info
    $cat = $conn->query("SELECT * FROM categories WHERE id = $catId");
    if ($cat && $cat->num_rows > 0) {
        $catData = $cat->fetch_assoc();
        if (!empty($catData['image'])) {
            $imagePath = '../assets/images/categories/' . $catData['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
    }
    
    if ($conn->query("DELETE FROM categories WHERE id = $catId") === TRUE) {
        header('Location: categories.php');
        exit();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - PhoneHub Admin</title>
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
            margin-bottom: 30px;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .content-section {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f0f0f0;
            padding: 15px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        .category-card {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #ddd;
            display: flex;
            flex-direction: column;
        }
        .category-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 15px;
            background-color: #e9ecef;
        }
        .btn {
            padding: 10px 15px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
            font-size: 13px;
        }
        .btn-primary {
            background-color: #FF9900;
            color: white;
        }
        .btn-info {
            background-color: #146EB4;
            color: white;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
        }
        textarea {
            resize: vertical;
            min-height: 60px;
        }
        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }
        @media (max-width: 768px) {
            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }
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
                <li><a href="products.php">📦 Products</a></li>
                <li><a href="orders.php">📋 Orders</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="categories.php" class="active">🏷️ Categories</a></li>
                <li><a href="settings.php">⚙️ Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div style="margin-bottom: 20px;">
                <a href="index.php" style="display: inline-block; padding: 10px 20px; background-color: #666; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">← Back to Dashboard</a>
            </div>
            <div class="header">
                <h1>🏷️ Categories Management</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div class="content-section">
                <h2>Add New Category</h2>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Category Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="image">Category Logo/Image</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>
                    <input type="hidden" name="category_id" value="<?php echo htmlspecialchars($_POST['category_id'] ?? 0); ?>">
                    <button type="submit" class="btn btn-primary">💾 Save Category</button>
                    <button type="reset" class="btn" style="background-color: #666; color: white;">Clear Form</button>
                </form>
            </div>

            <div class="content-section">
                <h2>All Categories</h2>
                <div class="category-grid">
                    <?php foreach ($categories as $category): ?>
                        <div class="category-card">
                            <?php if (!empty($category['image'])): ?>
                                <img src="../assets/images/categories/<?php echo htmlspecialchars($category['image']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>" class="category-image">
                            <?php else: ?>
                                <div class="category-image" style="display: flex; align-items: center; justify-content: center; font-size: 50px;">📦</div>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                            <p style="color: #666; font-size: 14px; flex-grow: 1;"><?php echo htmlspecialchars($category['description'] ?? ''); ?></p>
                            <div style="margin-top: 15px;">
                                <button onclick="editCategory(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars(addslashes($category['name'])); ?>', '<?php echo htmlspecialchars(addslashes($category['description'] ?? '')); ?>')" class="btn btn-info">Edit</button>
                                <a href="categories.php?delete=<?php echo $category['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this category?');">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function editCategory(id, name, description) {
            document.getElementById('name').value = name;
            document.getElementById('description').value = description;
            document.querySelector('input[name="category_id"]').value = id;
            document.querySelector('.content-section h2').textContent = 'Edit Category';
            window.scrollTo(0, document.querySelector('.content-section').offsetTop - 100);
        }
    </script>
</body>
</html>
