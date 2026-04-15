<?php
// Check if database needs to be initialized
$testConn = @new mysqli('localhost', 'root', '', 'ecommerce_phone');
if ($testConn->connect_error) {
    // Database doesn't exist, run initialization
    $testConn->close();
    include 'init.php';
    exit();
}
$testConn->close();

require_once 'includes/auth.php';
require_once 'includes/products.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhoneHub - Your Premium Phone Store</title>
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

    <!-- Main Content -->
    <div class="container">
        <!-- Banner -->
        <div class="banner">
            <?php
                // Check if custom banner image exists
                $bannerImage = '';
                if (file_exists('assets/banner_image.txt')) {
                    $bannerImage = trim(file_get_contents('assets/banner_image.txt'));
                }
            ?>
            <?php if (!empty($bannerImage) && file_exists('assets/images/banner/' . $bannerImage)): ?>
                <img src="assets/images/banner/<?php echo htmlspecialchars($bannerImage); ?>" alt="Banner" class="banner-image">
                <div class="banner-overlay"></div>
            <?php endif; ?>
            <div class="banner-content">
                <h1>Welcome to PhoneHub 🎉</h1>
                <p>Discover the Latest Smartphones at Unbeatable Prices</p>
                <button onclick="window.location.href='shop.php'">Shop Now</button>
            </div>
        </div>

        <!-- Featured Categories -->
        <div class="products-section">
            <h2 class="section-title">Popular Categories</h2>
            <div class="products-grid">
                <?php
                $categories = getAllCategories();
                foreach ($categories as $category):
                ?>
                <div class="product-card" onclick="filterByCategory(<?php echo $category['id']; ?> )">
                    <div class="product-image" style="cursor: pointer; font-size: 48px; height: 180px; display: flex; align-items: center; justify-content: center; background-color: #f5f5f5; border-radius: 4px; overflow: hidden;">
                        <?php if (!empty($category['image']) && file_exists('assets/images/categories/' . $category['image'])): ?>
                            <img src="assets/images/categories/<?php echo htmlspecialchars($category['image']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        <?php else: ?>
                            📱
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($category['name']); ?></div>
                        <div style="color: #666; font-size: 14px;">
                            <?php echo htmlspecialchars($category['description']); ?>
                        </div>
                        <button class="btn btn-primary" style="width: 100%; margin-top: 10px;">Browse</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Special Deals -->
        <div class="products-section">
            <h2 class="section-title">📦 Special Deals - This Week</h2>
            <div class="products-grid">
                <?php
                $products = getAllProducts(6);
                foreach ($products as $product):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($product['image']): ?>
                            <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            📱
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                        <div class="product-price">৳ <?php echo number_format($product['price'], 2); ?></div>
                        <div class="product-rating">⭐ 4.5★ (<?php echo $product['reviews']; ?> Reviews)</div>
                        <div class="product-stock">
                            <?php if ($product['stock'] > 0): ?>
                                ✅ In Stock (<?php echo $product['stock']; ?> available)
                            <?php else: ?>
                                ❌ Out of Stock
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <button class="btn-view" onclick="window.location.href='product.php?id=<?php echo $product['id']; ?>'">View Details</button>
                            <?php if ($product['stock'] > 0): ?>
                                <button class="btn-cart" onclick="addToCart(<?php echo $product['id']; ?>)">Add to Cart</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div style="background-color: white; padding: 40px; border-radius: 5px; margin: 30px 0;">
            <h2 class="section-title">Why Choose PhoneHub?</h2>
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                <div style="text-align: center;">
                    <div style="font-size: 40px;">✓</div>
                    <h3>100% Original</h3>
                    <p>All products are genuine and come with official warranty</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 40px;">🚚</div>
                    <h3>Fast Delivery</h3>
                    <p>Free delivery on orders above ৳999, delivery in 2-3 days</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 40px;">💳</div>
                    <h3>Easy Payments</h3>
                    <p>Cash on Delivery, Credit/Debit Card, and Digital Wallets</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 40px;">🔒</div>
                    <h3>Safe & Secure</h3>
                    <p>Your data is encrypted and secured with latest technology</p>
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
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div>
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Returns & Refunds</a></li>
                    <li><a href="#">Shipping Info</a></li>
                </ul>
            </div>
            <div>
                <h3>Policies</h3>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Warranty Policy</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>
            <div>
                <h3>Follow Us</h3>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">YouTube</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 PhoneHub. All rights reserved. Made with ❤️ for phone lovers.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
    <script>
        function formatPrice(price) {
            return '৳ ' + parseFloat(price).toLocaleString('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    </script>
</body>
</html>
