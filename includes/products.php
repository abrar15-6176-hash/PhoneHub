<?php
require_once 'auth.php';

// Get all categories
function getAllCategories() {
    $conn = getDBConnection();
    $query = "SELECT * FROM categories ORDER BY name";
    $result = $conn->query($query);
    $categories = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    $conn->close();
    return $categories;
}

// Get all products
function getAllProducts($limit = null) {
    $conn = getDBConnection();
    $query = "SELECT * FROM products ORDER BY created_at DESC";
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    $result = $conn->query($query);
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    $conn->close();
    return $products;
}

// Get products by category
function getProductsByCategory($categoryId, $limit = null) {
    $conn = getDBConnection();
    $query = "SELECT * FROM products WHERE category_id = $categoryId ORDER BY created_at DESC";
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    $result = $conn->query($query);
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    $conn->close();
    return $products;
}

// Get single product
function getProductById($productId) {
    $conn = getDBConnection();
    $query = "SELECT * FROM products WHERE id = $productId";
    $result = $conn->query($query);
    $product = null;
    if ($result) {
        $product = $result->fetch_assoc();
    }
    $conn->close();
    return $product;
}

// Search products
function searchProducts($search) {
    $conn = getDBConnection();
    $search = $conn->real_escape_string($search);
    $query = "SELECT * FROM products WHERE name LIKE '%$search%' OR description LIKE '%$search%' ORDER BY name";
    $result = $conn->query($query);
    $products = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    $conn->close();
    return $products;
}

// Add product to cart
function addToCart($userId, $productId, $quantity = 1) {
    $conn = getDBConnection();
    
    // Check if product exists in stock
    $product = getProductById($productId);
    if (!$product || $product['stock'] < $quantity) {
        $conn->close();
        return false;
    }
    
    // Check if item already in cart
    $query = "SELECT * FROM cart WHERE user_id = $userId AND product_id = $productId";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        // Update quantity
        $cartItem = $result->fetch_assoc();
        $newQuantity = $cartItem['quantity'] + $quantity;
        $query = "UPDATE cart SET quantity = $newQuantity WHERE user_id = $userId AND product_id = $productId";
    } else {
        // Insert new item
        $query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($userId, $productId, $quantity)";
    }
    
    $resultQuery = $conn->query($query);
    $conn->close();
    return $resultQuery;
}

// Format price in Indian currency
function formatPrice($price) {
    return '৳ ' . number_format($price, 2);
}

// Get user cart
function getCart($userId) {
    $conn = getDBConnection();
    $query = "SELECT c.*, p.name, p.price, p.image FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = $userId";
    $result = $conn->query($query);
    $cart = [];
    while ($row = $result->fetch_assoc()) {
        $cart[] = $row;
    }
    $conn->close();
    return $cart;
}

// Remove from cart
function removeFromCart($cartId) {
    $conn = getDBConnection();
    $query = "DELETE FROM cart WHERE id = $cartId";
    $result = $conn->query($query);
    $conn->close();
    return $result;
}

// Update cart quantity
function updateCartQuantity($cartId, $quantity) {
    $conn = getDBConnection();
    if ($quantity <= 0) {
        return removeFromCart($cartId);
    }
    $query = "UPDATE cart SET quantity = $quantity WHERE id = $cartId";
    $result = $conn->query($query);
    $conn->close();
    return $result;
}

// Clear user cart
function clearCart($userId) {
    $conn = getDBConnection();
    $query = "DELETE FROM cart WHERE user_id = $userId";
    $result = $conn->query($query);
    $conn->close();
    return $result;
}

// Get cart total
function getCartTotal($userId) {
    $cart = getCart($userId);
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Place order
function placeOrder($userId, $totalAmount, $shippingAddress) {
    $conn = getDBConnection();
    $shippingAddress = $conn->real_escape_string($shippingAddress);
    
    // Get cart items
    $cart = getCart($userId);
    
    if (empty($cart)) {
        $conn->close();
        return false;
    }
    
    // Insert order
    $query = "INSERT INTO orders (user_id, total_amount, shipping_address) 
              VALUES ($userId, $totalAmount, '$shippingAddress')";
    
    if ($conn->query($query) === TRUE) {
        $orderId = $conn->insert_id;
        
        // Insert order items and reduce stock
        foreach ($cart as $item) {
            $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                      VALUES ($orderId, {$item['product_id']}, {$item['quantity']}, {$item['price']})";
            $conn->query($query);
            
            // Reduce product stock
            $query = "UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['product_id']}";
            $conn->query($query);
        }
        
        // Clear cart
        clearCart($userId);
        
        $conn->close();
        return $orderId;
    }
    
    $conn->close();
    return false;
}

// Get user orders
function getUserOrders($userId) {
    $conn = getDBConnection();
    $query = "SELECT * FROM orders WHERE user_id = $userId ORDER BY created_at DESC";
    $result = $conn->query($query);
    $orders = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    $conn->close();
    return $orders;
}

// Get order details
function getOrderDetails($orderId) {
    $conn = getDBConnection();
    $query = "SELECT o.*, u.username, u.email, u.phone FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE o.id = $orderId";
    $result = $conn->query($query);
    $order = null;
    if ($result) {
        $order = $result->fetch_assoc();
    }
    $conn->close();
    return $order;
}

// Get order items
function getOrderItems($orderId) {
    $conn = getDBConnection();
    $query = "SELECT oi.*, p.name, p.image FROM order_items oi 
              JOIN products p ON oi.product_id = p.id 
              WHERE oi.order_id = $orderId";
    $result = $conn->query($query);
    $items = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    $conn->close();
    return $items;
}
?>
