<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php'; // Koneksi ke database

// Ambil ID produk dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Ambil semua kategori untuk dropdown
$kategori_query = mysqli_query($conn, "SELECT * FROM category");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $exp = $_POST['exp'];
    $starting_price = $_POST['starting_price'];
    $selling_price = $_POST['selling_price'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $barcode = $_POST['barcode'];

    $stok_action = $_POST['stok_action'] ?? 'tambah';
    $qty_change = (int)$_POST['qty'];
    $current_qty = (int)$data['qty'];

    if ($stok_action === 'kurang') {
        $new_qty = max(0, $current_qty - $qty_change);
    } else {
        $new_qty = $current_qty + $qty_change;
    }

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // Periksa duplikasi nama produk, kecuali produk ini sendiri
    $check_duplicate = mysqli_query($conn, "SELECT id FROM produk WHERE product_name = '$product_name' AND id != $id");
    if (mysqli_num_rows($check_duplicate) > 0) {
        echo "<script>alert('Nama produk sudah digunakan, silakan gunakan nama lain.'); window.location='edit_productsuperadmin.php?id=$id';</script>";
        exit();
    }

    if (!empty($image_name)) {
        $target_path = 'uploads/' . $image_name;
        move_uploaded_file($image_tmp, $target_path);
    } else {
        $target_path = $data['image']; // Pakai gambar lama jika tidak diubah
    }

    $update = mysqli_query($conn, "UPDATE produk SET 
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
        echo "<script>alert('Produk berhasil diupdate'); window.location='product_superadmin.php';</script>";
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
  <title>Admin - BettyCare</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --mint: #ACE1AF;
      --dark-green: #355E3B;
      --white: #ffffff;
      --light-gray: #f9f9f9;
      --shadow: rgba(0, 0, 0, 0.05);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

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

/* Container Form */
.form-container {
  background: white;
  max-width: 600px;
  margin: 30px auto;
  padding: 25px 30px;
  border-radius: 15px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  font-family: 'Poppins', sans-serif;
}

/* Judul Form */
.form-container h2 {
  text-align: center;
  margin-bottom: 25px;
  color: var(--dark-green);
  font-weight: 600;
}

/* Label Input */
.form-container label {
  display: block;
  font-weight: 500;
  margin-top: 15px;
  margin-bottom: 6px;
  color: #444;
}

/* Input & Textarea */
.form-container input[type="text"],
.form-container input[type="number"],
.form-container input[type="date"],
.form-container input[type="file"],
.form-container select,
.form-container textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
  outline: none;
  transition: all 0.2s ease;
  background-color: #fafafa;
}

.form-container input:focus,
.form-container select:focus,
.form-container textarea:focus {
  border-color: var(--mint);
  box-shadow: 0 0 0 3px rgba(172, 225, 175, 0.4);
  background-color: white;
}

/* Radio Button Stok */
.form-container div label {
  font-weight: normal;
  margin-right: 15px;
}

.form-container small {
  display: block;
  margin-top: 4px;
  font-size: 12px;
  color: #888;
}

/* Gambar preview */
.form-container img {
  margin-top: 8px;
  border-radius: 6px;
  border: 1px solid #ddd;
}

/* Tombol */
.form-container .buttons {
  margin-top: 25px;
  display: flex;
  justify-content: space-between;
  gap: 15px;
}

.form-container .buttons button {
  flex: 1;
  padding: 10px 0;
  font-size: 15px;
  font-weight: 500;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.form-container .buttons .reset {
  background-color: #e74c3c;
  color: white;
}

.form-container .buttons .reset:hover {
  background-color: #c0392b;
}

.form-container .buttons .update {
  background-color: var(--dark-green);
  color: white;
}

.form-container .buttons .update:hover {
  background-color: #2c4b2f;
}

  </style>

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
            <a class="active" href="category_superadmin.php">Kategori</a>
            <a href="product_superadmin.php">Produk</a>
            <a href="laporan_superadmin.php">Laporan</a>
        </div>
        <div class="user-info">
        <span class="role">Super Admin</span>
        <button class="logout" onclick="window.location.href='logout_superadmin.php';">Logout</button>
    </div>
    </div>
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
               <label>Perubahan Stok</label>
                <div>
                    <label><input type="radio" name="stok_action" value="tambah" checked> Tambah</label>
                    <label><input type="radio" name="stok_action" value="kurang"> Kurangi</label>
                </div>
                <label>Jumlah Stok</label>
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
