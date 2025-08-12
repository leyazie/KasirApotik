<?php
session_start();
include('koneksi.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit();
}

$productId = intval($_POST['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 0);

if ($productId <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit();
}

// Update stok di database (ditambah kembali)
$query = "UPDATE produk SET qty = qty + ? WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $quantity, $productId);
$result = $stmt->execute();

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengupdate stok']);
}