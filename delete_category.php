<?php
session_start(); // Mulai session

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasir";

// Membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pastikan ID kategori ada dalam URL
if (isset($_GET['id'])) {
    $category_id = $_GET['id'];

    // Cek apakah kategori sedang digunakan oleh produk
$checkQuery = "SELECT COUNT(*) as total FROM products WHERE fid_category = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->execute();
$resCheck = $stmt->get_result();
$countRow = $resCheck->fetch_assoc();
$isUsed = $countRow['total'] > 0;

if ($isUsed) {
    // Jika sedang digunakan, tolak penghapusan
    echo "<script>alert('Kategori tidak bisa dihapus karena sedang digunakan oleh produk.'); window.location.href='category.php';</script>";
} else {
    // Hapus kategori
    $deleteQuery = "DELETE FROM category WHERE id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $categoryId);
    if ($stmt->execute()) {
        echo "<script>alert('Kategori berhasil dihapus.'); window.location.href='category.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus kategori. Silakan coba lagi.'); window.location.href='category.php';</script>";
    }
}

    // Query untuk menghapus kategori
    $sql = "DELETE FROM category WHERE id = $category_id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Kategori berhasil dihapus!'); window.location.href='category.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus kategori.'); window.location.href='category.php';</script>";
    }
} else {
    echo "<script>alert('ID kategori tidak ditemukan.'); window.location.href='category.php';</script>";
}

$conn->close();
?>
