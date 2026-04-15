<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$orderId = intval($_GET['id']);
$order = getOrderDetails($orderId);
$orderItems = getOrderItems($orderId);

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-top">
            <div class="header-top-content">
                <span>Welcome to PhoneHub</span>
                <span>Free Delivery on Orders Above ৳999</span>
            </div>
        </div>
        
        <div class="header-main">
            <a href="index.php" style="text-decoration: none; color: #FF9900;">
                <div class="logo">📱 PhoneHub</div>
            </a>
            <div class="header-links">
                <a href="account.php">👤 Account</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <div style="max-width: 600px; margin: 50px auto; background-color: white; padding: 40px; border-radius: 5px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <div style="font-size: 60px; margin-bottom: 20px;">✅</div>
            <h1>Order Confirmed!</h1>
            <p style="color: #666; margin-bottom: 30px;">Thank you for your purchase. Your order has been placed successfully.</p>
            
            <div style="background-color: #f9f9f9; padding: 20px; border-radius: 5px; text-align: left; margin-bottom: 30px;">
                <h3>Order Details</h3>
                <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
                <p><strong>Total Amount:</strong> ৳ <?php echo number_format($order['total_amount'], 2); ?></p>
                <p><strong>Payment Method:</strong> Cash on Delivery</p>
                <p><strong>Order Status:</strong> <span style="color: #ffc107; font-weight: bold;">Pending</span></p>
                <p><strong>Order Date:</strong> <?php echo date('d-m-Y H:i', strtotime($order['created_at'])); ?></p>
                <p><strong>Shipping Address:</strong><br><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
            </div>

            <div style="background-color: #f9f9f9; padding: 20px; border-radius: 5px; text-align: left; margin-bottom: 30px;">
                <h3>Items Ordered</h3>
                <?php foreach ($orderItems as $item): ?>
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #ddd;">
                        <div>
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                            <small>Quantity: <?php echo $item['quantity']; ?></small>
                        </div>
                        <div style="font-weight: bold;">৳ <?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="background-color: #e7f3ff; padding: 20px; border-radius: 5px; margin-bottom: 30px;">
                <h4>What's Next?</h4>
                <ul style="text-align: left; list-style: none; padding: 0;">
                    <li>✓ You will receive an SMS with order details</li>
                    <li>✓ Our team will process your order</li>
                    <li>✓ You'll get a shipping notification with tracking details</li>
                    <li>✓ Delivery within 2-3 business days</li>
                </ul>
            </div>

            <div>
                <a href="generate-invoice.php?id=<?php echo $order['id']; ?>" class="btn btn-primary" style="padding: 12px 30px; margin-right: 10px; background-color: #28a745;">📥 Download Invoice (PDF)</a>
                <a href="account.php" class="btn btn-primary" style="padding: 12px 30px; margin-right: 10px;">View My Orders</a>
                <a href="shop.php" class="btn btn-secondary" style="padding: 12px 30px;">Continue Shopping</a>
            </div>

            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; font-size: 14px;">
                <p>Need help? <a href="contact.php">Contact our customer support</a></p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-bottom">
            <p>&copy; 2024 DiuPhone. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
