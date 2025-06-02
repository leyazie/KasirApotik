<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php'; // Koneksi ke database

// Ambil ID produk dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Ambil semua kategori untuk dropdown
$kategori_query = mysqli_query($conn, "SELECT * FROM category");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $qty_to_add = (int)$_POST['qty'];
    $new_qty = $data['qty'] + $qty_to_add;
    $exp = $_POST['exp'];
    $starting_price = $_POST['starting_price'];
    $selling_price = $_POST['selling_price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $barcode = $_POST['barcode'];

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // Periksa duplikasi nama produk, kecuali produk ini sendiri
    $check_duplicate = mysqli_query($conn, "SELECT id FROM products WHERE product_name = '$product_name' AND id != $id");
    if (mysqli_num_rows($check_duplicate) > 0) {
        echo "<script>alert('Nama produk sudah digunakan, silakan gunakan nama lain.'); window.location='edit_product.php?id=$id';</script>";
        exit();
    }

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    if (!empty($image_name)) {
        $target_path = 'uploads/' . $image_name;
        move_uploaded_file($image_tmp, $target_path);
    } else {
        $target_path = $data['image']; // Pakai gambar lama jika tidak diubah
    }

    $qty_to_add = (int)$_POST['qty'];
    $new_qty = $data['qty'] + $qty_to_add;

    $update = mysqli_query($conn, "UPDATE products SET 
        product_name = '$product_name',
        image = '$target_path',
        qty = '$new_qty',
        exp = '$exp',
        starting_price = '$starting_price',
        selling_price = '$selling_price',
        fid_category = '$category',
        description = '$description',
        barcode = '$barcode'
        WHERE id = $id
    ");



    if ($update) {
        echo "<script>alert('Produk berhasil diupdate'); window.location='product.php';</script>";
    } else {
        echo "<script>alert('Update produk gagal');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="styles.css">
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
            form label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="date"],
        form input[type="file"],
        form select,
        form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #728063;
            border-radius: 5px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
        }
        .reset, .update {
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
        .update {
            background-color: #5cb85c;
            color: white;
        }
        .update:hover {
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
</head>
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
            <button class="menu-btn active" onclick="window.location.href='kategory.php';">Category</button>
            <button class="menu-btn" onclick="window.location.href='product.php';">Product</button>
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
            <h2 class="breadcrumb"><a href="product.php">Product</a> / Edit Product</h2>
        </div>
        <section class="form-container">
            <h2>Edit Product</h2>
            <form method="POST" enctype="multipart/form-data">
            <label for="product_name">Nama Produk</label>
            
                <input type="text" name="product_name" value="<?= htmlspecialchars($data['product_name']) ?>" required>

                <label>Gambar Produk</label>
                <input type="file" name="image">
                <?php if ($data['image']): ?>
                    <p>Gambar saat ini: <img src="<?= htmlspecialchars($data['image']) ?>" width="50"></p>
                <?php endif; ?>

               <label>Tambah Stok</label>
                <input type="number" name="qty" min="0" value="0" required>
                <small>Stok saat ini: <?= htmlspecialchars($data['qty']) ?></small>


                <label>Tanggal Expired</label>
                <input type="date" name="exp" value="<?= htmlspecialchars($data['exp']) ?>" required>

                <label>Harga Awal</label>
                <input type="number" name="starting_price" value="<?= htmlspecialchars($data['starting_price']) ?>" required>

                <label>Harga Jual</label>
                <input type="number" name="selling_price" value="<?= htmlspecialchars($data['selling_price']) ?>" required>

                <label>Kategori</label>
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

                <label>Deskripsi</label>
                <textarea name="description" rows="4" required><?= htmlspecialchars($data['description']) ?></textarea>

                <label>Barcode</label>
                <input type="text" name="barcode" value="<?= htmlspecialchars($data['barcode']) ?>" required>


                <div class="buttons">
                    <button type="reset" class="reset">Reset</button>
                    <button type="submit" class="update">Update</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
