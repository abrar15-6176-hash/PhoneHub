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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - PhoneHub</title>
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
                    <span class="cart-count"><?php echo count($cart); ?></span>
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
        <h1 style="margin: 20px 0;">🛒 Shopping Cart</h1>

        <div class="cart-container">
            <!-- Cart Items -->
            <div class="cart-items">
                <?php if (empty($cart)): ?>
                    <div class="cart-empty">
                        <h2>Your cart is empty</h2>
                        <p>Continue shopping to add items to your cart</p>
                        <button class="btn btn-primary" onclick="window.location.href='shop.php'" style="margin-top: 20px;">Continue Shopping</button>
                    </div>
                <?php else: ?>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $item): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; gap: 10px;">
                                        <div class="cart-item-image">
                                            <?php if ($item['image']): ?>
                                                <img src="assets/images/products/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                            <?php else: ?>
                                                <div style="font-size: 30px; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">📱</div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                            <p style="font-size: 12px; color: #999;">SKU: #<?php echo $item['product_id']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td>৳ <?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <div class="cart-quantity">
                                        <button onclick="decreaseQuantity('qty_<?php echo $item['id']; ?>')">−</button>
                                        <input type="number" id="qty_<?php echo $item['id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                                        <button onclick="increaseQuantity('qty_<?php echo $item['id']; ?>')">+</button>
                                    </div>
                                </td>
                                <td>৳ <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <button class="btn-remove" onclick="removeFromCart(<?php echo $item['id']; ?>)">Remove</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button class="btn-continue-shopping" onclick="window.location.href='shop.php'">← Continue Shopping</button>
                <?php endif; ?>
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <h2>Order Summary</h2>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>৳ <?php echo number_format($total, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span><?php echo $total > 999 ? 'FREE ✓' : '৳ 100'; ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax (18% GST):</span>
                    <span>৳ <?php echo number_format(($total * 18) / 100, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Total:</span>
                    <span>৳ <?php echo number_format($total + (($total * 18) / 100) + ($total > 999 ? 0 : 100), 2); ?></span>
                </div>
                <?php if (!empty($cart)): ?>
                    <button class="btn-checkout" onclick="window.location.href='checkout.php'">Proceed to Checkout</button>
                <?php else: ?>
                    <button class="btn-checkout" style="background-color: #999; cursor: not-allowed;" disabled>Proceed to Checkout</button>
                <?php endif; ?>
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
    <script>
        function removeFromCart(cartId) {
            if (confirm('Remove this item from cart?')) {
                fetch('includes/remove_from_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'cart_id=' + cartId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Failed to remove item');
                    }
                });
            }
        }

        function decreaseQuantity(inputId) {
            const input = document.getElementById(inputId);
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        function increaseQuantity(inputId) {
            const input = document.getElementById(inputId);
            input.value = parseInt(input.value) + 1;
        }
    </script>
</body>
</html>
