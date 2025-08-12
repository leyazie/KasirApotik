<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasirapotik";

// Membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
 
// Hapus data admin
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $deleteSql = "DELETE FROM admin WHERE id = ?";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>alert('Admin berhasil dihapus!'); window.location.href='superadmin.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus admin!');</script>";
    }
    $stmt->close();
}
$conn->close();
?>
