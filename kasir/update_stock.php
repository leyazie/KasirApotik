<?php
session_start();
include('koneksi.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit();
}

$productId = intval($_POST['product_id'] ?? 0);
$quantityChange = intval($_POST['quantity_change'] ?? 0);

if ($productId <= 0 || $quantityChange === 0) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit();
}

// Update stok di database
$query = "UPDATE produk SET qty = qty + ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $quantityChange, $productId);
$result = $stmt->execute();

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengupdate stok']);
}