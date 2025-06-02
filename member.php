<?php
session_start();
include 'update_member_status.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Add this at the very top of member.php to handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    include 'koneksi.php';
    
    $data = json_decode(file_get_contents('php://input'), true);
    $phone = $data['phone'] ?? '';
    
    $query = mysqli_query($conn, "SELECT * FROM member WHERE phone = '".mysqli_real_escape_string($conn, $phone)."'");
    if (mysqli_num_rows($query) > 0) {
        $member = mysqli_fetch_assoc($query);
        mysqli_query($conn, "UPDATE member SET last_activity = NOW(), status = 'active' WHERE id = {$member['id']}");

        echo json_encode([
            'success' => true,
            'points' => $member['point'],
            'username' => $member['username'],
            'id' => $member['id']
        ]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Member</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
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

.data-member {
    background-color: #dce3d1;
    padding: 20px;
    border-radius: 10px;
    margin-top: 10px;
}

.add-member {
    background-color: #f0ad4e;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.add-member:hover {
    background-color: #d78c3a;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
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

.status-active {
    color: green;
}

.status-inactive {
    color: red;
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
            <button class="menu-btn" onclick="window.location.href='dashboard.php';" >Dashboard</button>
            <button class="menu-btn active" onclick="window.location.href='member.php';">Member</button>
            <button class="menu-btn" onclick="window.location.href='admin.php';">Admin</button>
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
            <h2>Member</h2>
        </div>
        <div class="data-member">
            <div class="header">
                <h3>Data Member</h3>
                <button class="add-member" onclick="window.location.href='add_member.php';">+ Add member</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Id</th>
                        <th>Username</th>
                        <th>phone</th>
                        <th>Email</th>
                        <th>Point</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                include 'koneksi.php';
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM member ORDER BY id ASC");
                while ($row = mysqli_fetch_assoc($query)) {
                    $statusClass = ($row['status'] == 'active') ? 'status-active' : 'status-inactive'; // Check status
                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['point']}</td>
                        <td class='{$statusClass}'>{$row['status']}</td>
                        <td><button class='btn-edit' onclick=\"window.location.href='edit_member.php?id={$row['id']}';\">Edit</button>
                            <button class='btn-hapus ' onclick=\"window.location.href='delete_member.php?id={$row['id']}';\" >Hapus</button>
                        </td>";

                        echo "</tr>";
                    $no++;
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>

// Ganti dengan nomor HP dari form atau input
updateMemberStatus("081234567890");

    setTimeout(() => {
        const notif = document.getElementById("notif");
        if (notif) {
            notif.style.opacity = "0";
            setTimeout(() => notif.style.display = "none", 500);
        }
    }, 3000);

    // Update status member yang tidak aktif selama 1 menit
setInterval(() => {
    fetch("update_member_status.php")
        .then(response => response.text())
        .then(data => {
            console.log("Status member diperbarui jika idle.");
            // Refresh halaman jika perlu, atau bisa refresh tabel saja
            location.reload(); // Jika ingin reload tabel untuk lihat status baru
        });
}, 30000); // setiap 30 detik
</script>

</body>
</html>
