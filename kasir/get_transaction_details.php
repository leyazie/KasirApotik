<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("HTTP/1.1 401 Unauthorized");
    exit();
}

include 'koneksi.php';

$transactionId = $_GET['transaction_id'] ?? '';
if (empty($transactionId)) {
    header("HTTP/1.1 400 Bad Request");
    exit();
}

$query = "SELECT t.*, m.username as member_name, u.username as cashier_name 
          FROM transactions t
          LEFT JOIN member m ON t.member_id = m.id
          LEFT JOIN users u ON t.user_id = u.id
          WHERE t.transaction_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $transactionId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("HTTP/1.1 404 Not Found");
    exit();
}

$transaction = mysqli_fetch_assoc($result);
$transaction['items'] = json_decode($transaction['items'], true);
$transaction['transaction_date'] = date('d/m/Y H:i', strtotime($transaction['transaction_date']));

header('Content-Type: application/json');
echo json_encode($transaction);