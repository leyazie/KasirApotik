<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Koneksi ke database
include('koneksi.php');

// Menangani pengiriman form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = $_POST['product_name'];
    $expDate = $_POST['exp'];
    $stock = $_POST['stock'];
    $startingPrice = $_POST['starting_price'];
    $sellingPrice = $_POST['selling_price'];
    $category = $_POST['category'];
    $image = $_FILES['image']['name'];
    $description = $_POST['description'];
    $barcode = $_POST['barcode_hidden'];

    // Cek duplikasi nama produk
    $checkQuery = "SELECT id FROM products WHERE product_name = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("s", $productName);
    $checkStmt->execute();
    $checkStmt->store_result();
    if ($checkStmt->num_rows > 0) {
        echo "<script>alert('Nama produk sudah digunakan, silakan gunakan nama lain.'); window.location.href = 'add_product.php';</script>";
        exit();
    }
    $checkStmt->close();


    // Menyimpan gambar ke folder yang diinginkan
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);

 
    $query = "INSERT INTO products (barcode, product_name, exp, qty, starting_price, selling_price, fid_category, image, description) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";


        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssiiisss", $barcode, $productName, $expDate, $stock, $startingPrice, $sellingPrice, $category, $targetFile, $description);


    if ($stmt->execute()) {
        header("Location: product.php"); // Redirect ke halaman product setelah berhasil menambahkan
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Product</title>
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
        margin-left: 260px;
        padding: 20px;
        width: calc(100% - 260px);
    }
    .header {
        padding: 10px;
        background-color: #A7B49E;
        border-radius: 5px;
        color: white;
        margin-bottom: 20px;
    }
    .form-container {
        background-color: #dce3d1;
        padding: 20px;
        border-radius: 10px;
        max-width: 100%;
        margin: 0 auto;
    }
    .form-container h2 {
        margin-bottom: 20px;
        text-align: center;
    }
    form input, form select, form textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #728063;
        border-radius: 5px;
    }
    .buttons {
        display: flex;
        justify-content: space-between;
    }
    .reset, .submit {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .reset {
        background-color: #d9534f;
        color: white;
    }
    .reset:hover {
        background-color: darkred;
    }
    .submit {
        background-color: #5cb85c;
        color: white;
    }
    .submit:hover {
        background-color: #4cae4c;
    }
    .breadcrumb a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .breadcrumb a:hover {
            text-decoration: underline;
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
        <button class="menu-btn dropdown-btn" onclick="window.location.href='transaksi_lama.php';">Transaksi</button>
        <div class="dropdown-content">
            <a href="transaksi.php">+ Transaksi Baru</a>
        </div>
    </div>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php';">LOGOUT</button>
    </div>

    <div class="main-content">
        <div class="header">
        <h2 class="breadcrumb"><a href="product.php">Product</a> / Add Product</h2>
        </div>
        <div class="form-container">
            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <label for="product_name">Nama Produk</label>
                <input type="text" name="product_name" id="product_name" required>

                <label for="exp">Tanggal Kadaluarsa (Exp)</label>
                <input type="date" name="exp" id="exp" required>

                <label for="stock">Stok</label>
                <input type="number" name="stock" id="stock" required>

                <label for="starting_price">Harga Awal</label>
                <input type="number" name="starting_price" id="starting_price" required>

                <label for="selling_price">Harga Jual</label>
                <input type="number" name="selling_price" id="selling_price" required>

                <label for="category">Kategori</label>
                <select name="category" id="category" required>
                    <?php
                    // Menampilkan daftar kategori yang ada
                    $query = "SELECT * FROM category";
                    $result = $conn->query($query);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row['id'] . "'>" . $row['category'] . "</option>";
                    }
                    ?>
                </select>

                <label for="image">Gambar Produk</label>
                <input type="file" name="image" id="image" required>

                <label for="description">Deskripsi Produk</label>
                <textarea name="description" id="description" rows="4" required></textarea>

                <label for="barcode">Barcode</label>
                <input type="text" name="barcode" id="barcode" readonly required>
                <input type="hidden" name="barcode_hidden" id="barcode_hidden">

                <!-- Tempat gambar barcode akan muncul -->
                <img id="barcode-img" src="" alt="Barcode" style="margin-top: 10px; max-width: 300px;" />
                <script>
                function generateBarcode() {
                    const timestamp = Date.now(); 
                    const random = Math.floor(Math.random() * 1000);
                    return `BR${timestamp}${random}`;
                }

                window.addEventListener('DOMContentLoaded', () => {
                    const barcode = generateBarcode();
                    document.getElementById('barcode').value = barcode;
                    document.getElementById('barcode_hidden').value = barcode;

                    // langsung set source gambar barcode
                    document.getElementById('barcode-img').src = `generate_barcode.php?code=${barcode}`;
                });
                </script>

                <div class="buttons">
                    <button type="reset" class="reset">Reset</button>
                    <button type="submit" class="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function generateBarcode() {
            const timestamp = Date.now(); // berdasarkan waktu saat ini
            const random = Math.floor(Math.random() * 1000); // angka acak
            return `BR${timestamp}${random}`; // contoh: BR171498399253711
        }

        window.addEventListener('DOMContentLoaded', () => {
            const barcode = generateBarcode();
            document.getElementById('barcode').value = barcode;
            document.getElementById('barcode_hidden').value = barcode;
        });
    </script>

</body>
</html>
