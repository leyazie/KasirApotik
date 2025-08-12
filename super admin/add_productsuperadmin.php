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
    $checkQuery = "SELECT id FROM produk WHERE product_name = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("s", $productName);
    $checkStmt->execute();
    $checkStmt->store_result();
    if ($checkStmt->num_rows > 0) {
        echo "<script>alert('Nama produk sudah digunakan, silakan gunakan nama lain.'); window.location.href = 'add_productsuperadmin.php';</script>";
        exit();
    }
    $checkStmt->close();


    // Menyimpan gambar ke folder yang diinginkan
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);

 
    $query = "INSERT INTO produk (barcode, product_name, exp, qty, starting_price, selling_price, fid_category, image, description) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";


        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssiiisss", $barcode, $productName, $expDate, $stock, $startingPrice, $sellingPrice, $category, $targetFile, $description);


    if ($stmt->execute()) {
        header("Location: product_superadmin.php"); // Redirect ke halaman product setelah berhasil menambahkan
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

    h2 {
      font-weight: 600;
      color: var(--dark-green);
      margin-bottom: 20px;
    }

    .data-admin {
      background-color: #355E3B;
      padding: 25px;
      border-radius: 10px;
    }

    .data-admin h3 {
      margin-bottom: 10px;
      color: white;
    }

    .add-admin {
      background-color: #f0ad4e;
      color: white;
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
    }

    .add-admin:hover {
      background-color: #d78c3a;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: white;
      border-radius: 6px;
      overflow: hidden;
    }

    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f0f0f0;
    }

    table img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
    }
    .form-container {
  background-color: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 2px 8px var(--shadow);
  max-width: 700px;
  margin: 0 auto;
}

.form-container form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-container label {
  font-weight: 500;
  color: var(--dark-green);
}

.form-container input[type="text"],
.form-container input[type="number"],
.form-container input[type="date"],
.form-container input[type="file"],
.form-container select,
.form-container textarea {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
  font-family: 'Poppins', sans-serif;
  transition: border-color 0.2s ease;
}

.form-container input:focus,
.form-container select:focus,
.form-container textarea:focus {
  border-color: var(--dark-green);
  outline: none;
}

.form-container .buttons {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-top: 20px;
}

.reset,
.submit {
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  font-weight: 500;
  cursor: pointer;
}

.reset {
  background-color: #bdc3c7;
  color: white;
}

.reset:hover {
  background-color: #95a5a6;
}

.submit {
  background-color: var(--dark-green);
  color: white;
}

.submit:hover {
  background-color: #2c4e31;
}

#barcode-img {
  margin-top: 10px;
  max-width: 100%;
  border: 1px solid #ddd;
  border-radius: 6px;
  padding: 4px;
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
            <h2 style="text-align:center;">Tambah Produk</h2>
        <div class="form-container">
            <form action="add_productsuperadmin.php" method="POST" enctype="multipart/form-data">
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
