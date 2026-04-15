<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

$categoryId = isset($_GET['category']) ? intval($_GET['category']) : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

if ($categoryId > 0) {
    $products = getProductsByCategory($categoryId);
    $currentCategory = getDBConnection()->query("SELECT * FROM categories WHERE id = $categoryId")->fetch_assoc();
} else {
    $products = getAllProducts();
    $currentCategory = null;
}

// Sort products
if ($sort === 'price_low') {
    usort($products, function($a, $b) { return $a['price'] - $b['price']; });
} elseif ($sort === 'price_high') {
    usort($products, function($a, $b) { return $b['price'] - $a['price']; });
} elseif ($sort === 'name') {
    usort($products, function($a, $b) { return strcmp($a['name'], $b['name']); });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - PhoneHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .shop-container {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 20px;
        }
        .sidebar {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            height: fit-content;
        }
        .sidebar h3 {
            margin-bottom: 15px;
            border-bottom: 2px solid #FF9900;
            padding-bottom: 10px;
        }
        .sidebar ul {
            list-style: none;
        }
        .sidebar li {
            margin-bottom: 10px;
        }
        .sidebar a {
            color: #333;
            text-decoration: none;
            display: block;
            padding: 8px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .sidebar a:hover {
            background-color: #f0f0f0;
            color: #FF9900;
        }
        .sidebar a.active {
            background-color: #FF9900;
            color: white;
        }
        .sort-options {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .sort-options select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
        <h1 style="margin: 20px 0;">
            <?php 
            if ($currentCategory) {
                echo htmlspecialchars($currentCategory['name']) . ' Phones';
            } else {
                echo 'All Phones';
            }
            ?>
        </h1>

        <div class="shop-container">
            <!-- Sidebar -->
            <aside class="sidebar">
                <h3>Categories</h3>
                <ul>
                    <li><a href="shop.php" <?php echo $categoryId === 0 ? 'class="active"' : ''; ?>>All Products</a></li>
                    <?php
                    $categories = getAllCategories();
                    foreach ($categories as $cat):
                    ?>
                    <li><a href="shop.php?category=<?php echo $cat['id']; ?>" 
                           <?php echo $categoryId === $cat['id'] ? 'class="active"' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a></li>
                    <?php endforeach; ?>
                </ul>

                <h3 style="margin-top: 30px;">Stock Status</h3>
                <ul>
                    <li><a href="#">✅ In Stock</a></li>
                    <li><a href="#">❌ Out of Stock</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main>
                <div class="sort-options">
                    <label>Sort by:</label>
                    <select onchange="sortProducts(this.value)">
                        <option value="newest">Newest</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name: A to Z</option>
                    </select>
                </div>

                <?php if (empty($products)): ?>
                    <div style="text-align: center; padding: 40px; background-color: white; border-radius: 5px;">
                        <h2>No products found</h2>
                        <p>Try browsing a different category or <a href="shop.php">view all products</a></p>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php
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
                <?php endif; ?>
            </main>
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
