<?php
session_start();
include('koneksi.php'); // Pastikan koneksi database terhubung

if (isset($_SESSION['user_id'])) {
    $admin_id = $_SESSION['user_id'];

    // Set status jadi tidak aktif
    $conn->query("UPDATE admin SET status='Tidak Aktif' WHERE id='$admin_id'");

    // Hapus session
    session_unset();
    session_destroy();
}

// Redirect ke halaman login
header("Location: kasirapotik/login.php");
exit();
?>
