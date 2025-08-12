<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die(json_encode(['status' => 'error', 'message' => 'SESSION_INVALID']));
}
require_once 'db_config.php';

$phone = preg_replace('/[^0-9]/', '', $_GET['phone'] ?? '');
$phone = ltrim($phone, '0'); // Normalisasi nomor

if (empty($phone)) {
    die(json_encode(['status' => 'invalid']));
}

$stmt = $conn->prepare("SELECT id, name FROM member WHERE phone LIKE ?");
$searchPhone = "%$phone";
$stmt->bind_param("s", $searchPhone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $member = $result->fetch_assoc();
    echo json_encode([
        'status' => 'member',
        'member_id' => $member['id'],
        'member_name' => $member['name']
    ]);
} else {
    echo json_encode(['status' => 'not_member']);
}
?>