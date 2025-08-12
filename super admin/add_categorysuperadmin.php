<?php
session_start(); // Mulai session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasirapotik";

// Membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST['category'];

    // Upload file
    $targetDir = "uploads/";
    $imgName = basename($_FILES["img"]["name"]);
    $targetFile = $targetDir . $imgName;

    // Validasi file
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($imageFileType, $allowedTypes)) {
        echo "<script>alert('File harus berupa gambar (jpg, jpeg, png, gif)'); window.history.back();</script>";
        exit;
    }

    if (!move_uploaded_file($_FILES["img"]["tmp_name"], $targetFile)) {
        echo "<script>alert('Gagal upload gambar.'); window.history.back();</script>";
        exit;
    }

    // Cek apakah kategori sudah ada
    $checkQuery = "SELECT id FROM category WHERE category = ?";
    if ($stmtCheck = mysqli_prepare($conn, $checkQuery)) {
        mysqli_stmt_bind_param($stmtCheck, "s", $category);
        mysqli_stmt_execute($stmtCheck);
        mysqli_stmt_store_result($stmtCheck);

        if (mysqli_stmt_num_rows($stmtCheck) > 0) {
            echo "<script>alert('Kategori sudah ada, silakan gunakan kategori lain.'); window.history.back();</script>";
            exit;
        } else {
            // Insert dengan gambar
            $insertQuery = "INSERT INTO category (category, img) VALUES (?, ?)";
            if ($stmtInsert = mysqli_prepare($conn, $insertQuery)) {
                mysqli_stmt_bind_param($stmtInsert, "ss", $category, $imgName);
                if (mysqli_stmt_execute($stmtInsert)) {
                    $_SESSION['success_message'] = "Kategori berhasil ditambahkan!";
                    header("Location: category.php");
                    exit();
                } else {
                    $_SESSION['error_message'] = "Gagal menambahkan kategori.";
                }
            }
        }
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
  .form-container {
  max-width: 500px;
  margin: 40px auto;
  padding: 30px;
  background-color: #ffffff;
  border-radius: 16px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.form-container h2 {
  margin-bottom: 25px;
  font-size: 24px;
  color: #355E3B;
  text-align: center;
  font-weight: 600;
}

.form-container input[type="text"],
.form-container input[type="email"] {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 18px;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 14px;
  background-color: #f9f9f9;
  transition: border-color 0.3s ease;
}

.form-container input:focus {
  border-color: var(--mint);
  outline: none;
  background-color: #ffffff;
}

.buttons {
  display: flex;
  justify-content: space-between;
  gap: 15px;
}

.buttons button {
  flex: 1;
  padding: 12px;
  font-size: 15px;
  font-weight: 600;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.reset {
  background-color: #ccc;
  color: #333;
}

.reset:hover {
  background-color: #b3b3b3;
}

.update {
  background-color: #355E3B;
  color: white;
}

.update:hover {
  background-color: #2c4d2f;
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
    <a class="active" href="category_superadmin.php">Kategori</a>
    <a href="product_superadmin.php">Produk</a>
    <a href="laporan_superadmin.php">Laporan</a>
  </div>

  <div class="user-info">
    <span class="role">Super Admin</span>
    <button class="logout" onclick="window.location.href='logout_superadmin.php';">Logout</button>
  </div>
</div>

    <div class="main-content">
      <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Tambah Kategori</h2>
        <section class="form-container">
            <form method="POST" action="" enctype="multipart/form-data">
                <label for="category">Nama Kategori</label>
                <input type="text" name="category" id="category" required>

                <label for="img">Gambar Kategori</label>
                <input type="file" name="img" id="img" accept="image/*" required>

                <div class="buttons">
                    <button type="reset" class="reset">Reset</button>
                    <button type="submit" class="submit">Submit</button>
                </div>
            </form>

        </section>
    </div>
</body>
</html>
