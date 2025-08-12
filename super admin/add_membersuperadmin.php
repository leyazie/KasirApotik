<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $status = "inactive"; // status otomatis non active

    // Validasi semua field kecuali point dan status
    if (empty($username) || empty($phone) || empty($email)) {
        echo "Semua field harus diisi!";
        exit;
    }

    // Cek apakah nomor telepon sudah ada
    $checkPhoneQuery = "SELECT id FROM member WHERE phone = ?";
    if ($stmt = mysqli_prepare($conn, $checkPhoneQuery)) {
        mysqli_stmt_bind_param($stmt, "s", $phone);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) > 0) {
            echo "<script>alert('Nomor telepon sudah terdaftar!'); window.location.href='add_membersuperadmin.php';</script>";
            mysqli_stmt_close($stmt);
            exit;
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error checking phone number: " . mysqli_error($conn);
        exit;
    }

    // Jika tidak duplikat, tambahkan member
    $point = 0;
    $query = "INSERT INTO member (username, phone, email, point, status, last_activity) VALUES (?, ?, ?, ?, ?, NOW())";
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "sssds", $username, $phone, $email, $point, $status);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: member.php");
            exit;
        } else {
            echo "Gagal menambahkan member: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing query: " . mysqli_error($conn);
    }
}


// Menutup koneksi
mysqli_close($conn);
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
    <a class="active" href="member_superadmin.php">Member</a>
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
      <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Tambah Member</h2>
        <section class="form-container">
            <form method="POST" action="">
            
            <label for="username" style= "font-weight: 500; color: var(--dark-green);">Username</label>
            <input type="text" name="username" placeholder="Username">

            <label for="phone" style= "font-weight: 500; color: var(--dark-green);">Phone</label>
            <input type="text" name="phone" placeholder="Phone">

            <label for="email" style= "font-weight: 500; color: var(--dark-green);">Email</label>
            <input type="email" name="email" placeholder="Email">
            <div class="buttons">
                <button type="reset" class="reset">Reset</button>
                <button type="submit" class="update">Submit</button>
            </div>
        </form>

        </section>
    </div>
</body>
</html>
