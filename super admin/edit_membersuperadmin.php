<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'koneksi.php'; // koneksi ke database

// Ambil ID member yang ingin diedit dari URL
$id = $_GET['id'];

// Query untuk mengambil data member berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM member WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Proses update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $point = $_POST['point'];

   // Cek duplikat nomor telepon atau email selain member dengan id saat ini
$checkQuery = "SELECT id FROM member WHERE (phone = ? OR email = ?) AND id != ?";
if ($stmtCheck = mysqli_prepare($conn, $checkQuery)) {
    mysqli_stmt_bind_param($stmtCheck, "ssi", $phone, $email, $id);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_store_result($stmtCheck);

    if (mysqli_stmt_num_rows($stmtCheck) > 0) {
        echo "<script>alert('Nomor telepon atau email sudah digunakan oleh member lain.'); window.history.back();</script>";
        exit;
    }

    mysqli_stmt_close($stmtCheck);
} else {
    echo "Error pada query pengecekan duplikat: " . mysqli_error($conn);
    exit;
}


    // Proses update data ke database
    $update = mysqli_query($conn, "UPDATE member SET 
        username = '$username',
        phone = '$phone',
        email = '$email',
        point = '$point'
        WHERE id = $id
    ");

    // Cek apakah update berhasil
if ($update) {
    $_SESSION['update_success'] = true;
    header("Location: member.php?id=$id");
    exit();
} else {
    $_SESSION['update_failed'] = true;
    header("Location: member.php?id=$id");
    exit();
}
    $_SESSION['notif'] = [
    'type' => 'success',
    'message' => 'Member berhasil diperbarui!'
];
header('Location: member.php');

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

 form {
  max-width: 450px;
  margin: 30px auto;
  background: white;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

form input {
  width: 100%;
  padding: 10px 14px;
  margin-bottom: 15px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 14px;
  transition: border-color 0.2s, box-shadow 0.2s;
}

form input:focus {
  border-color: var(--mint);
  box-shadow: 0 0 0 3px rgba(172, 225, 175, 0.3);
  outline: none;
}

input label {
    font-weight: 500;
  color: var(--dark-green);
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
.form-main-content label {
  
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
        </div>
        <div class="main-content">
        <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Edit Member</h2>
    
            <form method="POST" action="">
                <!-- Mengisi form dengan data member yang ingin diedit -->
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <label for="username" style= "font-weight: 500; color: var(--dark-green);">Username</label>
                <input type="text" name="username" placeholder="Username" value="<?php echo $data['username']; ?>">

                <label for="phone" style= "font-weight: 500; color: var(--dark-green);">Phone</label>
                <input type="text" name="phone" placeholder="Phone" value="<?php echo $data['phone']; ?>">

                <label for="email" style= "font-weight: 500; color: var(--dark-green);">Email</label>
                <input type="email" name="email" placeholder="Email" value="<?php echo $data['email']; ?>">

                <label for="point" style= "font-weight: 500; color: var(--dark-green);">Point</label>
                <input type="number" name="point" value="<?php echo htmlspecialchars($data['point']); ?>" placeholder="Point">
                <div class="buttons">
                    <button type="reset" class="reset">Reset</button>
                    <button type="submit" class="update">Update</button>
                </div>
            </form>
        </section>
    </div>
    
</body>
</html>
