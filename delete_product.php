<?php
session_start();
include('koneksi.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $getImageQuery = "SELECT image FROM products WHERE id = ?";
    $stmtImg = $conn->prepare($getImageQuery);
    $stmtImg->bind_param("i", $id);
    $stmtImg->execute();
    $resultImg = $stmtImg->get_result();

    if ($resultImg->num_rows > 0) {
        $imageData = $resultImg->fetch_assoc();
        $imagePath = 'uploads/' . basename($imageData['image']);

        $deleteQuery = "DELETE FROM products WHERE id = ?";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            if (!isset($_SESSION['deleted_products'])) {
                $_SESSION['deleted_products'] = [];
            }
            $_SESSION['deleted_products'][] = $id;

            // Redirect ke halaman keranjang agar session terbaca dan localStorage terupdate
            header("Location: product.php?message=deleted");
            exit;
        } else {
            echo "Gagal menghapus produk.";
        }
    } else {
        echo "Produk tidak ditemukan.";
    }
} else {
    echo "ID tidak valid.";
}
?>