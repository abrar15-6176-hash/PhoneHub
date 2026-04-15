<?php
require_once 'includes/auth.php';
require_once 'includes/products.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$userId = intval($_POST['user_id'] ?? 0);

if ($userId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit();
}

$conn = getDBConnection();

// Delete user (this will cascade delete orders and cart items)
$query = "DELETE FROM users WHERE id = $userId";

if ($conn->query($query) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete user']);
}

$conn->close();
?>
