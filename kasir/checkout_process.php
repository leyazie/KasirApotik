<?php
header('Content-Type: application/json');

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php';

$data = json_decode(file_get_contents('php://input'), true);
if ($data === null) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON received.']);
    exit();
}

$transaction_code = uniqid("TRX_");
$cart = $data['cart'];
$phone = trim($data['phone']);
$total = $data['total'];
$bayar = $data['bayar'];
$kembali = $data['kembali'];
$is_member = $data['isMember'] ?? false;

$margin_total = 0;
$fid_member = null;
$detail_items = [];

if (!empty($phone)) {
       $stmt = $conn->prepare("UPDATE member SET last_activity = NOW(), status = 'active', point = point + 1000 WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $stmt->close();
}

// Hitung total harga dan margin, dan kumpulkan detail item
$total_price = 0;
foreach ($cart as $item) {
    $qty = $item['quantity'];
    $price = $item['price'] * $qty;
    $margin = $price * 0.1;

    $total_price += $price;
    $margin_total += $margin;

    $detail_items[] = "{$item['name']} x{$qty}";
}

// Gabungkan semua nama produk dan qty jadi string
$detail = implode(", ", $detail_items);

$fid_member = null;
if (!empty($phone)) {
    $stmt = $conn->prepare("SELECT id FROM member WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $stmt->bind_result($memberId);
    if ($stmt->fetch()) {
        $fid_member = $memberId;
    }
    $stmt->close();

    // Update last_activity, status, dan point
    $stmt = $conn->prepare("UPDATE member SET last_activity = NOW(), status = 'active', point = point + 1000 WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $stmt->close();
}

// Insert ke tabel transactions
$stmt = $conn->prepare("INSERT INTO transactions 
    (transaction_code, fid_admin, fid_member, detail, total_price, margin_total, uang_masuk, kembalian) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "siissddd", 
    $transaction_code, 
    $_SESSION['user_id'], 
    $fid_member, 
    $detail, 
    $total_price, 
    $margin_total,
    $bayar,
    $kembali
);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "message" => $stmt->error]);
    exit();
}

// Ambil ID transaksi yang baru dibuat
$fid_transaction = $stmt->insert_id;
$stmt->close();

// Simpan ke tabel transaction_details
foreach ($cart as $item) {
    $fid_product = $item['id'];
    $qty = $item['quantity'];
    $price = $item['price'] * $qty;

    $stmt = $conn->prepare("INSERT INTO transaction_details (fid_transaction, fid_product, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $fid_transaction, $fid_product, $qty, $price);
    $stmt->execute();
    $stmt->close();
}

// Kurangi stok produk
foreach ($cart as $item) {
    $productId = $item['id'];
    $quantity = $item['quantity'];
    $stmt = $conn->prepare("UPDATE products SET qty = qty - ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $productId);
    $stmt->execute();
    $stmt->close();
}

// Tambah point 1000 untuk member
if ($is_member && !empty($member_phone)) {
    $stmt = $conn->prepare("UPDATE member SET point = point + 1000 WHERE phone = ?");
    $stmt->bind_param("s", $member_phone);
    $stmt->execute();
    $stmt->close();
}

// Hitung kembalian
$change = $bayar - $total_price;

// SIMPAN KE SESSION UNTUK STRUK
$_SESSION['products'] = $cart;
$_SESSION['memberPhone'] = $phone;
$_SESSION['transactionCode'] = $transaction_code;

// RESPON JSON
echo json_encode([
    "success" => true,
    "message" => "Transaksi berhasil",
    "change" => $change,
    "code" => $transaction_code
]);

// window.location.href = 'struk.php?code=' + data.code + '&paid=' + bayar + '&total=' + total + '&change=' + change;
