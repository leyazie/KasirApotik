<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$tanggalFilter = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$whereClause = [];
if (!empty($tanggalFilter)) {
    $whereClause[] = "DATE(t.date) = '" . mysqli_real_escape_string($conn, $tanggalFilter) . "'";
}
if (!empty($search)) {
    $safeSearch = mysqli_real_escape_string($conn, $search);
    $whereClause[] = "(t.transaction_code LIKE '%$safeSearch%' 
        OR u.username LIKE '%$safeSearch%' 
        OR m.username LIKE '%$safeSearch%' 
        OR p.product_name LIKE '%$safeSearch%')";
}
$whereSQL = '';
if (count($whereClause) > 0) {
    $whereSQL = "WHERE " . implode(' AND ', $whereClause);
}

$query = "SELECT 
            t.transaction_code,
            t.date,
            u.username AS admin_name,
            m.username AS member_name,
            t.total_price,
            GROUP_CONCAT(CONCAT(p.product_name, ' (', td.quantity, 'x)') SEPARATOR ', ') AS product_list
          FROM transactions t
          LEFT JOIN admin u ON t.fid_admin = u.id
          LEFT JOIN member m ON t.fid_member = m.id
          LEFT JOIN transaction_details td ON td.fid_transaction = t.id
          LEFT JOIN products p ON td.fid_product = p.id
          $whereSQL
          GROUP BY t.id
          ORDER BY t.date DESC";

$transactions = mysqli_query($conn, $query);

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
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            border: none;
            color: white;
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
            padding: 8px 16px;
            background-color: #f44336;
            color: white !important;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-reset:hover {
            background-color: #c62828;
            color: #fff !important;
            text-decoration: none;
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
            <button class="menu-btn" onclick="window.location.href='member.php';">Member</button>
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
            <h2>Laporan Transaksi</h2>
        </div>
        
        <div class="data-category">
            <div class="search-container">
                <form method="GET" style="display:flex;gap:10px;width:100%;align-items:center;">
                    <input type="text" id="searchInput" name="search" placeholder="Cari transaksi..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Cari</button>
                    <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($tanggalFilter); ?>">
                    <button type="submit">Tampilkan</button>
                    <?php if (!empty($tanggalFilter) || !empty($search)): ?>
                        <a href="transaksi_lama.php" class="btn-reset"><i class="fas fa-undo"></i> Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <table class="transaction-table">
                <thead>
                    <tr>
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Admin</th>
                            <th>Member</th>
                            <th>Produk</th>
                            <th class="text-right">Total Bayar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                        </thead>
                <tbody>
                   <?php 
                    $no = 1;
                    while ($transaction = mysqli_fetch_assoc($transactions)): 
                    ?>
                    <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $transaction['transaction_code']; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($transaction['date'])); ?></td>
                    <td><?php echo $transaction['admin_name']; ?></td>
                    <td><?php echo $transaction['member_name'] ?? 'Non-Member'; ?></td>
                    <td><?php echo $transaction['product_list']; ?></td>
                    <td class="text-right">Rp <?php echo number_format($transaction['total_price'], 0, ',', '.'); ?></td>
                    <td class="text-center">
                        <div class="action-buttons">
                            <a class="btn btn-view" href="struk.php?code=<?php echo urlencode($transaction['transaction_code']); ?>" target="_blank">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                            <a class="btn btn-print" href="struk.php?id=<?php echo urlencode($transaction['transaction_code']); ?>&download=1" target="_blank">
                                <i class="fas fa-print"></i> Download PDF
                            </a>
                        </div>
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

    <script>
       document.getElementById('downloadPdf').addEventListener('click', () => {
    const { jsPDF } = window.jspdf;

    const strukElement = document.getElementById('struk-content');

    html2canvas(strukElement).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'mm', 'a4');
        
        const imgWidth = 190;
        const pageHeight = 295;
        const imgHeight = canvas.height * imgWidth / canvas.width;
        let heightLeft = imgHeight;
        let position = 10;

        pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;

        // Buat multiple pages jika kontennya panjang
        while (heightLeft >= 0) {
            position = heightLeft - imgHeight;
            pdf.addPage();
            pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;
        }

        pdf.save('<?php echo $transactionCode; ?>.pdf');
    });
});

    </script>
</body>
</html>