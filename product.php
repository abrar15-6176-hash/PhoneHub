<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

if (!isset($_GET['id'])) {
    header('Location: shop.php');
    exit();
}

$productId = intval($_GET['id']);
$product = getProductById($productId);

if (!$product) {
    header('Location: shop.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - PhoneHub</title>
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
        <!-- Product Detail -->
        <div style="margin: 20px 0;">
            <a href="shop.php">← Back to Shop</a>
        </div>

        <div class="product-detail">
            <div class="product-detail-image">
                <?php if ($product['image']): ?>
                    <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                    <div style="font-size: 80px;">📱</div>
                <?php endif; ?>
            </div>

            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="rating">
                    ⭐⭐⭐⭐⭐ (<?php echo $product['reviews']; ?> customer reviews)
                </div>

                <div class="price">
                    Price: <?php 
                    function formatPrice2($price) {
                        return '৳ ' . number_format($price, 2);
                    }
                    echo formatPrice2($product['price']); 
                    ?>
                </div>

                <div class="description">
                    <p><strong>Product Description:</strong></p>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <div class="specifications">
                    <h3>📋 Specifications</h3>
                    <ul>
                        <?php
                        $specs = explode(',', $product['specifications']);
                        foreach ($specs as $spec):
                        ?>
                        <li><?php echo htmlspecialchars(trim($spec)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php if ($product['stock'] > 0): ?>
                    <div class="quantity-selector">
                        <label>Quantity:</label>
                        <button onclick="decreaseQuantity('quantity')">−</button>
                        <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" data-product-id="<?php echo $product['id']; ?>">
                        <button onclick="increaseQuantity('quantity')">+</button>
                    </div>

                    <button class="btn-add-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                        🛒 Add to Cart
                    </button>
                    <button class="btn-wishlist">
                        ❤️ Add to Wishlist
                    </button>

                    <div class="alert alert-success">
                        ✅ In Stock (<?php echo $product['stock']; ?> items available)
                    </div>
                <?php else: ?>
                    <div class="alert alert-error">
                        ❌ Currently Out of Stock
                    </div>
                    <button style="width: 100%; padding: 15px; background-color: #999; color: white; border-radius: 4px; cursor: not-allowed;" disabled>
                        Out of Stock
                    </button>
                <?php endif; ?>

                <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-top: 20px;">
                    <h3>Why Buy from DiuPhone?</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li>✓ 100% Original & Authentic</li>
                        <li>✓ Official Manufacturer Warranty</li>
                        <li>✓ Free Shipping on Orders > ৳999</li>
                        <li>✓ 30-Day Replacement Guarantee</li>
                        <li>✓ Secure Payment Options</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <div class="products-section" style="margin-top: 50px;">
            <h2 class="section-title">Related Products</h2>
            <div class="products-grid">
                <?php
                $relatedProducts = getProductsByCategory($product['category_id'], 4);
                foreach ($relatedProducts as $related):
                    if ($related['id'] != $product['id']):
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($related['image']): ?>
                            <img src="assets/images/products/<?php echo htmlspecialchars($related['image']); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                        <?php else: ?>
                            📱
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($related['name']); ?></div>
                        <div class="product-price"><?php echo formatPrice2($related['price']); ?></div>
                        <div class="product-stock">
                            <?php if ($related['stock'] > 0): ?>
                                ✅ In Stock (<?php echo $related['stock']; ?> available)
                            <?php else: ?>
                                ❌ Out of Stock
                            <?php endif; ?>
                        </div>
                        <div class="product-actions">
                            <button class="btn-view" onclick="window.location.href='product.php?id=<?php echo $related['id']; ?>'">View</button>
                            <?php if ($related['stock'] > 0): ?>
                                <button class="btn-cart" onclick="addToCart(<?php echo $related['id']; ?>)">Add</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php 
                    endif;
                endforeach; 
                ?>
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
