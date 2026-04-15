<?php
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
                <a href="shop.php">Shop</a>
                <a href="index.php">Home</a>
                <?php if (isLoggedIn()): ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="container">
        <h1 style="margin: 30px 0;">About PhoneHub</h1>

        <div style="background-color: white; padding: 40px; border-radius: 5px; margin-bottom: 30px;">
            <h2>Welcome to PhoneHub - Your Premium Phone Store</h2>
            <p style="line-height: 1.8; color: #666;">
                PhoneHub is Bangladesh's leading online destination for premium smartphones. Since our inception, we have been committed to providing authentic, branded smartphones at the best prices with excellent customer service.
            </p>

            <h2 style="margin-top: 30px;">Our Mission</h2>
            <p style="line-height: 1.8; color: #666;">
                To make premium smartphones accessible to everyone by providing:
                <ul style="margin: 15px 0; padding-left: 20px;">
                    <li>100% Original & Authentic Products</li>
                    <li>Best Market Prices</li>
                    <li>Fast & Free Delivery</li>
                    <li>Excellent Customer Support</li>
                    <li>Secure Shopping Experience</li>
                </ul>
            </p>

            <h2 style="margin-top: 30px;">Why Choose PhoneHub?</h2>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 20px;">
                <div style="padding: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <h3>✓ Authentic Products</h3>
                    <p>All our products are 100% genuine with official warranty</p>
                </div>
                <div style="padding: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <h3>✓ Best Prices</h3>
                    <p>Guaranteed lowest prices with frequent discounts and offers</p>
                </div>
                <div style="padding: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <h3>✓ Fast Delivery</h3>
                    <p>Free delivery on orders above ৳999, delivery in 2-3 business days</p>
                </div>
                <div style="padding: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <h3>✓ Easy Returns</h3>
                    <p>30-day replacement guarantee for all products</p>
                </div>
                <div style="padding: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <h3>✓ Secure Payments</h3>
                    <p>Multiple payment options with SSL encryption</p>
                </div>
                <div style="padding: 20px; background-color: #f9f9f9; border-radius: 5px;">
                    <h3>✓ 24/7 Support</h3>
                    <p>Dedicated customer support team available round the clock</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2024 DiuPhone. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
