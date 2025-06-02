<?php
session_start();// Mulai session

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasir";

// Membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Ambil data admin dari database
$sql = "SELECT id, username, email, password, image, status FROM admin";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
    /* Gaya tampilan diambil dari kode sebelumnya */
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
        /* Dropdown Button */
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
        margin-left: 270px;
        padding: 20px;
        width: 100%;
    }
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        background-color: #A7B49E;
        border-radius: 5px;
        color: white;
    }
    .breadcrumb {
        font-size: 14px;
        color: #728063;
    }
    .data-admin {
        background-color: #dce3d1;
        padding: 20px;
        border-radius: 10px;
        margin-top: 10px;
    }
    .add-admin {
    background-color: #f0ad4e;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

    .add-admin:hover {
        background-color: #d78c3a;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-top: 20px;
    }
    table img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

    th, td {
        border-bottom: 1px solid #728063;
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #eef3e3;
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
    .status-aktif {
        color: green;
    }
    .status-tidak-aktif {
        color: red;
    }
    .action-buttons {
    gap: 10px;
}

.btn-edit.disabled {
    background-color: #ccc;
    cursor: not-allowed;
    color: #555;
}

</style>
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
            <button class="menu-btn" onclick="window.location.href='member.php';">Member</button>
            <button class="menu-btn active" onclick="window.location.href='admin.php';">Admin</button>
            <button class="menu-btn" onclick="window.location.href='category.php';">Category</button>
            <button class="menu-btn" onclick="window.location.href='product.php';">Product</button>
            <div class="dropdown">
        <button class="menu-btn dropdown-btn" onclick="window.location.href='transaksi_lama.php';">Transaksi <i class="fas fa-chevron-down"></i></button>
        <div class="dropdown-content">
            <a href="transaksi.php">+ Transaksi Baru</a>
        </div>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php';">LOGOUT</button>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Admin</h2>
        </div>
        <div class="data-admin">
            <div class="header">
                <h3>Data Admin</h3>
                <button class="add-admin" onclick="window.location.href='add_admin.php';">+ Add Admin</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Id</th>
                        <th>Profile</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($result->num_rows > 0) {
                    $no = 1;
                    while ($row = $result->fetch_assoc()) {
                        // Tentukan status
                        // Tentukan status
                        $statusClass = (strtolower($row['status']) == 'aktif') ? 'status-aktif' : 'status-tidak-aktif';
                        $statusText = (strtolower($row['status']) == 'aktif') ? 'Aktif' : 'Tidak Aktif';
                        $disabledClass = (strtolower($row['status']) == 'aktif') ? 'disabled' : ''; // Nonaktifkan tombol hapus jika aktif

                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td><img src='uploads/" . $row['image'] . "' width='50'></td>";
                        echo "<td>" . $row['username'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['password'] . "</td>";
                        echo "<td class='$statusClass'>$statusText</td>"; // Tampilkan status
                        echo "<td class='action-buttons'>";
                        // Menjadi ini supaya tombol edit aktif untuk semua admin:
                        echo "<button class='btn-edit' onclick=\"window.location.href='edit_admin.php?id=" . $row['id'] . "';\">Edit</button>";

                        // Tombol hapus tetap seperti semula (nonaktif untuk admin aktif)
                        $disabledClass = (strtolower($row['status']) == 'aktif') ? 'disabled' : '';
                        $hapusDisabled = (strtolower($row['status']) == 'aktif') ? 'disabled' : '';

                        echo "<button class='btn-hapus' onclick=\"window.location.href='delete_admin.php?id=" . $row['id'] . "';\" $hapusDisabled>Hapus</button>";

                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align: center;'>Data Admin Kosong</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
