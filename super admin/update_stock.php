<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User belum login']);
    exit;
}

// Pastikan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Request harus POST']);
    exit;
}

// Ambil data input JSON
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['productId']) || !isset($data['change'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$productId = $data['productId'];
$change = intval($data['change']); // positif atau negatif

// Contoh koneksi DB, sesuaikan dengan DB kamu
$mysqli = new mysqli('localhost', 'username', 'password', 'database');
if ($mysqli->connect_errno) {
    echo json_encode(['success' => false, 'message' => 'Gagal koneksi database']);
    exit;
}

// Cek stok saat ini
$stmt = $mysqli->prepare("SELECT stok FROM produk WHERE id = ?");
$stmt->bind_param('s', $productId);
$stmt->execute();
$stmt->bind_result($currentStock);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    exit;
}
$stmt->close();

// Hitung stok baru
$newStock = $currentStock - $change;  // note: "change" positif untuk tambah quantity, stok berkurang

if ($newStock < 0) {
    echo json_encode(['success' => false, 'message' => 'Stok tidak cukup']);
    exit;
}

// Update stok
$stmt = $mysqli->prepare("UPDATE produk SET stok = ? WHERE id = ?");
$stmt->bind_param('is', $newStock, $productId);
$success = $stmt->execute();
$stmt->close();
$mysqli->close();

if ($success) {
    echo json_encode(['success' => true, 'message' => 'Stok berhasil diperbarui', 'newStock' => $newStock]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal update stok']);
}
