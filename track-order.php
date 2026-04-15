<?php
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .track-container {
            max-width: 500px;
            margin: 50px auto;
            background-color: white;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .track-form {
            margin-bottom: 30px;
        }
        .track-form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .track-form button {
            width: 100%;
            padding: 12px;
            background-color: #FF9900;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-top">
            <div class="header-top-content">
                <span>Welcome to PhoneHub</span>
            </div>
        </div>
        <div class="header-main">
            <a href="index.php" style="text-decoration: none; color: #FF9900;">
                <div class="logo">📱 PhoneHub</div>
            </a>
            <div class="header-links">
                <a href="index.php">Home</a>
                <a href="shop.php">Shop</a>
                <?php if (isLoggedIn()): ?>
                    <a href="account.php">Account</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="track-container">
        <h1 style="text-align: center; margin-bottom: 30px;">📦 Track Your Order</h1>
        
        <div class="track-form">
            <h3>Enter your Order ID</h3>
            <input type="text" id="orderId" placeholder="Enter Order ID (e.g., 12345)">
            <button onclick="trackOrder()">Track Order</button>
        </div>

        <div style="text-align: center; color: #666;">
            <p>You can find your Order ID in the confirmation email or in your account page.</p>
            <?php if (!isLoggedIn()): ?>
                <p><a href="login.php">Login to your account</a> to view all your orders</p>
            <?php else: ?>
                <p><a href="account.php">View your orders in your account</a></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer style="margin-top: 50px;">
        <div class="footer-bottom">
            <p>&copy; 2024 DiuPhone. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function trackOrder() {
            const orderId = document.getElementById('orderId').value.trim();
            if (orderId) {
                window.location.href = 'order-confirmation.php?id=' + orderId;
            } else {
                alert('Please enter an Order ID');
            }
        }
    </script>
</body>
</html>
