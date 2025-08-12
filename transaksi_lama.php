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

$query = "
SELECT 
    $periodeSelect,
    COUNT(DISTINCT t.id) AS total_transaksi,
    SUM(t.total_price) AS total_penjualan,
    SUM(td.quantity * p.starting_price) AS total_modal,
    SUM(t.margin_total) AS total_keuntungan
FROM transactions t
JOIN transaction_details td ON td.fid_transaction = t.id
JOIN products p ON p.id = td.fid_product
$whereSQL
GROUP BY $groupBy
ORDER BY periode DESC
";
$rekap = mysqli_query($conn, $query);

// Ambil id member dari nomor telepon (misal dari input form)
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

$pdfData = [];
if ($filter == 'perbulan') {
    // Rekap per bulan
    $queryPdf = "SELECT DATE_FORMAT(t.date, '%Y-%m') AS periode,
        COUNT(DISTINCT t.id) AS total_transaksi,
        SUM(t.total_price) AS total_penjualan,
        SUM(td.quantity * p.starting_price) AS total_modal,
        SUM(t.margin_total) AS total_keuntungan
        FROM transactions t
        JOIN transaction_details td ON td.fid_transaction = t.id
        JOIN products p ON p.id = td.fid_product
        $whereSQL
        GROUP BY periode
        ORDER BY periode DESC";
    $resultPdf = mysqli_query($conn, $queryPdf);
    while ($row = mysqli_fetch_assoc($resultPdf)) {
        $pdfData[] = $row;
    }
} elseif ($filter == 'pertahun') {
    // Rekap per tahun
    $queryPdf = "SELECT YEAR(t.date) AS periode,
        COUNT(DISTINCT t.id) AS total_transaksi,
        SUM(t.total_price) AS total_penjualan,
        SUM(td.quantity * p.starting_price) AS total_modal,
        SUM(t.margin_total) AS total_keuntungan
        FROM transactions t
        JOIN transaction_details td ON td.fid_transaction = t.id
        JOIN products p ON p.id = td.fid_product
        $whereSQL
        GROUP BY periode
        ORDER BY periode DESC";
    $resultPdf = mysqli_query($conn, $queryPdf);
    while ($row = mysqli_fetch_assoc($resultPdf)) {
        $pdfData[] = $row;
    }
} else {
    // Default: perhari
    $queryPdf = "SELECT DATE(t.date) AS periode,
        COUNT(DISTINCT t.id) AS total_transaksi,
        SUM(t.total_price) AS total_penjualan,
        SUM(td.quantity * p.starting_price) AS total_modal,
        SUM(t.margin_total) AS total_keuntungan
        FROM transactions t
        JOIN transaction_details td ON td.fid_transaction = t.id
        JOIN products p ON p.id = td.fid_product
        $whereSQL
        GROUP BY DATE(t.date)
        ORDER BY periode DESC";
    $resultPdf = mysqli_query($conn, $queryPdf);
    while ($row = mysqli_fetch_assoc($resultPdf)) {
        $pdfData[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-btn {
            width: 235%;
            padding: 10px;
            height: 40px;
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
        .dropdown:hover .dropdown-content {
            display: block;
            width: 235%;
        }
        .breadcrumb {
        font-size: 25px;
        color: white;
 }
        .breadcrumb a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .breadcrumb a:hover {
                text-decoration: underline;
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
        .data-category {
            background-color: #dce3d1;
            padding: 20px;
            border-radius: 10px;
            margin-top: 10px;
        }
        
        /* Transaction Report Table Styles */
        .transaction-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .transaction-table th {
            background-color: #A7B49E;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }
        .transaction-table td {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 13px;
        }
        .transaction-table tr:hover {
            background-color: #f5f5f5;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .btn {
            padding: 7px 14px;
            border-radius: 4px;
            border: none;
            color: white;
            font-size: 13px;
            cursor: pointer;
            margin-right: 2px;
            margin-bottom: 2px;
        }
        .btn-view {
            background-color: #17a2b8;
        }
        .btn-print {
            background-color: #6c757d;
        }
        .search-container {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .search-container input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            flex-grow: 1;
        }
        .search-container button {
            padding: 8px 16px;
            background-color: #A7B49E;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-wa {
            background-color: #25D366;
        }
        .filter-form {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .filter-form input[type="date"],
        .filter-form button,
        .filter-form a {
            font-size: 13px;
            padding: 4px 10px;
            border-radius: 4px;
        }

        .filter-form button {
            background-color: #A7B49E;
            color: white;
            border: none;
            cursor: pointer;
        }

        .filter-form a {
            background-color: #ccc;
            color: black;
            text-decoration: none;
        }

        .btn-reset {
            background: #f44336;
            color: white !important;
            border: none;
            border-radius: 4px;
            padding: 7px 14px;
            font-size: 13px;
            margin-left: 4px;
        }
        .btn-reset:hover {
            background: #c62828;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2>PoCil</h2>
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
            <button class="menu-btn" onclick="window.location.href='admin.php';">Admin</button>
            <button class="menu-btn" onclick="window.location.href='category.php';">Category</button>
            <button class="menu-btn" onclick="window.location.href='product.php';">Product</button>
            <div class="dropdown">
                <button class="menu-btn dropdown-btn" onclick="window.location.href='transaksi.php';">Transaksi</button>
                <div class="dropdown-content">
                    <a href="Laporan.php">Laporan</a>
                    <a href="transaksi_lama.php">Laporan Periode</a>
                </div>
            </div>
        </nav>
        <button class="logout-btn" onclick="window.location.href='logout.php';">LOGOUT</button>
    </div>

     <div class="main-content">
        <div class="header">
            <h2 class="breadcrumb"><a href="transaksi.php">Transaksi</a><a href="Laporan.php"> / Laporan Transaksi</a> / Laporan Periode</h2>
        </div>
        
        <div class="data-category">
            
            <form method="GET" class="filter-form" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <button type="submit" name="filter" value="perhari" class="btn" style="background:#4CAF50;">Per Hari</button>
                <button type="submit" name="filter" value="perbulan" class="btn" style="background:#2196F3;">Per Bulan</button>
                <button type="submit" name="filter" value="pertahun" class="btn" style="background:#FF9800;">Per Tahun</button>
                <span style="margin:0 8px;">atau</span>
                <label>Dari:</label>
                <input type="date" name="tanggal_dari" value="<?php echo htmlspecialchars($_GET['tanggal_dari'] ?? ''); ?>">
                <label>Sampai:</label>
                <input type="date" name="tanggal_sampai" value="<?php echo htmlspecialchars($_GET['tanggal_sampai'] ?? ''); ?>">
                <button type="submit" class="btn" style="background:#A7B49E;">Tampilkan</button>
                <?php if (!empty($_GET['filter']) || !empty($_GET['tanggal_dari']) || !empty($_GET['tanggal_sampai'])): ?>
                    <a href="transaksi_lama.php" class="btn-reset"><i class="fas fa-undo"></i> Reset</a>
                <?php endif; ?>
            </form>
            
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Total Transaksi</th>
                        <th>Total Penjualan</th>
                        <th>Total Modal</th>
                        <th>Total Keuntungan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($rekap)): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['periode'])); ?></td>
                        <td><?php echo $row['total_transaksi']; ?></td>
                        <td>Rp <?php echo number_format($row['total_penjualan'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['total_modal'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['total_keuntungan'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <button type="button" onclick="downloadPDF()" class="btn btn-print"><i class="fas fa-file-pdf"></i> Download PDF</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for transaction details -->
    <div id="transactionModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
        <div style="background-color:white; padding:20px; border-radius:8px; width:80%; max-width:600px; max-height:80vh; overflow-y:auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h2 id="modalTransactionId"></h2>
                <button onclick="document.getElementById('transactionModal').style.display='none'" style="background:none; border:none; font-size:20px; cursor:pointer;">&times;</button>
            </div>
            <div id="modalTransactionContent"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function downloadPDF() {
            const toko = "PoCil Shop";
            const judul = "Laporan Transaksi";
            const periode = "<?php echo addslashes($periodeText); ?>";
            const pdfData = <?php echo json_encode($pdfData); ?>;
            const filter = "<?php echo $filter; ?>";

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('p', 'mm', 'a4');
            let y = 18;

            doc.setFontSize(16);
            doc.text(toko, 105, y, { align: 'center' });
            y += 8;
            doc.setFontSize(13);
            doc.text(judul, 105, y, { align: 'center' });
            y += 8;
            doc.setFontSize(11);
            doc.text(periode, 105, y, { align: 'center' });
            y += 10;

            // Table header sesuai tabel di halaman
            doc.setFontSize(10);
            doc.setFillColor(167, 180, 158);
            doc.rect(15, y-5, 180, 8, 'F');
            doc.setTextColor(255,255,255);
            doc.text("No", 18, y);
            doc.text("Tanggal", 35, y);
            doc.text("Total Transaksi", 65, y);
            doc.text("Total Penjualan", 95, y);
            doc.text("Total Modal", 125, y);
            doc.text("Total Keuntungan", 155, y);
            y += 7;
            doc.setTextColor(0,0,0);

            // Table body
            pdfData.forEach(function(row, idx) {
                if (y > 250) { doc.addPage(); y = 18; }
                doc.text(String(idx+1), 18, y);
                doc.text(row.periode ? formatDate(row.periode) : '-', 35, y);
                doc.text(String(row.total_transaksi), 65, y);
                doc.text("Rp " + numberFormat(row.total_penjualan), 95, y);
                doc.text("Rp " + numberFormat(row.total_modal), 125, y);
                doc.text("Rp " + numberFormat(row.total_keuntungan), 155, y);
                y += 7;
            });

            doc.save('laporan-transaksi.pdf');

            function numberFormat(x) {
                return x ? x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") : "0";
            }
            function formatDate(dt) {
                // dt bisa '2025-07-28', '2025-07', atau '2025'
                if (!dt) return '-';
                const parts = dt.split('-');
                if (parts.length === 3) return parts[2] + '/' + parts[1] + '/' + parts[0];
                if (parts.length === 2) return parts[1] + '/' + parts[0];
                return dt;
            }
        }
    </script>
</body>
</html>