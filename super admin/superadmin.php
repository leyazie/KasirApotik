<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasirapotik";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM admin";
$result = $conn->query($sql);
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

    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .card {
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      width: 280px;
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
    width: 120px; /* Bisa disesuaikan */
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #ccc; /* opsional: tambahkan border */
    margin-top: 15px;
    margin-left: 75px;
    
  }

    .card-body {
      padding: 20px;
    }

    .card-body h3 {
      margin: 0 0 10px;
      font-size: 20px;
      color: var(--dark-green);
    }

    .card-body p {
      margin: 4px 0;
      font-size: 14px;
    }

    .btn-container {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      font-size: 14px;
      cursor: pointer;
      font-weight: 500;
    }

    .btn-edit {
      background-color: #ACE1AF;
      color: #000;
    }

    .btn-delete {
      background-color: #e74c3c;
      color: white;
    }

    .badge {
      display: inline-block;
      padding: 4px 8px;
      font-size: 12px;
      border-radius: 4px;
      background-color: #355E3B;
      color: white;
      margin-top: 10px;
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
  <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Data Admin</h2>
  <<!-- Tombol Tambah Admin -->
<div class="filter-bar">
<div style="text-align: center; margin: 40px 0 30px;">
  <a href="add_superadmin.php" style="
      background-color: var(--dark-green);
      color: white;
      padding: 12px 24px;
      text-decoration: none;
      font-weight: 500;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: background-color 0.2s ease;
      
    "
    onmouseover="this.style.backgroundColor='#2e4e30'"
    onmouseout="this.style.backgroundColor='var(--dark-green)'"
  >+ Tambah Admin</a>
</div>
  </div>

  </div>
  <div class="container">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $role = strtolower($row['role']) == 'super admin' ? 'Super Admin' : 'Kasir';
            echo '<div class="card">';
            echo '<img src="uploads/' . $row['image'] . '" alt="Foto Admin">';
            echo '<div class="card-body">';
            echo '<h3>' . htmlspecialchars($row['username']) . '</h3>';
            echo '<p><strong>ID:</strong> ' . $row['id'] . '</p>';
            echo '<p><strong>Email:</strong> ' . $row['email'] . '</p>';
            echo '<p><strong>Tanggal Registrasi:</strong> ' . $row['tanggal_registrasi'] . '</p>';
            echo '<span class="badge">' . $role . '</span>';
            if (strtolower($row['role']) !== 'super admin') {
                echo '<div class="btn-container">';
                echo '<button class="btn btn-edit" onclick="location.href=\'edit_superadmin.php?id=' . $row['id'] . '\'">Edit</button>';
                echo '<button class="btn btn-delete" onclick="location.href=\'delete_superadmin.php?id=' . $row['id'] . '\'">Hapus</button>';
                echo '</div>';
            }
            echo '</div></div>';
        }
    } else {
        echo '<p style="text-align:center;">Tidak ada data admin.</p>';
    }
    ?>
</div>

</div>

</body>
</html>
