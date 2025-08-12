<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'vendor/autoload.php';
use Picqer\Barcode\BarcodeGeneratorPNG;

$generator = new BarcodeGeneratorPNG();

include('koneksi.php');

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit();
}

// Handle add_to_cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_to_cart') {
    $barcode = mysqli_real_escape_string($conn, $_POST['barcode'] ?? '');
    $query = mysqli_query($conn, "SELECT * FROM produk WHERE barcode = '$barcode' LIMIT 1");
    if ($row = mysqli_fetch_assoc($query)) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $pid = $row['id'];
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['qty'] += 1;
        } else {
            $_SESSION['cart'][$pid] = [
                'id' => $row['id'],
                'name' => $row['product_name'],
                'price' => $row['selling_price'],
                'image' => $row['image'],
                'qty' => 1
            ];
        }
        echo json_encode(['success' => true, 'produk' => $_SESSION['cart'][$pid]]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    }
    exit;
}

// Fungsi untuk ambil nama kategori dari ID
function getCategory($categoryId) {
    global $conn;
    $stmt = $conn->prepare("SELECT category FROM category WHERE id = ?");
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();
    return $category ? $category['category'] : 'Unknown';
}

// Ambil kategori untuk form tambah produk
$queryKategori = mysqli_query($conn, "SELECT * FROM category");

// Ambil filter
$searchName     = mysqli_real_escape_string($conn, $_GET['search_name'] ?? '');
$searchCategory = mysqli_real_escape_string($conn, $_GET['search_category'] ?? '');
$minPrice       = mysqli_real_escape_string($conn, $_GET['min_price'] ?? '');
$maxPrice       = mysqli_real_escape_string($conn, $_GET['max_price'] ?? '');

// Buat query base
$queryProduk = "SELECT * FROM produk WHERE 1=1";

// Filter nama
if ($searchName) {
    $queryProduk .= " AND product_name LIKE '%$searchName%'";
}

// Filter kategori
if ($searchCategory) {
    $queryProduk .= " AND fid_category = '$searchCategory'";
}

// Filter harga min
if ($minPrice !== '') {
    $queryProduk .= " AND selling_price >= '$minPrice'";
}

// Filter harga max
if ($maxPrice !== '') {
    $queryProduk .= " AND selling_price <= '$maxPrice'";
}

// Eksekusi query
$result = mysqli_query($conn, $queryProduk);


?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - BettyCare</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --mint: #ACE1AF;
      --dark-green: #355E3B;
      --white: #ffffff;
      --light-gray: #f9f9f9;
      --shadow: rgba(0, 0, 0, 0.05);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--light-gray);
      color: #333;
    }

    .navbar { display: flex; align-items: center; justify-content: space-between; background-color: var(--dark-green); padding: 12px 24px; box-shadow: 0 2px 10px var(--shadow); color: var(--white); position: sticky; top: 0;z-index: 1000;}
    /* Container filter tetap di bawah navbar */
    .filter-bar { position: sticky; top: 60px; /* sesuaikan tinggi navbar */ z-index: 999; background-color: var(--light-gray); padding: 10px 0; box-shadow: 0 2px 6px rgba(0,0,0,0.05);}


    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--mint);
    }

    .brand span {
      font-size: 18px;
      font-weight: 600;
    }

    .nav-items {
      display: flex;
      justify-content: center;
      gap: 25px;
      flex: 1;
      margin-left: 50px;
    }

    .nav-items a {
      color: var(--white);
      text-decoration: none;
      font-weight: 500;
      font-size: 15px;
      transition: opacity 0.2s ease;
    }

    .nav-items a:hover,
    .nav-items .active {
      opacity: 0.8;
      text-decoration: underline;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .role {
      background-color: var(--mint);
      color: var(--dark-green);
      font-weight: 500;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 13px;
    }

    .logout {
      background-color: #e74c3c;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .logout:hover {
      background-color: #c0392b;
    }

    .main-content {
      padding: 30px;
    }
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background-color: #A7B49E;
        border-radius: 5px;
        color: white;
    }
    .breadcrumb {
        font-size: 25px;
        color: white;
    }
    .product-container {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;  /* Mengurangi gap lebih kecil */
    }

    .product-card {
        background-color: white;
        padding: 8px; /* Mengurangi padding agar lebih kecil */
        width: 15%; /* Mengurangi lebar produk untuk lebih rapat */
        text-align: center;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        margin-bottom: 10px; /* Mengurangi jarak antar baris */
    }
    .product-card:hover {
        transform: scale(1.05);
    }

    .product-card img {
        width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .product-card h3 {
        font-size: 13px;  /* Ukuran teks lebih kecil */
        margin-top: 8px;
        color: #333;
    }

    .product-card p {
        font-size: 11px; /* Mengurangi ukuran teks untuk harga dan stok */
        margin: 4px 0;
        color: #728063;
    }

    .product-card .price {
        font-size: 14px; /* Harga sedikit lebih besar dari stok */
        font-weight: bold;
        color: #4CAF50;
    }

    .product-card .stock {
        font-size: 11px; /* Ukuran stok lebih kecil */
        color: #FF5722;
    }
    .product-card .description {
        font-size: 10px;
        color: #333;
        margin-top: 5px;
        text-align: center; /* Ini untuk menengahkan teks */
        padding: 5px;
        height: 30px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .product-card button {
    background-color: #4CAF50;
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 8px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
}

.product-card button:hover {
    background-color: #388E3C;
    transform: scale(1.05);
}

.product-card button:active {
    background-color: #2E7D32;
}

.product-card button.added {
    background-color: #FF5722;
    color: white;
    transform: scale(1.05);
}

.product-card button.added .fa-check {
    display: inline;
}

.product-card button .fa-check {
    display: none;
}

.product-card button .fa-cart-plus {
    display: inline;
}

@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 87, 34, 0.7);
    }
    70% {
        transform: scale(1.1);
        box-shadow: 0 0 20px 10px rgba(255, 87, 34, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 87, 34, 0);
    }
}

.product-card button.added.pulsing {
    animation: pulse 0.6s ease-out;
}
    .data-category {
        background-color: #dce3d1;
        padding: 20px;
        border-radius: 10px;
        margin-top: 10px;
    }
    .add-category {
        background-color: #f0ad4e;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .add-category:hover {
        background-color: #d78c3a;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-top: 20px;
    }
    th {
        background-color: #eef3e3;
        font-size: 10px; /* judul kolom lebih kecil */
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-top: 20px;
    }
    th, td {
        border-bottom: 1px solid #728063;
        padding: 6px;
        text-align: left;
        font-size: 10px;
        vertical-align: middle;
    }

    td img {
        width: 40px;
        height: auto;
    }

    .btn-edit, .btn-hapus {
        padding: 3px 6px;
        font-size: 10px;
    }
    th {
        background-color: #eef3e3;
    }
    .btn-edit {
        background-color: #5cb85c;
        color: white;
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .btn-hapus {
        background-color: #d9534f;
        color: white;
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .breadcrumb a {
            color: white;
            text-decoration: none;
            font-weight: bold;
    }
    .breadcrumb a:hover {
            text-decoration: underline;
    }
    .cart-icon {
        position: relative;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }
    .cart-count {
        position: absolute;
        top: -10px;
        right: -10px;
        background-color: #FF5722;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        text-align: center;
        font-size: 12px;
        font-weight: bold;
    }
    .cart-total {
    position: absolute;
    top: -10px;
    right: -40px;
    background-color: #FF5722;
    color: white;
    border-radius: 15px;
    padding: 3px 10px;
    font-size: 12px;
    font-weight: bold;
    white-space: nowrap;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}
.cart-notification {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #4CAF50;
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    font-size: 14px;
    display: none;
    opacity: 0;
    transition: opacity 0.5s ease, transform 0.5s ease;
    z-index: 9999;
    transform: translateY(50px);
}

.cart-notification.show {
    display: block;
    opacity: 1;
    transform: translateY(0);
}

  </style>
</head>
<body>

<div class="navbar">
    <div class="brand">
        <img src="uploads/Crips.png" alt="Logo">
        <span>BettyCare</span>
    </div>
    <div class="nav-items">
        <a href="dashboard_kasir.php">Dashboard</a>
        <a href="kasir.php">Admin</a>
        <a href="member_kasir.php">Member</a>
        <a class="active" href="product_kasir.php">Keranjang</a>
        <a href="laporan_kasir.php">Laporan</a>
    </div>
    <div class="user-info">
        <span class="role">Kasir</span>
        <button class="logout" onclick="window.location.href='logout_kasir.php';">Logout</button>
    </div>
</div>

<div class="main-content">
    <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Data Produk</h2>
    </div>

    <div class="filter-bar">
        <form method="GET" style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="search_name" placeholder="Cari Nama Produk"
                value="<?= htmlspecialchars($_GET['search_name'] ?? '') ?>"
                style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">

            <select name="search_category" style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
                <option value="">Pilih Kategori</option>
                <?php while ($kategori = mysqli_fetch_assoc($queryKategori)): ?>
                    <option value="<?= $kategori['id'] ?>" <?= (($_GET['search_category'] ?? '') == $kategori['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($kategori['category']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="number" name="min_price" placeholder="Harga Min"
                value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>"
                style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
            <input type="number" name="max_price" placeholder="Harga Max"
                value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"
                style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">

            <button type="submit"
                    style="background-color: var(--dark-green); color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer;">
                <i class="fas fa-search"></i> Cari
            </button>

            <button onclick="window.location.href='transaksi_lama.php';" style="background: none; border: none; cursor: pointer; position: relative;">
            <i class="fas fa-shopping-cart cart-icon"></i>
                <span id="cart-count" class="cart-count">0</span>
            </button>
        </form>
    </div>
            </div>
            <div class="product-container">
         <?php
        include('koneksi.php');

        // Ambil data produk
        $query = "SELECT * FROM produk";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $productId = htmlspecialchars($row['id']);
                $productName = htmlspecialchars($row['product_name']);
                $productPrice = htmlspecialchars($row['selling_price']);
                $productImage = htmlspecialchars($row['image']);
                $productQty = htmlspecialchars($row['qty']);
                $productDescription = htmlspecialchars($row['description']);
                $productExp = htmlspecialchars($row['exp']);
                $isExpired = ($productExp && strtotime($productExp) < strtotime(date('Y-m-d')));

                echo "<div class='product-card'>";
                echo "<img src='" . $productImage . "' alt='Product Image'>";
                echo "<h3>" . $productName . "</h3>";
                echo "<p class='price'>Rp " . number_format($productPrice, 0, ',', '.') . "</p>";
                echo "<p class='stock'>Stok: " . $productQty . "</p>";
                echo "<p class='description'>" . $productDescription . "</p>";
                // Add the button with an onclick event to call addToCart with relevant parameters
                echo "<button id='btn-$productId' onclick=\"addToCart('$productId', '$productName', '$productPrice', '$productImage', '$productExp')\" ".($isExpired ? "disabled style='background:#ccc;cursor:not-allowed;'" : "").">
                <i class='fas fa-cart-plus'></i> Tambah ke Keranjang
                <i class='fas fa-check'></i>
            </button>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align: center;'>Tidak ada produk tersedia.</p>";
        }
        ?>

    <script>
        function addToCart(productId, productName, productPrice, productImage) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            // Cek apakah produk sudah ada di keranjang
            const existingItemIndex = cart.findIndex(item => item.id === productId);
            
            if (existingItemIndex !== -1) {
                // Tambahkan jumlah jika produk sudah ada
                cart[existingItemIndex].quantity += 1;
            } else {
                // Tambahkan produk baru jika belum ada
                cart.push({
                    id: productId,
                    name: productName,
                    price: parseFloat(productPrice),
                    image: productImage,
                    quantity: 1
                });
            }
            
            // Simpan kembali ke localStorage
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // Notifikasi sukses
            alert(productName + ' telah ditambahkan ke keranjang!');
            
            // Update jumlah di ikon keranjang secara langsung
            updateCartCount();
            
            // Tambahkan animasi untuk efek tambah ke keranjang
            const btn = document.getElementById(`btn-${productId}`);
            btn.classList.add('added', 'pulsing');
            setTimeout(() => btn.classList.remove('pulsing'), 600);
        }

        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const totalUniqueItems = cart.length;
            
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) cartCountElement.textContent = totalUniqueItems;
        }

        // Panggil saat halaman dimuat
        window.onload = function() {
            updateCartCount();
        }
    </script>

        </div>
    </div>
    <div id="cart-notification" class="cart-notification">
    <span id="notification-message"></span>
        <script>
function showCartNotification(message) {
    const notification = document.getElementById('cart-notification');
    const messageElement = document.getElementById('notification-message');
    messageElement.textContent = message;
    
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalUniqueItems = cart.length;
    
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) cartCountElement.textContent = totalUniqueItems;
}

function addToCart(productId, productName, productPrice, productImage, productExp) {
    // Cek expired
    if (productExp) {
        const expDate = new Date(productExp);
        const now = new Date();
        now.setHours(0,0,0,0);
        if (expDate < now) {
            alert('Produk ini sudah expired!');
            return;
        }
    }

    let stockElem = document.querySelector(`#btn-${productId}`).parentElement.querySelector('.stock');
    let currentStock = parseInt(stockElem.textContent.replace('Stok: ', ''));

    if (currentStock <= 0) {
        alert('Stok produk sudah habis!');
        return;
    }

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existingItemIndex = cart.findIndex(item => item.id === productId);

    if (existingItemIndex !== -1 && cart[existingItemIndex].quantity >= 5) {
        alert(`Maksimal 5 produk ${productName} dapat ditambahkan ke keranjang.`);
        return;
    }

    // Update stok di database
    fetch('update_stock.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `productId=${encodeURIComponent(productId)}&quantity=1`
    })
    .then(response => response.text())
    .then(data => {
        // Update localStorage cart
        if (existingItemIndex !== -1) {
            cart[existingItemIndex].quantity += 1;
        } else {
            cart.push({
                id: productId,
                name: productName,
                price: parseFloat(productPrice),
                image: productImage,
                quantity: 1,
                exp: productExp // simpan exp juga di cart
            });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        showCartNotification(`${productName} telah ditambahkan ke keranjang!`);

        // Animasi tombol
        const btn = document.getElementById(`btn-${productId}`);
        btn.classList.add('added', 'pulsing');
        setTimeout(() => btn.classList.remove('pulsing'), 600);

        // Update stok tampilan
        stockElem.textContent = `Stok: ${currentStock - 1}`;
    })
    .catch(error => {
        console.error('Gagal mengupdate stok:', error);
        alert('Terjadi kesalahan saat menambahkan produk.');
    });
}


window.onload = function() {
    updateCartCount();
};
</script>

    </div>
</body>
</html>
