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
    mysqli_query($conn, "DELETE FROM member WHERE id='$id'");
    header("Location: member_kasir.php");
    exit;
}
 

$conn->close();
?>
