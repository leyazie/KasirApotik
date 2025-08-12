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

// Ambil data kategori dari database
$sql = "SELECT id, category, img FROM category";
$result = $conn->query($sql);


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

 .kategori-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 20px;
  margin-top: 20px;
}

.kategori-card {
  position: relative;
  background-color: white;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  overflow: hidden;
  text-align: center;
  padding: 20px 10px;
  transition: transform 0.2s;
}

.kategori-card:hover {
  transform: translateY(-4px);
}

.kategori-card img {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 10px;
  border: 2px solid var(--mint);
}

.kategori-card h4 {
  font-size: 16px;
  color: #355E3B;
  margin-bottom: 5px;
}

.card-actions {
  position: absolute;
  top: 10px;
  right: 10px;
  display: none;
  flex-direction: column;
  gap: 8px;
}

.kategori-card:hover .card-actions {
  display: flex;
}

.card-actions button {
  background-color: rgba(0,0,0,0.6);
  color: white;
  border: none;
  padding: 6px 10px;
  font-size: 13px;
  border-radius: 5px;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.card-actions button:hover {
  background-color: rgba(0,0,0,0.8);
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
        <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Data Kategpri</h2>
        <div style="text-align: center; margin: 40px 0 30px;">
          <a href="add_categorysuperadmin.php" style="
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
          >+ Tambah Category</a>
        </div>
        <div class="data-admin">
            <div class="kategori-grid">
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $categoryId = $row['id'];
              $categoryName = $row['category'];
              $imgPath = !empty($row['img']) ? 'uploads/' . $row['img'] : 'uploads/category/default.png';

              // Cek apakah kategori ini dipakai produk
              $checkQuery = "SELECT COUNT(*) as total FROM produk WHERE fid_category = ?";
              $stmt = $conn->prepare($checkQuery);
              $stmt->bind_param("i", $categoryId);
              $stmt->execute();
              $resCheck = $stmt->get_result();
              $countRow = $resCheck->fetch_assoc();
              $isUsed = $countRow['total'] > 0;

              echo "<div class='kategori-card'>";
              echo "<img src='{$imgPath}' alt='Gambar'>";
              echo "<h4>" . htmlspecialchars($categoryName) . "</h4>";
              echo "<div class='card-actions'>";
              echo "<button onclick=\"window.location.href='edit_categorysuperadmin.php?id={$categoryId}';\">Edit</button>";
              if ($isUsed) {
                  echo "<button disabled style='opacity: 0.5; cursor: not-allowed;'>Dipakai</button>";
              } else {
                  echo "<button onclick=\"window.location.href='delete_categorysuperadmin.php?id={$categoryId}';\">Hapus</button>";
              }
              echo "</div>";
              echo "</div>";
          }
      } else {
          echo "<p style='text-align:center; width:100%;'>Data Kategori Kosong</p>";
      }
      ?></div>

</div>

        </div>
    </div>
</body>
</html>
