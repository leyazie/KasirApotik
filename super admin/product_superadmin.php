<?php
session_start();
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
    .product-info { padding: 16px; display: flex; flex-direction: column; gap: 6px; }
    .product-info h4 { margin: 0; font-size: 16px; font-weight: 600; color: #2c3e50; }
    .product-info .price { color: #e67e22; font-weight: bold; font-size: 14px; }
    .product-info .category { background-color: var(--mint); color: var(--dark-green); display: inline-block; padding: 4px 10px; font-size: 12px; border-radius: 6px; font-weight: 500; }
    .product-info .desc { font-size: 13px; color: #555; margin-top: 4px; }
    .product-card {
    position: relative;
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
        <img src="foto/Crips.png" alt="Logo">
        <span>BettyCare</span>
    </div>
    <div class="nav-items">
        <a href="dashboard_superadmin.php">Dashboard</a>
        <a href="superadmin.php">Admin</a>
        <a href="member_superadmin.php">Member</a>
        <a href="category_superadmin.php">Kategori</a>
        <a class="active" href="product_superadmin.php">Produk</a>
        <a href="laporan_superadmin.php">Laporan</a>
    </div>
    <div class="user-info">
        <span class="role">Super Admin</span>
        <button class="logout" onclick="window.location.href='logout_superadmin.php';">Logout</button>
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

        <button type="submit" style="background-color: var(--dark-green); color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer;">Cari</button>
        <a href="add_productsuperadmin.php" style="background-color: var(--dark-green); color: white; padding: 8px 16px; text-decoration: none; font-weight: 500; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);"
        onmouseover="this.style.backgroundColor='#2e4e30'" onmouseout="this.style.backgroundColor='var(--dark-green)'">+ Tambah Produk</a>
    </form>
</div>




    <!-- Grid produk -->
    <div class="product-grid">
        <?php while ($row = mysqli_fetch_assoc($result)):
               $isExpired = (!empty($row['exp']) && strtotime($row['exp']) < time());
               $isOutOfStock = ($row['qty'] <= 0); ?>
            <div class="product-card">
    <div class="product-actions">
        <!-- Tombol Edit -->
        <a href="edit_productsuperadmin.php?id=<?= $row['id'] ?>" title="Edit Produk">
            <i class="fas fa-pencil-alt"></i>
        </a>
        
        <!-- Tombol Hapus hanya jika expired atau stok habis -->
        <?php if ($isExpired || $isOutOfStock): ?>
            <form action="delete_productsuperadmin.php" method="POST" onsubmit="return confirm('Yakin hapus produk ini?');" style="margin:0;">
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
        <p><strong>Barcode:</strong> <?= $row['barcode'] ?></p>
        <p class="desc"><?= htmlspecialchars($row['description'] ?? '-') ?></p>
    </div>
</div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
