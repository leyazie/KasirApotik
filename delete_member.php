<?php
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

// Hapus data admin
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cek apakah member masih punya transaksi
    $cek = $conn->prepare("SELECT COUNT(*) FROM transactions WHERE fid_member = ?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $cek->bind_result($jumlah);
    $cek->fetch();
    $cek->close();

    if ($jumlah > 0) {
        echo "<script>alert('Tidak bisa menghapus member karena masih ada transaksi terkait!'); window.location.href='member.php';</script>";
    } else {
        $deleteSql = "DELETE FROM member WHERE id = ?";
        $stmt = $conn->prepare($deleteSql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "<script>alert('Member berhasil dihapus!'); window.location.href='member.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus member!');</script>";
        }
        $stmt->close();
    }
}
$conn->close();
?>
