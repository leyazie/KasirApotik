<?php
include 'koneksi.php';
$id = intval($_GET['id']);
$query = mysqli_query($conn, "
    SELECT t.date, t.uang_masuk, t.kembalian, t.total_price, a.username AS admin, IFNULL(m.username, 'Non Member') AS member
    FROM transactions t
    LEFT JOIN admin a ON t.fid_admin = a.id
    LEFT JOIN member m ON t.fid_member = m.id
    WHERE t.id = $id
    LIMIT 1
");
$data = mysqli_fetch_assoc($query);

// Barang yang dibeli
$barang = [];
$qBarang = mysqli_query($conn, "
    SELECT p.product_name, td.quantity, td.price
    FROM transaction_details td
    JOIN products p ON p.id = td.fid_product
    WHERE td.fid_transaction = $id
");
while ($b = mysqli_fetch_assoc($qBarang)) {
    $barang[] = $b;
}

header('Content-Type: application/json');
echo json_encode([
    'transaksi' => $data,
    'barang' => $barang
]);