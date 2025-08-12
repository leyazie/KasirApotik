<?php
session_start(); // Mulai session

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

// Pastikan ID kategori ada dalam URL
if (isset($_GET['id'])) {
    $category_id = intval($_GET['id']);

    // Cek apakah kategori sedang digunakan oleh produk
    $checkQuery = "SELECT COUNT(*) as total FROM produk WHERE fid_category = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("i", $category_id); // <-- tambahkan bind_param di sini
    $stmt->execute();
    $resCheck = $stmt->get_result();
    $countRow = $resCheck->fetch_assoc();
    $isUsed = $countRow['total'] > 0;
    $stmt->close();

    if ($isUsed) {
        // Jika sedang digunakan, tolak penghapusan
        echo "<script>alert('Kategori tidak bisa dihapus karena sedang digunakan oleh produk.'); window.location.href='category_superadmin.php';</script>";
    } else {
        // Hapus kategori
        $deleteQuery = "DELETE FROM category WHERE id = ?";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param("i", $category_id);
        if ($stmt->execute()) {
            echo "<script>alert('Kategori berhasil dihapus.'); window.location.href='category_superadmin.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus kategori. Silakan coba lagi.'); window.location.href='category_superadmin.php';</script>";
        }
        $stmt->close();
    }
} else {
    echo "<script>alert('ID kategori tidak ditemukan.'); window.location.href='category_superadmin.php';</script>";
}

$conn->close();
?>
