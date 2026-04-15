<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

$search = $_GET['q'] ?? '';
$products = [];

if ($search) {
    $products = searchProducts($search);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - PhoneHub</title>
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
                <input type="text" placeholder="Search phones, brands, models..." value="<?php echo htmlspecialchars($search); ?>">
                <button onclick="performSearch()">Search</button>
            </div>
            
            <div class="header-links">
                <?php if (isLoggedIn()): ?>
                    <a href="account.php">👤 Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></a>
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
        </ul>
    </nav>

    <div class="container">
        <h1 style="margin: 20px 0;">🔍 Search Results for "<?php echo htmlspecialchars($search); ?>"</h1>

        <?php if (empty($products)): ?>
            <div style="text-align: center; padding: 40px; background-color: white; border-radius: 5px;">
                <h2>No products found</h2>
                <p>Try a different search term or browse our categories</p>
                <a href="shop.php" class="btn btn-primary" style="margin-top: 20px; display: inline-block;">Browse All Products</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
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
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div>
                <h3>About PhoneHub</h3>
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
