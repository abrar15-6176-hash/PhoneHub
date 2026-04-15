<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$orderId = intval($_POST['order_id'] ?? 0);
$status = $_POST['status'] ?? '';

if ($orderId <= 0 || !in_array($status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit();
}

$conn = getDBConnection();
$query = "UPDATE orders SET order_status = '$status' WHERE id = $orderId";

if ($conn->query($query) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Order status updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update order']);
}

$conn->close();
?>
