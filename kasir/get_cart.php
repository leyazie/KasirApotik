<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit();
}

$cartItems = [];
if (isset($_SESSION['cart'])) {
    $cartItems = array_values($_SESSION['cart']);
}

echo json_encode($cartItems);
?>