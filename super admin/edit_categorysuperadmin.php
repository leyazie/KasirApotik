<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php'; // Koneksi ke database

// Ambil ID kategori dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM category WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];

    // Cek apakah kategori sudah ada selain kategori dengan id ini
    $checkQuery = "SELECT id FROM category WHERE category = ? AND id != ?";
    if ($stmtCheck = mysqli_prepare($conn, $checkQuery)) {
        mysqli_stmt_bind_param($stmtCheck, "si", $category, $id);
        mysqli_stmt_execute($stmtCheck);
        mysqli_stmt_store_result($stmtCheck);

        if (mysqli_stmt_num_rows($stmtCheck) > 0) {
            echo "<script>alert('Kategori sudah ada, silakan gunakan kategori lain.'); window.history.back();</script>";
            exit;
        }
    }
        if (!empty($_FILES['img']['name'])) {
        $filename = time() . '_' . $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], 'uploads/' . $filename);
        $update = mysqli_query($conn, "UPDATE category SET category = '$category', img = '$filename' WHERE id = $id");
    } else {
        $update = mysqli_query($conn, "UPDATE category SET category = '$category' WHERE id = $id");
    }


    // Jika belum ada duplikat, lakukan update
    $update = mysqli_query($conn, "UPDATE category SET category = '$category' WHERE id = $id");

    if ($update) {
        echo "<script>alert('Kategori berhasil diupdate'); window.location='category.php';</script>";
    } else {
        echo "<script>alert('Update kategori gagal');</script>";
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

.edit-category-form {
  max-width: 400px;
  margin: 20px auto;
  padding: 20px;
  background: var(--white);
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.form-group {
  margin-bottom: 18px;
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: 500;
  margin-bottom: 8px;
  color: var(--dark-green);
}

.form-group input[type="text"] {
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
  transition: border-color 0.2s;
}

.form-group input[type="text"]:focus {
  border-color: var(--mint);
  outline: none;
}

.image-preview {
  display: flex;
  justify-content: center;
}

.image-preview img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 12px;
  border: 2px solid var(--mint);
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.buttons {
  display: flex;
  justify-content: space-between;
  gap: 10px;
}

.buttons .reset {
  background-color: #e74c3c;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.buttons .reset:hover {
  background-color: #c0392b;
}

.buttons .update {
  background-color: var(--dark-green);
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.buttons .update:hover {
  background-color: #2a472c;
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
        <div class="main-content">
        <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Edit Category</h2>

            <form method="POST" enctype="multipart/form-data" class="edit-category-form">
                <!-- Label + input nama kategori -->
                <div class="form-group">
                    <label for="category">Nama Kategori</label>
                    <input type="text" id="category" name="category" value="<?= htmlspecialchars($data['category']) ?>" placeholder="Masukkan nama kategori" required>
                </div>
                <!-- Preview gambar -->
                <div class="form-group">
                    <label>Gambar Saat Ini</label>
                    <div class="image-preview">
                        <img src="<?= !empty($data['img']) ? 'uploads/' . htmlspecialchars($data['img']) : 'uploads/category/default.png' ?>" alt="Category Image">
                    </div>
                </div>
                <!-- Upload gambar baru -->
                <div class="form-group">
                    <label for="img" class="file-label">
                        Pilih Gambar Baru
                        <input type="file" id="img" name="img" accept="image/*">
                    </label>
                </div>
                <!-- Tombol -->
                <div class="buttons">
                    <button type="reset" class="reset">Reset</button>
                    <button type="submit" class="update">Update</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
