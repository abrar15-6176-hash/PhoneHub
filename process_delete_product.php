<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$productId = intval($_POST['product_id'] ?? 0);

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit();
}

$conn = getDBConnection();

// Get product image
$product = $conn->query("SELECT image FROM products WHERE id = $productId")->fetch_assoc();

if ($product && $product['image']) {
    $imagePath = 'assets/images/products/' . $product['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Delete product
$query = "DELETE FROM products WHERE id = $productId";

if ($conn->query($query) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete product']);
}

$conn->close();
?>
