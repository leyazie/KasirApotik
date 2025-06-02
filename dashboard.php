<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Data Barang = total semua produk yang ada
$result = mysqli_query($conn, "SELECT COUNT(*) as total_products FROM products");
$row = mysqli_fetch_assoc($result);
$total_products = $row['total_products'];

// Barang Masuk = total stok produk yang ada (jika tidak ada tabel barang_masuk)
$result = mysqli_query($conn, "SELECT SUM(qty) as total_barang_masuk FROM products");
$row = mysqli_fetch_assoc($result);
$total_barang_masuk = $row['total_barang_masuk'] ?? 0;

// Barang Keluar = total produk yang sudah keluar (terjual/checkout)
$result = mysqli_query($conn, "SELECT SUM(td.quantity) as total_barang_keluar FROM transaction_details td");
$row = mysqli_fetch_assoc($result);
$total_barang_keluar = $row['total_barang_keluar'] ?? 0;

// Total Transaksi = total transaksi yang sudah terjadi
$result = mysqli_query($conn, "SELECT COUNT(*) as total_transaksi FROM transactions");
$row = mysqli_fetch_assoc($result);
$total_transaksi = $row['total_transaksi'];

// Ambil data keuntungan per bulan
$result = mysqli_query($conn, "SELECT MONTH(date) as bulan, YEAR(date) as tahun, SUM(total_price) as keuntungan FROM transactions GROUP BY YEAR(date), MONTH(date) ORDER BY tahun, bulan");
$profit_data = [];
$profit_labels = [];
while ($row = mysqli_fetch_assoc($result)) {
    $profit_data[] = (int)$row['keuntungan'];
    $profit_labels[] = $row['bulan'] . '-' . $row['tahun'];
}

// Ambil data barang terbeli

$product_data = [];
$product_labels = [];
while ($row = mysqli_fetch_assoc($result)) {
    $product_data[] = (int)$row['total_terbeli'];
    $product_labels[] = $row['product_name'];
}

// Statistik keuntungan per bulan (12 bulan terakhir)
$profit_labels = [];
$profit_data = [];
$res = mysqli_query($conn, "
    SELECT DATE_FORMAT(date, '%b %Y') as bulan, SUM(total_price) as total
    FROM transactions
    GROUP BY DATE_FORMAT(date, '%b %Y')
    ORDER BY MIN(date) DESC
    LIMIT 12
");
$temp = [];
while ($r = mysqli_fetch_assoc($res)) {
    $temp[] = $r;
}
$temp = array_reverse($temp); // urutkan dari bulan lama ke baru
foreach ($temp as $r) {
    $profit_labels[] = $r['bulan'];
    $profit_data[] = (int)$r['total'];
}

// Statistik barang terbeli (top 6 produk)
$product_labels = [];
$product_data = [];
$res = mysqli_query($conn, "
    SELECT p.product_name, SUM(td.quantity) as terjual
    FROM transaction_details td
    JOIN products p ON td.fid_product = p.id
    GROUP BY td.fid_product
    ORDER BY terjual DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($res)) {
    $product_labels[] = $r['product_name'];
    $product_data[] = (int)$r['terjual'];
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    display: flex;
    background-color: #eef3e3;
}

.sidebar {
    width: 250px;
    background-color: #A7B49E;
    height: 100vh;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
}

.logo h2 {
    color: white;
    text-align: center;
    margin-bottom: 20px;
}

.profile {
    text-align: center;
}

.profile img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    border: 2px solid white;
}

.profile-name {
    font-weight: bold;
    color: white;
    margin-top: 10px;
}

nav {
    margin-top: 20px;
}

.menu-btn {
    width: 100%;
    padding: 10px;
    border: none;
    background-color: #dce3d1;
    color: #2f3e24;
    font-size: 16px;
    text-align: left;
    margin-bottom: 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.menu-btn:hover, .menu-btn.active {
    background-color: #BAC1AF;
    color: white;
}

.logout-btn {
    width: 100%;
    padding: 10px;
    border: none;
    background-color: #d9534f;
    color: white;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: auto;
}
    /* Dropdown Button */
    .dropdown {
            position: relative;
            display: inline-block;
        }

    .dropdown-btn {
        width: 235%;
        padding: 10px;
        height: 40px; /* Same height as the other buttons */
        border: none;
        background-color: #dce3d1;
        color: #2f3e24;
        font-size: 16px;
        text-align: left;
        margin-bottom: 10px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .dropdown-btn:hover, .dropdown-btn.active {
        background-color: #BAC1AF;
        color: white;
        
    }
    /* Dropdown Content */
    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #A7B49E;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        border-radius: 8px;
        overflow: hidden;
    }

    /* Links inside the dropdown */
    .dropdown-content a {
        color: white;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        transition: background-color 0.3s ease;
    }

    .dropdown-content a:hover {
        background-color: #BAC1AF;
        
    }

    /* Show the dropdown menu when hovering */
    .dropdown:hover .dropdown-content {
        display: block;
        
        
    }
.logout-btn:hover {
    background-color: darkred;
}

.main-content {
    margin-left: 270px;
    padding: 20px;
    width: 100%;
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

.stats {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.stat-box {
    background-color: #4a5860;
    color: white;
    padding: 20px;
    text-align: center;
    width: 22%;
    border-radius: 8px;
}

.data-member {
    background-color: #dce3d1;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
}

.header-table {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.add-member {
    background-color: #f0ad4e;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.add-member:hover {
    background-color: #d78c3a;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    border-bottom: 1px solid #728063;
    padding: 10px;
    text-align: left;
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
</style>
<body>
    
    <div class="sidebar">
        <div class="logo">
            <h2>CrispJoy</h2>
        </div>
        <div class="profile">
        <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['image'])): ?>
            <img src="uploads/<?php echo $_SESSION['image']; ?>" width="70" alt="Profile Picture">
            <p class="profile-name"><?php echo $_SESSION['username']; ?></p>
        <?php else: ?>
            <img src="foto/aIMMee.jpg" width="70" alt="Profile Picture">
            <p class="profile-name">Guest</p>
        <?php endif; ?>
        </div>

        <nav>
            <button class="menu-btn active" onclick="window.location.href='dashboard.php';">Dashboard</button>
            <button class="menu-btn" onclick="window.location.href='member.php';">Member</button>
            <button class="menu-btn" onclick="window.location.href='admin.php';">Admin</button>
            <button class="menu-btn" onclick="window.location.href='category.php';">Category</button>
            <button class="menu-btn" onclick="window.location.href='product.php';">Product</button>
            <div class="dropdown">
        <button class="menu-btn dropdown-btn" onclick="window.location.href='transaksi_lama.php';">Transaksi <i class="fas fa-chevron-down"></i></button>
        <div class="dropdown-content">
            <a href="transaksi.php">+ Transaksi Baru</a>
        </div>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php';">LOGOUT</button>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Dashboard</h2>
        </div>

       <div class="stats">
            <div class="stat-box"> <p>Data Barang</p> <h3><?= $total_products ?></h3> </div>
            <div class="stat-box"> <p>Barang Masuk</p> <h3><?= $total_barang_masuk ?></h3> </div>
            <div class="stat-box"> <p>Barang Keluar</p> <h3><?= $total_barang_keluar ?></h3> </div>
            <div class="stat-box"> <p>Total Transaksi</p> <h3><?= $total_transaksi ?></h3> </div>
        </div>

        <!-- Statistik Diagram -->
<div style="margin-top:40px; display:flex; gap:40px; flex-wrap:wrap;">
    <div style="flex:1; min-width:320px;">
        <h3 style="text-align:center;">Keuntungan per Bulan</h3>
        <canvas id="profitChart" height="120"></canvas>
    </div>
    <div style="flex:1; min-width:320px;">
        <h3 style="text-align:center;">Barang Terbeli</h3>
        <canvas id="productPie" height="120"></canvas>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dari PHP ke JS
const profitLabels = <?= json_encode($profit_labels) ?>;
const profitData = <?= json_encode($profit_data) ?>;
const productLabels = <?= json_encode($product_labels) ?>;
const productData = <?= json_encode($product_data) ?>;

// Bar Chart: Keuntungan per Bulan
new Chart(document.getElementById('profitChart'), {
    type: 'bar',
    data: {
        labels: profitLabels,
        datasets: [{
            label: 'Keuntungan (Rp)',
            data: profitData,
            backgroundColor: '#4CAF50'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Pie Chart: Barang Terbeli
new Chart(document.getElementById('productPie'), {
    type: 'pie',
    data: {
        labels: productLabels,
        datasets: [{
            data: productData,
            backgroundColor: [
                '#4CAF50', '#FF9800', '#2196F3', '#E91E63', '#FFC107', '#9C27B0', '#009688', '#795548'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
    </div>
    
</body>
</html>
