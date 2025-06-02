<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Kalau belum login, kita kembalikan response JSON error
    echo json_encode(['success' => false, 'message' => 'Tidak terautentikasi']);
    exit();
}

include('koneksi.php');

// Penanganan POST untuk add_to_cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_to_cart') {
    $barcode = $_POST['barcode'] ?? '';
    $barcode = mysqli_real_escape_string($conn, $barcode);

    // Cari produk berdasarkan barcode
    $query = mysqli_query($conn, "SELECT * FROM products WHERE barcode = '$barcode' LIMIT 1");
    if ($row = mysqli_fetch_assoc($query)) {
        // Kirim data produk ke frontend
        echo json_encode([
            'success' => true,
            'product' => [
                'id' => $row['id'],
                'name' => $row['product_name'],
                'price' => $row['selling_price'],
                'image' => $row['image'],
                'qty' => $row['qty']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
    }
    exit;
}
// --- SELESAI BAGIAN TAMBAHAN --- //

// Fungsi untuk ambil nama kategori dari ID
function getCategory($categoryId) {
    global $conn;
    $query = "SELECT category FROM category WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();
    return $category ? $category['category'] : 'Unknown';
}

// Ambil data produk
$query = "SELECT * FROM products";
$result = $conn->query($query);

// Biasanya di sini ada kode HTML untuk menampilkan daftar produk (tidak dicantumkan)
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Product</title>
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
        width: 235%;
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
    .breadcrumb {
        font-size: 14px;
        color: #728063;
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

    th, td {
        border-bottom: 1px solid #728063;
        padding: 6px;
        text-align: left;
        font-size: 10px; /* isi tabel kecil */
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
    .btn-hapus.disabled {
            background-color: #ccc !important;
            cursor: not-allowed !important;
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
            <button class="menu-btn" onclick="window.location.href='dashboard.php';">Dashboard</button>
            <button class="menu-btn" onclick="window.location.href='member.php';">Member</button>
            <button class="menu-btn" onclick="window.location.href='admin.php';">Admin</button>
            <button class="menu-btn" onclick="window.location.href='category.php';">Category</button>
            <button class="menu-btn active" onclick="window.location.href='product.php';">Product</button>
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
            <h2>Product</h2>
        </div>
        <div class="data-category">
            <div class="header">
                <h3>Data Product</h3>
                <button class="add-category" onclick="window.location.href='add_product.php';">+ Add Product</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nama Produk</th>
                        <th>Image</th>
                        <th>Stok</th>
                        <th>EXP</th>
                        <th>Harga Awal</th>
                        <th>Harga Jual</th>
                        <th>Kategori</th>
                        <th>Description</th>
                        <th>Kode Barcode</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $stok = (int)$row['qty'];
                    $btnClass = $stok > 0 ? 'btn-hapus disabled' : 'btn-hapus';
                    $disabled = $stok > 0 ? 'disabled' : '';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                    echo "<td><img src='" . htmlspecialchars($row['image']) . "' alt='Product Image' width='50'></td>";
                    echo "<td>" . htmlspecialchars($row['qty']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['exp']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['starting_price']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['selling_price']) . "</td>";
                    echo "<td>" . getCategory($row['fid_category']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                  $barcode_code = htmlspecialchars($row['barcode']);
                echo "<td>
                    <div style='font-size: 10px; margin-bottom: 5px;'>$barcode_code</div>
                    <a href='scan.php?code=" . urlencode($barcode_code) . "' target='_blank'>
                        <img src='generate_barcode.php?code=" . urlencode($barcode_code) . "' 
                            alt='Barcode' 
                            style='width:150px; height:auto; margin-top: 5px;' />
                    </a>
                </td>";

                    echo "<td>";
                    echo "<button class='btn-edit' onclick=\"window.location.href='edit_product.php?id=" . $row['id'] . "';\">Edit</button>";
                    echo "<button class='$btnClass' $disabled onclick=\"window.location.href='delete_product.php?id=" . $row['id'] . "';\">Delete</button>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='11' style='text-align: center;'>Data Product Kosong</td></tr>";
            }
            ?>
            </tbody>
            </table>
        </div>
    </div>
</body>
</html>
