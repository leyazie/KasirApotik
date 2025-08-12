<?php
session_start();

require 'vendor/autoload.php';
use Picqer\Barcode\BarcodeGeneratorPNG;

$generator = new BarcodeGeneratorPNG();

include('koneksi.php');

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit();
}

// Di bagian query produk, hapus kondisi yang memfilter stok dan exp di query utama
$queryProduk = "SELECT * FROM produk WHERE 1=1";

// Handle add_to_cart - perbaikan bagian ini
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_to_cart') {
    $barcode = mysqli_real_escape_string($conn, $_POST['barcode'] ?? '');
    
    // First try to find by barcode
    $query = mysqli_query($conn, "SELECT * FROM produk WHERE barcode = '$barcode' LIMIT 1");
    
    // If not found by barcode, try by ID
    if (mysqli_num_rows($query) === 0) {
        $productId = intval($barcode);
        $query = mysqli_query($conn, "SELECT * FROM produk WHERE id = $productId LIMIT 1");
    }

    if ($row = mysqli_fetch_assoc($query)) {
        // Cek stok dan tanggal kadaluarsa
        $isExpired = (!empty($row['exp']) && strtotime($row['exp']) < time());
        $isOutOfStock = ($row['qty'] <= 0);

        if ($isExpired) {
            echo json_encode(['success' => false, 'message' => 'Produk sudah kadaluarsa']);
            exit;
        }

        if ($isOutOfStock) {
            echo json_encode(['success' => false, 'message' => 'Stok produk habis']);
            exit;
        }

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $pid = $row['id'];
        
        // Cek apakah stok cukup untuk ditambahkan
        $requestedQty = (isset($_SESSION['cart'][$pid])) ? $_SESSION['cart'][$pid]['qty'] + 1 : 1;
        if ($requestedQty > $row['qty']) {
            echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi']);
            exit;
        }

        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['qty'] += 1;
        } else {
            $_SESSION['cart'][$pid] = [
                'id' => $row['id'],
                'name' => $row['product_name'],
                'price' => $row['selling_price'],
                'image' => $row['image'],
                'qty' => 1,
                'barcode' => $row['barcode']
            ];
        }
        
        // Update stok di database (dikurangi 1)
        $updateQuery = "UPDATE produk SET qty = qty - 1 WHERE id = $pid";
        $updateResult = mysqli_query($conn, $updateQuery);
        
        if (!$updateResult) {
            // Jika gagal update stok, batalkan penambahan ke keranjang
            if (isset($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid]['qty'] -= 1;
                if ($_SESSION['cart'][$pid]['qty'] <= 0) {
                    unset($_SESSION['cart'][$pid]);
                }
            }
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate stok: ' . mysqli_error($conn)]);
            exit;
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
    /* CSS sama seperti sebelumnya */
    :root {
      --mint: #ACE1AF;
      --dark-green: #355E3B;
      --white: #ffffff;
      --light-gray: #f9f9f9;
      --shadow: rgba(0, 0, 0, 0.05);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Poppins', sans-serif; background-color: var(--light-gray); color: #333; }
    .navbar { display: flex; align-items: center; justify-content: space-between; background-color: var(--dark-green); padding: 12px 24px; box-shadow: 0 2px 10px var(--shadow); color: var(--white); position: sticky; top: 0;z-index: 1000;}
    /* Container filter tetap di bawah navbar */
    .filter-bar { position: sticky; top: 60px; /* sesuaikan tinggi navbar */ z-index: 999; background-color: var(--light-gray); padding: 10px 0; box-shadow: 0 2px 6px rgba(0,0,0,0.05);}

    .brand { display: flex; align-items: center; gap: 12px; }
    .brand img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--mint); }
    .brand span { font-size: 18px; font-weight: 600; }
    .nav-items { display: flex; justify-content: center; gap: 25px; flex: 1; margin-left: 50px; }
    .nav-items a { color: var(--white); text-decoration: none; font-weight: 500; font-size: 15px; transition: opacity 0.2s ease; }
    .nav-items a:hover, .nav-items .active { opacity: 0.8; text-decoration: underline; }
    .user-info { display: flex; align-items: center; gap: 12px; }
    .role { background-color: var(--mint); color: var(--dark-green); font-weight: 500; padding: 4px 10px; border-radius: 20px; font-size: 13px; }
    .logout { background-color: #e74c3c; color: white; padding: 8px 16px; border: none; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: background-color 0.2s; }
    .logout:hover { background-color: #c0392b; }
    .main-content { padding: 30px; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 20px; margin-top: 30px; }
    .product-card { background-color: white; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.08); overflow: hidden; transition: transform 0.2s; display: flex; flex-direction: column; }
    .product-card:hover { transform: translateY(-4px); }
    .product-card img { width: 100%; height: 180px; object-fit: cover; border-bottom: 1px solid #eee; }
    .product-info {
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 4px; /* jarak antar elemen lebih rapat */
    }

    .product-info h4 {
    margin: 0;
    font-size: 14px; /* nama produk lebih kecil */
    font-weight: 600;
    color: #2c3e50;
    line-height: 1.3;
    }

    .product-info .price {
    color: #e67e22;
    font-weight: bold;
    font-size: 13px;
    }

    .product-info p {
    font-size: 12px; /* stok & exp lebih kecil */
    margin: 0;
    line-height: 1.4;
    }

    .product-info .category {
    background-color: var(--mint);
    color: var(--dark-green);
    display: inline-block;
    padding: 2px 8px;
    font-size: 11px;
    border-radius: 6px;
    font-weight: 500;
    }

    .product-info .barcode-container {
    text-align: center;
    margin-top: 4px;
    }

    .product-info .barcode-container img {
    max-width: 100%;
    height: 40px; /* barcode lebih kecil */
    }

    .product-info .barcode-container div {
    font-size: 11px;
    color: #555;
    }

        .product-card {
        position: relative;
    }
    .add-to-cart-btn {
    background-color: var(--mint);
    color: var(--dark-green);
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 25px;
    font-size: 14px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 6px var(--shadow);
    transition: all 0.2s ease;
    }

    .add-to-cart-btn:hover {
    background-color: #9cd69f;
    transform: translateY(-2px);
    }

    .add-to-cart-btn i {
    font-size: 16px;
    }


    .product-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 8px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .product-card:hover .product-actions {
        opacity: 1;
    }

    .product-actions a, .product-actions button {
        background: rgba(255, 255, 255, 0.8);
        border: none;
        border-radius: 6px;
        padding: 6px;
        cursor: pointer;
        color: #333;
        font-size: 14px;
        transition: background 0.2s ease;
    }

    .product-actions a:hover, .product-actions button:hover {
        background: rgba(255, 255, 255, 1);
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
        <input type="text" name="search_name" placeholder="Cari Nama Produk" value="<?= htmlspecialchars($_GET['search_name'] ?? '') ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">

        <select name="search_category" style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
            <option value="">Pilih Kategori</option>
            <?php
            mysqli_data_seek($queryKategori, 0);
            while ($kategori = mysqli_fetch_assoc($queryKategori)): 
            ?>
                <option value="<?= $kategori['id'] ?>" <?= (($_GET['search_category'] ?? '') == $kategori['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kategori['category']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="min_price" placeholder="Harga Min" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
        <input type="number" name="max_price" placeholder="Harga Max" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
        <button type="submit" style="background-color: var(--dark-green); color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer;">
            <i class="fas fa-search"></i> Cari
        </button>

        <button type="button" onclick="window.location.href='keranjang_kasir.php'" 
            style="background-color: var(--mint); color: var(--dark-green); padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; position: relative;">
            <i class="fas fa-shopping-cart"></i>
            <span id="cart-count" style="
                position: absolute;
                top: -6px;
                right: -6px;
                background: red;
                color: white;
                font-size: 12px;
                font-weight: bold;
                padding: 2px 6px;
                border-radius: 50%;
                display: none;
            ">0</span>
        </button>
</div>

    <!-- Grid produk -->
    <div class="product-grid">
        <?php while ($row = mysqli_fetch_assoc($result)):
               $isExpired = (!empty($row['exp']) && strtotime($row['exp']) < time());
               $isOutOfStock = ($row['qty'] <= 0); ?>
            <div class="product-card">
    <div class="product-actions">
        <!-- Tombol Edit -->
        <a href="edit_product_kasir.php?id=<?= $row['id'] ?>" title="Edit Produk">
            <i class="fas fa-pencil-alt"></i>
        </a>
        <!-- Tombol Hapus hanya jika expired atau stok habis -->
        <?php if ($isExpired || $isOutOfStock): ?>
            <form action="delete_product_kasir.php" method="POST" onsubmit="return confirm('Yakin hapus produk ini?');" style="margin:0;">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button type="submit" title="Hapus Produk">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        <?php endif; ?>
    </div>
    
    <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>">
    <div class="product-info">
        <h4><?= htmlspecialchars($row['product_name']) ?></h4>
        <p class="price">Rp<?= number_format($row['selling_price'], 0, ',', '.') ?></p>
        <p><strong>Stok:</strong> <?= $row['qty'] ?></p>
        <p><strong>Exp:</strong> 
            <?php if ($isExpired): ?>
                <span style="text-decoration: line-through; color: #888;">
                    <?= $row['exp'] ?>
                </span>
                <span style="color:red; font-weight:bold; margin-left:6px;">
                    Product Expired
                </span>
            <?php else: ?>
                <?= $row['exp'] ?: '-' ?>
            <?php endif; ?>
        </p>

        <p class="category"><?= getCategory($row['fid_category']) ?></p>
        <div class="barcode-container">
        <img src="data:image/png;base64,<?= base64_encode($generator->getBarcode($row['barcode'], $generator::TYPE_CODE_128)) ?>" alt="Barcode">
        <div><?= htmlspecialchars($row['barcode']) ?></div>
        </div>
        <button class="add-to-cart-btn" onclick="addToCart('<?php echo $row['barcode']; ?>')" 
            <?php echo ($isOutOfStock || $isExpired) ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : ''; ?>>
            <i class="fas fa-shopping-cart"></i> 
            <?php echo ($isOutOfStock) ? 'Stok Habis' : (($isExpired) ? 'Kadaluarsa' : 'Masukkan ke Keranjang'); ?>
        </button>

    </div>
</div>
        <?php endwhile; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk update jumlah keranjang
    function updateCartCount() {
        fetch('get_cart_count.php')
            .then(res => res.json())
            .then(data => {
                const count = data.count || 0;
                const badge = document.getElementById('cart-count');
                badge.textContent = count;
                badge.style.display = count > 0 ? 'inline-block' : 'none';
            })
            .catch(err => console.error('Error:', err));
    }

    // Panggil pertama kali saat halaman dimuat
    updateCartCount();

    // Fungsi untuk tambah ke keranjang
    window.addToCart = function(productBarcode) {
        fetch('', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'add_to_cart',
                barcode: productBarcode
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateCartCount();
                // Animasi bounce
                const cartBtn = document.querySelector('#cart-count').parentElement;
                cartBtn.classList.add('cart-bounce');
                setTimeout(() => cartBtn.classList.remove('cart-bounce'), 300);
                
                // Notifikasi sukses
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Produk telah ditambahkan ke keranjang',
                    timer: 1000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message || 'Gagal menambahkan ke keranjang'
                });
            }
        })
        .catch(err => {
            console.error('Error:', err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat menambahkan ke keranjang'
            });
        });
    };
});

// Tambahkan animasi bounce ke CSS
const style = document.createElement('style');
style.textContent = `
@keyframes cartBounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.3); }
}
.cart-bounce {
    animation: cartBounce 0.3s ease;
}
`;
document.head.appendChild(style);
</script>

<!-- Tambahkan SweetAlert2 untuk notifikasi -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
