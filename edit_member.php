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

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member</title>  
    <link rel="stylesheet" href="styles.css">
    <style>
        /* CSS sesuai dengan style yang sudah kamu buat sebelumnya */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            background-color: #eef3e3;
        }
        .sidebar {
            width: 250px;
            background-color: #A7B49E;
            height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
        }
        .logo h2 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
        }
        .profile {
            text-align: center;
        }
        .profile img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid white;
        }
        .profile-name {
            font-weight: bold;
            color: white;
            margin-top: 10px;
        }
        nav {
            margin-top: 20px;
        }
        .menu-btn {
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #dce3d1;
            color: #2f3e24;
            font-size: 16px;
            text-align: left;
            margin-bottom: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .menu-btn:hover, .menu-btn.active {
            background-color: #BAC1AF;
            color: white;
        }
        .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-btn {
        width: 235%;
        padding: 10px;
        height: 40px; /* Same height as the other buttons */
        border: none;
        background-color: #dce3d1;
        color: #2f3e24;
        font-size: 16px;
        text-align: left;
        margin-bottom: 10px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .dropdown-btn:hover, .dropdown-btn.active {
        background-color: #BAC1AF;
        color: white;
    }
    /* Dropdown Content */
    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #A7B49E;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        border-radius: 8px;
        overflow: hidden;
    }

    /* Links inside the dropdown */
    .dropdown-content a {
        color: white;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        transition: background-color 0.3s ease;
    }

    .dropdown-content a:hover {
        background-color: #BAC1AF;
    }

    /* Show the dropdown menu when hovering */
    .dropdown:hover .dropdown-content {
        display: block;
        width: 235%;
    }
        .logout-btn {
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #d9534f;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: auto;
        }
        .logout-btn:hover {
            background-color: darkred;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px;
            width: calc(100% - 260px);
        }
        .header {
            padding: 10px;
            background-color: #A7B49E;
            border-radius: 5px;
            color: white;
            margin-bottom: 20px;
        }
        .form-container {
            background-color: #dce3d1;
            padding: 20px;
            border-radius: 10px;
            max-width: 100%;
            margin: 0 auto;
        }
        .form-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #728063;
            border-radius: 5px;
        }
        .buttons {
            display: flex;
            justify-content: space-between;
        }
        .reset, .update {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .reset {
            background-color: #d9534f;
            color: white;
        }
        .reset:hover {
            background-color: darkred;
        }
        .update {
            background-color: #5cb85c;
            color: white;
        }
        .update:hover {
            background-color: #4cae4c;
        }
        .breadcrumb a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .breadcrumb a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2>CrispJoy</h2>
        </div>
        <div class="profile">
        <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['image'])): ?>
            <img src="uploads/<?php echo $_SESSION['image']; ?>" width="70" alt="Profile Picture">
            <p class="profile-name"><?php echo $_SESSION['username']; ?></p>
        <?php else: ?>
            <img src="foto/aIMMee.jpg" width="70" alt="Profile Picture">
            <p class="profile-name">Guest</p>
        <?php endif; ?>
        </div>
        <nav>
            <button class="menu-btn" onclick="window.location.href='dashboard.php';">Dashboard</button>
            <button class="menu-btn active" onclick="window.location.href='member.php';">Member</button>
            <button class="menu-btn" onclick="window.location.href='admin.php';">Admin</button>
            <button class="menu-btn" onclick="window.location.href='category.php';">Category</button>
            <button class="menu-btn" onclick="window.location.href='product.php';">Product</button>
            <div class="dropdown">
        <button class="menu-btn dropdown-btn" onclick="window.location.href='transaksi_lama.php';">Transaksi</button>
        <div class="dropdown-content">
            <a href="transaksi.php">+ Transaksi Baru</a>
        </div>
    </div>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php';">LOGOUT</button>
    </div>
    <div class="main-content">
        <div class="header">
            <h2 class="breadcrumb"><a href="member.php">Member</a> / Edit Member</h2>
        </div>
        <section class="form-container">
            <h2>Edit Member</h2>
            <form method="POST" action="">
                <!-- Mengisi form dengan data member yang ingin diedit -->
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                <input type="text" name="username" placeholder="Username" value="<?php echo $data['username']; ?>">
                <input type="text" name="phone" placeholder="Phone" value="<?php echo $data['phone']; ?>">
                <input type="email" name="email" placeholder="Email" value="<?php echo $data['email']; ?>">
                <input type="number" name="point" value="<?php echo htmlspecialchars($member['point']); ?>" placeholder="Point">
                <div class="buttons">
                    <button type="reset" class="reset">Reset</button>
                    <button type="submit" class="update">Update</button>
                </div>
            </form>
        </section>
    </div>
    
</body>
</html>
