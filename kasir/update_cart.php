<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan']);
    exit();
}

$productId = intval($_POST['id']);
$change = intval($_POST['change']);

if (!isset($_SESSION['cart'][$productId])) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan di keranjang']);
    exit();
}

$_SESSION['cart'][$productId]['qty'] += $change;

// Jika quantity <= 0, hapus dari keranjang
if ($_SESSION['cart'][$productId]['qty'] <= 0) {
    unset($_SESSION['cart'][$productId]);
}

echo json_encode(['success' => true]);
?>