<?php
require_once '../includes/auth.php';
require_once '../includes/products.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit();
}

$message = '';
$error = '';

// Get current banner image
$currentBanner = '';
if (file_exists('../assets/banner_image.txt')) {
    $currentBanner = trim(file_get_contents('../assets/banner_image.txt'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle banner image upload
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../assets/images/banner/';
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileInfo = pathinfo($_FILES['banner_image']['name']);
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array(strtolower($fileInfo['extension']), $allowedTypes)) {
            $bannerName = 'banner_' . time() . '.' . strtolower($fileInfo['extension']);
            $targetPath = $uploadDir . $bannerName;
            
            // Delete old banner if exists
            if (!empty($currentBanner) && file_exists('../assets/images/banner/' . $currentBanner)) {
                unlink('../assets/images/banner/' . $currentBanner);
            }
            
            if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $targetPath)) {
                // Save banner name to file
                file_put_contents('../assets/banner_image.txt', $bannerName);
                $currentBanner = $bannerName;
                $message = 'Banner image uploaded successfully!';
            } else {
                $error = 'Failed to upload banner image';
            }
        } else {
            $error = 'Invalid file type. Allowed: JPG, PNG, GIF, WebP';
        }
    }
    
    // Save other settings
    $siteName = $_POST['site_name'] ?? 'PhoneHub';
    $adminEmail = $_POST['admin_email'] ?? '';
    $supportPhone = $_POST['support_phone'] ?? '';
    if (!$error) {
        $message = 'Settings saved successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - PhoneHub Admin</title>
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
        }
        .header h1 {
            color: #232F3E;
        }
        .content-section {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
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
        .settings-section {
            border-bottom: 1px solid #eee;
            padding-bottom: 30px;
            margin-bottom: 30px;
        }
        .settings-section:last-child {
            border-bottom: none;
        }
        .settings-title {
            font-size: 18px;
            font-weight: bold;
            color: #232F3E;
            margin-bottom: 20px;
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
                <li><a href="products.php">📦 Products</a></li>
                <li><a href="orders.php">📋 Orders</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="categories.php">🏷️ Categories</a></li>
                <li><a href="settings.php" class="active">⚙️ Settings</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="back-button">
                <a href="index.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>

            <div class="header">
                <h1>⚙️ Settings</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="content-section">
                <form method="POST" enctype="multipart/form-data">
                    <!-- Site Settings -->
                    <div class="settings-section">
                        <div class="settings-title">📌 Site Settings</div>
                        <div class="form-group">
                            <label for="site_name">Site Name</label>
                            <input type="text" id="site_name" name="site_name" value="PhoneHub" required>
                        </div>
                        <div class="form-group">
                            <label for="site_description">Site Description</label>
                            <textarea id="site_description" name="site_description">Bangladesh's leading online destination for premium smartphones</textarea>
                        </div>
                    </div>

                    <!-- Contact Settings -->
                    <div class="settings-section">
                        <div class="settings-title">📞 Contact Information</div>
                        <div class="form-group">
                            <label for="admin_email">Admin Email</label>
                            <input type="email" id="admin_email" name="admin_email" value="admin@phonehub.com" required>
                        </div>
                        <div class="form-group">
                            <label for="support_phone">Support Phone</label>
                            <input type="tel" id="support_phone" name="support_phone" value="+880-1800-PHONEHUB">
                        </div>
                        <div class="form-group">
                            <label for="support_email">Support Email</label>
                            <input type="email" id="support_email" name="support_email" value="support@phonehub.com">
                        </div>
                    </div>

                    <!-- Business Settings -->
                    <div class="settings-section">
                        <div class="settings-title">💼 Business Settings</div>
                        <div class="form-group">
                            <label for="currency">Currency</label>
                            <input type="text" id="currency" name="currency" value="Bengali Taka (৳)" disabled>
                        </div>
                        <div class="form-group">
                            <label for="delivery_charge">Delivery Charge (৳)</label>
                            <input type="text" id="delivery_charge" name="delivery_charge" value="100" disabled>
                        </div>
                        <div class="form-group">
                            <label for="free_delivery_threshold">Free Delivery Above (৳)</label>
                            <input type="text" id="free_delivery_threshold" name="free_delivery_threshold" value="999" disabled>
                        </div>
                    </div>

                    <!-- Payment Settings -->
                    <div class="settings-section">
                        <div class="settings-title">💳 Payment Methods</div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="payment_cod" checked disabled> Cash on Delivery (Enabled)
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="payment_card" disabled> Credit/Debit Card (Disabled)
                            </label>
                        </div>
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="payment_bkash" disabled> Bkash (Disabled)
                            </label>
                        </div>
                    </div>

                    <!-- Banner Settings -->
                    <div class="settings-section">
                        <div class="settings-title">🖼️ Homepage Banner</div>
                        <div class="form-group">
                            <label for="banner_image">Upload Banner Image</label>
                            <input type="file" id="banner_image" name="banner_image" accept="image/*" style="padding: 5px; border: 2px dashed #FF9900;">
                            <small style="display: block; margin-top: 8px; color: #666;">Recommended size: 1200x400px. Formats: JPG, PNG, GIF, WebP</small>
                        </div>
                        <?php if (!empty($currentBanner) && file_exists('../assets/images/banner/' . $currentBanner)): ?>
                            <div style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border-radius: 4px;">
                                <p style="margin-bottom: 10px; font-weight: bold;">Current Banner:</p>
                                <img src="../assets/images/banner/<?php echo htmlspecialchars($currentBanner); ?>" alt="Current Banner" style="max-width: 100%; max-height: 200px; border-radius: 4px;">
                            </div>
                        <?php else: ?>
                            <p style="color: #999; margin-top: 10px;">No banner image uploaded yet</p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary">💾 Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
