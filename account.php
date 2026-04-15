<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$user = getUserProfile($userId);
$orders = getUserOrders($userId);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $zipcode = $_POST['zipcode'] ?? '';
    
    if (updateUserProfile($userId, $phone, $address, $city, $zipcode)) {
        $message = 'Profile updated successfully!';
        $user = getUserProfile($userId);
    } else {
        $message = 'Failed to update profile';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .account-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
            margin: 20px 0;
        }
        .sidebar {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            height: fit-content;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .sidebar h3 {
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 10px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            background-color: #f9f9f9;
        }
        .sidebar a:hover {
            background-color: #FF9900;
            color: white;
        }
        .content {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        @media (max-width: 768px) {
            .account-container {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-top">
            <div class="header-top-content">
                <span>Welcome to PhoneHub - Premium Phones at Best Prices</span>
                <span>Free Delivery on Orders Above ৳999</span>
            </div>
        </div>
        
        <div class="header-main">
            <a href="index.php" style="text-decoration: none; color: #FF9900;">
                <div class="logo">📱 PhoneHub</div>
            </a>
            
            <div class="search-bar">
                <input type="text" placeholder="Search phones, brands, models...">
                <button onclick="performSearch()">Search</button>
            </div>
            
            <div class="header-links">
                <a href="account.php">👤 Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                <a href="logout.php">Logout</a>
                <a href="cart.php" class="cart-icon">🛒 Cart
                    <span class="cart-count">0</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop All Phones</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1 style="margin: 20px 0;">👤 My Account</h1>

        <div class="account-container">
            <!-- Sidebar -->
            <div class="sidebar">
                <h3>Account Menu</h3>
                <ul>
                    <li><a href="account.php">📋 Profile</a></li>
                    <li><a href="account.php#orders">📦 My Orders</a></li>
                    <li><a href="account.php#address">📍 Addresses</a></li>
                    <li><a href="logout.php">🚪 Logout</a></li>
                </ul>
            </div>

            <!-- Content -->
            <div class="content">
                <?php if ($message): ?>
                    <div class="message"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <h2>📋 Profile Information</h2>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="zipcode">Zip Code</label>
                        <input type="text" id="zipcode" name="zipcode" value="<?php echo htmlspecialchars($user['zipcode'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>

                <h2 id="orders" style="margin-top: 40px;">📦 My Orders</h2>
                <?php if (count($orders) > 0): ?>
                    <table style="width: 100%; margin-top: 20px;">
                        <thead>
                            <tr style="background-color: #f0f0f0;">
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #ddd;">Order ID</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #ddd;">Amount</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #ddd;">Status</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #ddd;">Date</th>
                                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #ddd;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr style="border-bottom: 1px solid #ddd;">
                                <td style="padding: 15px;">#<?php echo $order['id']; ?></td>
                                <td style="padding: 15px;">৳ <?php echo number_format($order['total_amount'], 2); ?></td>
                                <td style="padding: 15px;">
                                    <span style="padding: 5px 10px; border-radius: 4px; font-weight: bold; color: white; background-color: 
                                    <?php 
                                    echo match($order['order_status']) {
                                        'pending' => '#ffc107',
                                        'processing' => '#146EB4',
                                        'shipped' => '#17a2b8',
                                        'delivered' => '#28a745',
                                        'cancelled' => '#dc3545',
                                        default => '#999'
                                    };
                                    ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </td>
                                <td style="padding: 15px;"><?php echo date('d-m-Y', strtotime($order['created_at'])); ?></td>
                                <td style="padding: 15px;">
                                    <a href="order-confirmation.php?id=<?php echo $order['id']; ?>" style="color: #146EB4; margin-right: 15px;">View Details</a>
                                    <a href="generate-invoice.php?id=<?php echo $order['id']; ?>" style="color: #28a745; text-decoration: none; font-weight: bold;">📥 Invoice</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #666; margin-top: 20px;">You haven't placed any orders yet. <a href="shop.php">Start shopping now!</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div>
                <h3>About DiuPhone</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                </ul>
            </div>
            <div>
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h3>Policies</h3>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div>
                <h3>Follow Us</h3>
                <ul>
                    <li><a href="#">Facebook</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 DiuPhone. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
