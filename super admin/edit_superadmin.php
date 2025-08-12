<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$id = (int)$_GET['id'];

$currentUserId = $_SESSION['user_id'];
$currentUserRole = strtolower(str_replace(' ', '_', $_SESSION['role']));



$isEditingSelf = ($currentUserId == $id);

// Kasir hanya boleh edit dirinya sendiri
if ($currentUserRole === 'kasir' && !$isEditingSelf) {
    echo "<script>alert('Kasir hanya bisa mengedit dirinya sendiri.'); window.location='superadmin.php';</script>";
    exit();
}
// Super Admin bisa edit siapa saja => tidak perlu blokir



// Ambil data admin yang akan diedit
$query = mysqli_query($conn, "SELECT * FROM admin WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];

    // Jika Super Admin atau Kasir yang edit dirinya sendiri
    if ($currentUserRole === 'super_admin' || ($currentUserRole === 'kasir' && $isEditingSelf)) {
        $email = $_POST['email'];
        $passwordInput = $_POST['password'];

        // Cek apakah email sudah digunakan oleh admin lain
        $cekEmail = mysqli_query($conn, "SELECT id FROM admin WHERE email = '$email' AND id != $id");
        if (mysqli_num_rows($cekEmail) > 0) {
            echo "<script>alert('Email sudah digunakan admin lain!'); window.location='edit_admin.php?id=$id';</script>";
            exit();
        }

        if (!empty($passwordInput)) {
            $password = password_hash($passwordInput, PASSWORD_DEFAULT);
        } else {
            $password = $data['password'];
        }

        // Cek apakah user upload gambar baru
        if (!empty($_FILES['photo']['name'])) {
            $fotoName = time() . '_' . $_FILES['photo']['name'];
            $target = "uploads/" . $fotoName;
            move_uploaded_file($_FILES['photo']['tmp_name'], $target);

            // Hapus foto lama jika ada
            if ($data['image'] != '' && file_exists("uploads/" . $data['image'])) {
                unlink("uploads/" . $data['image']);
            }
        } else {
            $fotoName = $data['image'];
        }

        $update = mysqli_query($conn, "UPDATE admin SET 
            username = '$username',
            email = '$email',
            password = '$password',
            image = '$fotoName'
            WHERE id = $id
        ");

        if ($update) {
            // Update session jika yang diedit adalah diri sendiri
            if ($isEditingSelf) {
                $_SESSION['username'] = $username;
                $_SESSION['image'] = $fotoName;
            }
            echo "<script>alert('Data admin berhasil diupdate'); window.location='superadmin.php';</script>";
        } else {
            echo "<script>alert('Update gagal');</script>";
        }

    } else {
        // Jika kasir mencoba edit orang lain (seharusnya tidak bisa sampai sini)
        echo "<script>alert('Akses tidak diizinkan.'); window.location='superadmin.php';</script>";
        exit();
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

/* Container Form */
.form-container {
  max-width: 450px;
  margin: 50px auto;
  padding: 30px;
  background: var(--white);
  border-radius: 12px;
  box-shadow: 0 8px 20px var(--shadow);
}

/* Judul Form */
.form-container h2 {
  text-align: center;
  margin-bottom: 25px;
  font-weight: 600;
  color: var(--primary);
}

/* Input Field */
.form-container input[type="text"],
.form-container input[type="email"],
.form-container input[type="password"],
.form-container input[type="file"] {
  width: 100%;
  padding: 12px 14px;
  margin-bottom: 18px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.3s ease;
}

.form-container input:focus {
  border-color: var(--primary);
  outline: none;
  box-shadow: 0 0 6px rgba(53, 94, 59, 0.3);
}

/* Preview Gambar */
.form-container img {
  display: block;
  margin-top: -5px;
  margin-bottom: 15px;
  border-radius: 8px;
  border: 2px solid var(--accent);
}

/* Tombol */
.form-container .buttons {
  display: flex;
  gap: 10px;
}

.form-container button {
  flex: 1;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: 0.3s ease;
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
      <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Edit Admin</h2>
        <section class="form-container">
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" placeholder="Username" required>

                <?php if (strtolower(str_replace(' ', '_', $currentUserRole)) === 'super_admin' || ($currentUserRole === 'kasir' && $isEditingSelf)): ?>
                    <!-- Field Email -->
                    <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>

                    <!-- Field Password (opsional) -->
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ganti password">

                    <!-- Upload Foto -->
                    <input type="file" name="photo" accept="image/*">
                    <?php if (!empty($data['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($data['image']) ?>" width="100">
                    <?php endif; ?>
                <?php endif; ?>


                <div class="buttons">
                    <button type="reset" class="reset">Reset</button>
                    <button type="submit" class="update">Update</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>