<?php
require_once 'auth.php';
require_once 'products.php';

header('Content-Type: application/json');

$count = 0;

if (isLoggedIn()) {
    $cart = getCart($_SESSION['user_id']);
    $count = count($cart);
}

echo json_encode(['count' => $count]);
?>
