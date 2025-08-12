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

.card-container {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}

.member-card {
  width: 300px;
  background: linear-gradient(145deg, #f0fff4, #ffffff);
  border-radius: 16px;
  padding: 16px;
  box-shadow: 0 8px 16px rgba(0,0,0,0.05);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  border: 2px solid var(--mint);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  position: relative;
  overflow: hidden;
  min-height: 280px;
}

.member-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.1);
}

.member-card::before {
  content: '';
  position: absolute;
  top: -40px;
  right: -40px;
  width: 100px;
  height: 100px;
  background: var(--mint);
  opacity: 0.1;
  border-radius: 50%;
  z-index: 0;
}

.member-card > div {
  z-index: 1;
  font-size: 13px;
  line-height: 1.4;
}

.member-card strong {
  color: #555;
  font-weight: 500;
}

.member-card span {
  font-weight: 400;
}

.status-active,
.status-inactive {
  display: inline-block;
  padding: 4px 8px;
  font-size: 12px;
  border-radius: 12px;
  margin-top: 4px;
}

.status-active {
  background-color: #d4edda;
  color: #2e7d32;
  border: 1px solid #a5d6a7;
}

.status-inactive {
  background-color: #f8d7da;
  color: #c62828;
  border: 1px solid #ef9a9a;
}

.action-buttons {
  margin-top: auto;
  display: flex;
  gap: 10px;
  justify-content: space-between;
}

.btn-edit,
.btn-hapus {
  flex: 1;
  padding: 6px 0;
  border: none;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 500;
  color: #fff;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.btn-edit {
  background-color: #2e86de;
}

.btn-edit:hover {
  background-color: #1b4f72;
}

.btn-hapus {
  background-color: #e74c3c;
}

.btn-hapus:hover {
  background-color: #c0392b;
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

    <div class="main-content">
    <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Data Member</h2>

    <div style="text-align: center; margin: 40px 0 30px;">
      <a href="add_membersuperadmin.php" style="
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
      >+ Tambah Member</a>
    </div>
  <div class="data-admin">
  
            <div class="card-container">
            <?php
            include 'koneksi.php';
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM member ORDER BY id ASC");
            while ($row = mysqli_fetch_assoc($query)) {
                $statusClass = ($row['status'] == 'active') ? 'status-active' : 'status-inactive';
                echo "<div class='member-card'>
                        <div><strong>#{$no}</strong></div>
                        <div><strong>ID:</strong> {$row['id']}</div>
                        <div><strong>Username:</strong> <span>{$row['username']}</span></div>
                        <div><strong>Phone:</strong> <span>{$row['phone']}</span></div>
                        <div><strong>Email:</strong> <span>{$row['email']}</span></div>
                        <div><strong>Point:</strong> <span>{$row['point']}</span></div>
                        <div><strong>Status:</strong> <span class='{$statusClass}'>{$row['status']}</span></div>
                        <div class='action-buttons'>
                      <button class='btn-edit' onclick=\"window.location.href='edit_membersuperadmin.php?id={$row['id']}';\">Edit</button>
                      <button class='btn-hapus' onclick=\"if(confirm('Yakin ingin menghapus member ini?')) window.location.href='delete_membersuperadmin.php?id={$row['id']}';\">Hapus</button>
                  </div>

                    </div>";
                $no++;
            }
            ?>
            </div>
        </div>    
</div>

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
