<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$cart = getCart($userId);
$total = getCartTotal($userId);

if (empty($cart)) {
    header('Location: cart.php');
    exit();
}

$user = getUserProfile($userId);
$success = false;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $zipcode = $_POST['zipcode'] ?? '';
    
    if ($phone && $address && $city && $zipcode) {
        $shippingAddress = "$address, $city - $zipcode";
        $tax = ($total * 18) / 100;
        $shipping = $total > 999 ? 0 : 100;
        $finalTotal = $total + $tax + $shipping;
        
        $orderId = placeOrder($userId, $finalTotal, $shippingAddress);
        
        if ($orderId) {
            $success = true;
            $message = "Order placed successfully! Order ID: #$orderId";
            header('Refresh: 3; url=order-confirmation.php?id=' . $orderId);
        } else {
            $message = "Failed to place order. Please try again.";
        }
    } else {
        $message = "Please fill in all shipping details";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
                <?php if (isLoggedIn()): ?>
                    <a href="account.php">👤 Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/index.php">📊 Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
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
            <li><a href="track-order.php">Track Order</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1 style="margin: 20px 0;">💳 Checkout</h1>

        <?php if ($success): ?>
            <div class="alert alert-success" style="text-align: center; font-size: 18px;">
                ✅ <?php echo htmlspecialchars($message); ?><br>
                <small>Redirecting to order confirmation...</small>
            </div>
        <?php elseif ($message): ?>
            <div class="alert alert-error">
                ❌ <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="checkout-container">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <h2>Shipping Details</h2>
                <form method="POST" onsubmit="return validateCheckoutForm()">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="zipcode">Zip Code *</label>
                            <input type="text" id="zipcode" name="zipcode" value="<?php echo htmlspecialchars($user['zipcode'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <h2 style="margin-top: 30px;">Payment Method</h2>
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="cash_on_delivery" checked>
                            💵 Cash on Delivery
                        </label>
                        <p style="font-size: 13px; color: #666; margin-left: 20px;">Pay when your order arrives</p>
                    </div>

                    <button type="submit" class="btn-place-order">Place Order</button>
                    <button type="button" class="btn-continue-shopping" onclick="window.location.href='cart.php'" style="background-color: #666;">← Back to Cart</button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="checkout-summary">
                <h2>Order Summary</h2>
                
                <?php foreach ($cart as $item): ?>
                <div class="order-item">
                    <div>
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                        <small>Quantity: <?php echo $item['quantity']; ?></small>
                    </div>
                    <strong>৳ <?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                </div>
                <?php endforeach; ?>

                <div style="border-top: 2px solid #ddd; padding-top: 15px; margin-top: 15px;">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>৳ <?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span><?php echo $total > 999 ? '৳ 0 (FREE ✓)' : '৳ 100'; ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (18% GST):</span>
                        <span>৳ <?php echo number_format(($total * 18) / 100, 2); ?></span>
                    </div>
                    <div class="order-total">
                        <span>Total Amount:</span>
                        <span>৳ <?php echo number_format($total + (($total * 18) / 100) + ($total > 999 ? 0 : 100), 2); ?></span>
                    </div>
                </div>

                <div style="background-color: #e7f3ff; padding: 15px; border-radius: 5px; margin-top: 20px; font-size: 14px;">
                    <h4 style="margin-bottom: 10px;">✓ 100% Safe & Secure</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li>✓ SSL Encrypted Payment</li>
                        <li>✓ Money Back Guarantee</li>
                        <li>✓ 24/7 Customer Support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div>
                <h3>About PhoneHub</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>
            <div>
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h3>Policies</h3>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            <div>
                <h3>Follow Us</h3>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Twitter</a></li>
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
