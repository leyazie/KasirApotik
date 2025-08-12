<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$tanggalFilter = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$tanggalDari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '';
$tanggalSampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '';

$filter = $_GET['filter'] ?? '';

$periodeSelect = '';
$groupBy = '';
$periodeLabel = '';

if ($filter == 'perhari') {
    // Tampilkan semua hari yang ada transaksi, bukan hanya hari ini
    $periodeSelect = "DATE(t.date) AS periode";
    $groupBy = "DATE(t.date)";
    $periodeLabel = "Tanggal";
} elseif ($filter == 'perbulan') {
    $periodeSelect = "DATE_FORMAT(t.date, '%Y-%m') AS periode";
    $groupBy = "periode";
    $periodeLabel = "Bulan";
} elseif ($filter == 'pertahun') {
    $periodeSelect = "YEAR(t.date) AS periode";
    $groupBy = "periode";
    $periodeLabel = "Tahun";
} else {
    $periodeSelect = "DATE(t.date) AS periode";
    $groupBy = "DATE(t.date)";
    $periodeLabel = "Tanggal";
}

$whereClause = [];
if (!empty($tanggalDari) && !empty($tanggalSampai)) {
    $whereClause[] = "DATE(t.date) BETWEEN '" . mysqli_real_escape_string($conn, $tanggalDari) . "' AND '" . mysqli_real_escape_string($conn, $tanggalSampai) . "'";
} elseif (!empty($tanggalDari)) {
    $whereClause[] = "DATE(t.date) >= '" . mysqli_real_escape_string($conn, $tanggalDari) . "'";
} elseif (!empty($tanggalSampai)) {
    $whereClause[] = "DATE(t.date) <= '" . mysqli_real_escape_string($conn, $tanggalSampai) . "'";
}
// Tidak perlu filter khusus untuk perhari/perbulan/pertahun, cukup group by saja

$whereSQL = '';
if (count($whereClause) > 0) {
    $whereSQL = "WHERE " . implode(' AND ', $whereClause);
}

$where = [];
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "(a.username LIKE '%$search%' OR IFNULL(m.username,'') LIKE '%$search%' OR 
        t.id IN (
            SELECT td.fid_transaction FROM transaction_details td
            JOIN products p ON p.id = td.fid_product
            WHERE p.product_name LIKE '%$search%'
        )
    )";
}
if (!empty($_GET['tanggal_dari'])) {
    $tanggalDari = mysqli_real_escape_string($conn, $_GET['tanggal_dari']);
    $where[] = "DATE(t.date) >= '$tanggalDari'";
}
if (!empty($_GET['tanggal_sampai'])) {
    $tanggalSampai = mysqli_real_escape_string($conn, $_GET['tanggal_sampai']);
    $where[] = "DATE(t.date) <= '$tanggalSampai'";
}
$whereSQL = count($where) ? "WHERE " . implode(' AND ', $where) : '';

$query = "
    SELECT 
        t.id, t.date, t.uang_masuk, t.kembalian, t.total_price,
        a.username AS admin,
        IFNULL(m.username, '-') AS member
    FROM transactions t
    LEFT JOIN admin a ON t.fid_admin = a.id
    LEFT JOIN member m ON t.fid_member = m.id
    $whereSQL
    ORDER BY t.date DESC
";
$rekap = mysqli_query($conn, $query);

// Ambil id member dari nomor telepon (misal dari input form)ak
$fid_member = null;
if (!empty($_POST['member_phone'])) {
    $phone = $_POST['member_phone'];
    $stmt = $conn->prepare("SELECT id FROM member WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $stmt->bind_result($memberId);
    if ($stmt->fetch()) {
        $fid_member = $memberId;
    }
    $stmt->close();
}

// Saat insert transaksi:
// $stmt = $conn->prepare("INSERT INTO transactions (fid_member, ...) VALUES (?, ...)");
// $stmt->bind_param("i", $fid_member);
// ...lanjutkan binding parameter lain...

$periodeText = '';
if ($filter == 'perhari') {
    $periodeText = 'Hari ini (' . date('d/m/Y') . ')';
} elseif ($filter == 'perbulan') {
    $periodeText = 'Bulan ini (' . date('F Y') . ')';
} elseif ($filter == 'pertahun') {
    $periodeText = 'Tahun ini (' . date('Y') . ')';
} elseif ($tanggalDari && $tanggalSampai) {
    $periodeText = 'Periode: ' . date('d/m/Y', strtotime($tanggalDari)) . ' - ' . date('d/m/Y', strtotime($tanggalSampai));
} else {
    $periodeText = 'Semua Data';
}

// Hitung total penjualan & keuntungan
$totalPenjualan = 0;
$totalKeuntungan = 0;
$transaksiData = [];
$no = 1;

$queryDetail = "SELECT t.date, a.username AS kasir, 
    IFNULL(m.username, 'Non-Member') AS member, 
    t.total_price, t.margin_total
    FROM transactions t
    LEFT JOIN admin a ON t.fid_admin = a.id
    LEFT JOIN member m ON t.fid_member = m.id
    $whereSQL
    ORDER BY t.date DESC";
$detailResult = mysqli_query($conn, $queryDetail);
while ($row = mysqli_fetch_assoc($detailResult)) {
    $transaksiData[] = $row;
    $totalPenjualan += $row['total_price'];
    $totalKeuntungan += $row['margin_total'];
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

/* Style Dropdown Container */
.dropdown-container {
  display: flex;
  gap: 15px;
  margin-bottom: 25px;
  align-items: center;
}

/* Label */
.dropdown-container label {
  font-weight: 500;
  font-size: 14px;
  color: var(--dark-green);
}

/* Style untuk Select */
.dropdown {
  padding: 8px 14px;
  font-size: 14px;
  border-radius: 8px;
  border: 2px solid var(--mint);
  background-color: var(--white);
  color: var(--dark-green);
  font-weight: 500;
  cursor: pointer;
  box-shadow: 0 2px 6px var(--shadow);
  transition: all 0.2s ease;
}

.dropdown:hover {
  border-color: var(--dark-green);
  background-color: var(--mint);
  color: var(--dark-green);
}

.dropdown:focus {
  outline: none;
  border-color: var(--dark-green);
  box-shadow: 0 0 5px var(--dark-green);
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
            <a href="category_superadmin.php">Kategori</a>
            <a href="product_superadmin.php">Produk</a>
            <a class="active" href="laporan_superadmin.php">Laporan</a>
        </div>
        <div class="user-info">
        <span class="role">Super Admin</span>
        <button class="logout" onclick="window.location.href='logout_superadmin.php';">Logout</button>
    </div>
    </div>

     <div class="main-content">
      <h2 style="text-align:center; font-weight: 600; color: var(--dark-green);">Data Laporan</h2>
      <!-- Dropdown Filter -->
    <div class="dropdown-container">
        <label for="laporanMasuk">Laporan:</label>
        <select id="laporanMasuk" class="dropdown" onchange="filterLaporan(this.value)">
            <option value="">-- Pilih Laporan --</option>
            <option value="laporan_masuk.php" href="about.php">Tentang Kami</option>
            <option value="laporan_periode.php">Laporan Periode</option>
        </select>
    </div>

</body>
</html>