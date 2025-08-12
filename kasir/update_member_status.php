<?php
include 'koneksi.php';
// Set status non active jika tidak transaksi selama 1 menit
$sql = "UPDATE member SET status = 'inactive' WHERE status = 'active' AND TIMESTAMPDIFF(MINUTE, last_activity, NOW()) >= 1";
$conn->query($sql);
?>