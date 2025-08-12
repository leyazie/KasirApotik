<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST["email"];
    $password = $_POST["password"];

    // Hitung jumlah kasir yang sudah ada
    $queryKasirCount = "SELECT COUNT(*) as total FROM admin WHERE role = 'kasir'";
    $resultKasir = mysqli_query($conn, $queryKasirCount);
    $rowKasir = mysqli_fetch_assoc($resultKasir);
    $kasirNumber = $rowKasir['total'] + 1;

    // Auto generate nama kasir
    $username = "Kasir " . $kasirNumber;

    // Proses upload gambar (tetap sama)
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $imageName = basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $imageName;
    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($imageFileType, $allowedTypes)) {
        echo "Format gambar tidak didukung.";
        exit;
    }

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        echo "Gagal mengunggah gambar.";
        exit;
    }

    $tanggal_registrasi = date('Y-m-d H:i:s');
    $role = 'kasir';
    $image = $imageName;

    // Insert kasir baru
    $insertQuery = "INSERT INTO admin (username, email, tanggal_registrasi, password, image, role) VALUES (?, ?, ?, ?, ?, ?)";
    if ($stmtInsert = mysqli_prepare($conn, $insertQuery)) {
        mysqli_stmt_bind_param($stmtInsert, "ssssss", $username, $email, $tanggal_registrasi, $password, $image, $role);

        if (mysqli_stmt_execute($stmtInsert)) {
            mysqli_stmt_close($stmtInsert);
            header("Location: admin.php");
            exit;
        } else {
            echo "Gagal menambahkan admin: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmtInsert);
    } else {
        echo "Error pada query insert: " . mysqli_error($conn);
    }
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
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

.admin-form {
  max-width: 400px;
  margin: 40px auto;
  padding: 30px;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  font-family: 'Segoe UI', sans-serif;
}

.admin-form h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #333;
}

.admin-form label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #444;
}

.admin-form input[type="text"],
.admin-form input[type="email"],
.admin-form input[type="password"],
.admin-form input[type="file"] {
  width: 100%;
  padding: 10px 14px;
  margin-bottom: 20px;
  border: 1px solid #ccc;
  border-radius: 8px;
  transition: 0.3s ease;
  font-size: 14px;
}

.admin-form input:focus {
  border-color: #007bff;
  outline: none;
  box-shadow: 0 0 4px rgba(0, 123, 255, 0.3);
}

.admin-form button {
  width: 100%;
  padding: 12px;
  background-color: #355E3B;
  color: white;
  font-weight: bold;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s ease;
}

.admin-form button:hover {
  background-color: #0056b3;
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
    <a class="active" href="superadmin.php">Admin</a>
    <a href="member_superadmin.php">Member</a>
    <a href="category_superadmin.php">Kategori</a>
    <a href="product_superadmin.php">Produk</a>
    <a href="laporan_superadmin.php">Laporan</a>
  </div>

  <div class="user-info">
    <span class="role">Super Admin</span>
    <button class="logout" onclick="window.location.href='logout_superadmin.php';">Logout</button>
  </div>
</div>

    <div class="main-content">
          <section class="form-container">
            <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Tambah Admin</h2>
            <form action="add_admin.php" method="POST" enctype="multipart/form-data" class="admin-form">

            <label for="username">Username</label>
            <input type="text" name="username" placeholder="Username" required>

            <label for="email">Email</label>
            <input type="email" name="email" placeholder="Email" required>

            <label for="password">Password</label>
            <input type="password" name="password" placeholder="Password" required>

            <label for="image">Foto Profil</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">Tambah Admin</button>
            </form>


        </section>
    </div>
</body>
</html>
