<?php
session_start();
include 'koneksi.php';

if (!isset($_GET['code'])) {
    echo "Kode transaksi tidak ditemukan.";
    exit();
}

$transactionCode = $_GET['code'];

// Ambil data transaksi dari database
$sql = "SELECT 
            t.transaction_code,
            t.date,
            t.total_price,
            m.username AS member_name,
            m.phone AS member_phone,
            a.username AS admin_name,
            p.product_name,
            p.selling_price,
            t.uang_masuk,
            t.kembalian,
            td.quantity
        FROM transactions t
        LEFT JOIN member m ON t.fid_member = m.id
        LEFT JOIN admin a ON t.fid_admin = a.id
        LEFT JOIN transaction_details td ON t.id = td.fid_transaction
        LEFT JOIN products p ON td.fid_product = p.id
        WHERE t.transaction_code = ?";


$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $transactionCode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Data transaksi tidak ditemukan.";
    exit();
}

$firstRow = $result->fetch_assoc(); // PERBAIKI JADI INI

$memberName = $firstRow['member_name'] ?? 'Guest';
$memberPhone = $firstRow['member_phone'] ?? '-';
$adminName = $firstRow['admin_name'] ?? '-';
$transactionDate = isset($firstRow['date']) && $firstRow['date'] 
    ? date('d-m-Y H:i:s', strtotime($firstRow['date']))
    : '-';

// Ambil ulang data produk & hitung total
$result->data_seek(0);
$products = [];
$originalTotal = 0;
while ($row = $result->fetch_assoc()) {
    $products[] = [
        'name' => $row['product_name'],
        'quantity' => $row['quantity'],
        'price' => $row['selling_price']
    ];
    $originalTotal += $row['quantity'] * $row['selling_price'];
}

// Cek member
$isMember = false;
if (!empty($memberPhone) && $memberName !== 'Guest' && $memberName !== '-') {
    $isMember = true;
}

// Ambil data produk dari session
// $products = isset($_SESSION['products']) ? $_SESSION['products'] : [];

// Ambil nomor telepon member dari GET jika ada, jika tidak dari SESSION
if (isset($_GET['memberPhone']) && $_GET['memberPhone'] !== '') {
    $memberPhone = $_GET['memberPhone'];
} else {
    $memberPhone = isset($_SESSION['memberPhone']) ? $_SESSION['memberPhone'] : '';
}

// Ambil nama member dari database dengan JOIN jika nomor telepon ada
$isMember = false;
if (!empty($memberPhone)) {
    $sql = "SELECT m.username FROM member m WHERE m.phone = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $memberPhone);
    $stmt->execute();
    $stmt->bind_result($dbMemberName);
    if ($stmt->fetch() && !empty($dbMemberName)) {
        $memberName = $dbMemberName;
        $isMember = true;
    } else {
        $memberName = 'Guest';
    }
    $stmt->close();
} else {
    $memberName = 'Guest';
}

// === Pindahkan perhitungan diskon ke sini, setelah $isMember sudah benar ===
$discount = $isMember ? min(10000, $originalTotal) : 0;
$totalAfterDiscount = $originalTotal - $discount;

// Ambil uang yang dibayar dari database/GET
$paid = isset($firstRow['uang_masuk']) ? (int)$firstRow['uang_masuk'] : $totalAfterDiscount;

// Kembalian dihitung dari uang dibayar dikurangi total setelah diskon
$change = $paid - $totalAfterDiscount;

// Atur timezone yang benar
date_default_timezone_set('Asia/Jakarta');

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Generate kode transaksi
$transactionDate = date('d-m-Y H:i:s');

// Tambahkan 1000 poin jika ada member
if (!empty($memberPhone)) {
    $updatePointQuery = "UPDATE member SET point = point + 1000 WHERE phone = ?";
    $stmt = $conn->prepare($updatePointQuery);
    $stmt->bind_param("s", $memberPhone);
    $stmt->execute();
    $stmt->close();
}

// Kalau data produk kosong, contoh data hardcoded
if (empty($products)) {
    $products = [
        ['name' => 'Produk A', 'quantity' => 2, 'price' => 15000],
        ['name' => 'Produk B', 'quantity' => 1, 'price' => 25000],
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<title>Struk Transaksi</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px auto;
        max-width: 600px;
        background: #f9f9f9;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 10px;
    }
    h2, h3 {
        text-align: center;
        color: #4CAF50;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        margin-bottom: 20px;
    }
    th, td {
        border: 1px solid #999;
        padding: 8px 10px;
        text-align: left;
        font-size: 14px;
    }
    th {
        background-color: #4CAF50;
        color: white;
    }
    .summary {
        margin-top: 15px;
        font-size: 16px;
    }
    .summary p {
        margin: 5px 0;
    }
    .button-group {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 25px;
    }
    .btn {
        flex: 1;
        padding: 12px;
        color: white;
        text-align: center;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        user-select: none;
    }
    .btn-back {
        background-color: #4CAF50;
    }
    .btn-back:hover {
        background-color: #388E3C;
    }
    .btn-download {
        background-color: #2196F3;
    }
    .btn-download:hover {
        background-color: #0b7dda;
    }
    .btn-wa {
        background-color: #25D366;
    }
    .btn-wa:hover {
        background-color: #1ebe57;
    }
    .btn-print {
        background-color: #ff9800;
    }
    .btn-print:hover {
        background-color: #e68900;
    }

    @media print {
        .button-group {
            display: none !important;
        }
    }
</style>
<!-- jsPDF CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>

<h2>Struk Transaksi</h2>

<div id="struk-content">
<p><strong>Admin:</strong> <?php echo htmlspecialchars($adminName); ?></p>
<p><strong>Nama Member:</strong> <?php echo htmlspecialchars($memberName); ?></p>
<p><strong>Nomor Telepon Member:</strong> <?php echo htmlspecialchars($memberPhone ?: '-'); ?></p>
<p><strong>Kode Transaksi:</strong> <?php echo $transactionCode; ?></p>
<p><strong>Tanggal Transaksi:</strong> <?php echo $transactionDate; ?></p>

<table>
    <thead>
        <tr>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($products as $item):
            $itemTotal = $item['price'] * $item['quantity'];
        ?>
        <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td><?php echo (int)$item['quantity']; ?></td>
            <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
            <td>Rp <?php echo number_format($itemTotal, 0, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>    
</table>


<div class="summary">
    <p><strong>Total Bayar (sebelum diskon):</strong> Rp <?php echo number_format($originalTotal, 0, ',', '.'); ?></p>
    <p><strong>Diskon:</strong> Rp <?php echo $isMember ? number_format($discount, 0, ',', '.') : '0'; ?></p>
    <p><strong>Total Setelah Diskon:</strong> Rp <?php echo number_format($totalAfterDiscount, 0, ',', '.'); ?></p>
    <p><strong>Uang Dibayar:</strong> Rp <?php echo number_format($paid, 0, ',', '.'); ?></p>
    <p><strong>Kembalian:</strong> Rp <?php echo number_format($change, 0, ',', '.'); ?></p>
</div>
</div>

<div class="button-group">
    <a href="transaksi_lama.php" class="btn btn-back">Kembali ke Transaksi</a>
    <button id="downloadPdf" class="btn btn-download">Download PDF</button>
    <button id="sendWhatsapp" class="btn btn-wa">Kirim via WhatsApp</button>
    <button id="printStruk" class="btn btn-print" style="background:#ff9800;">Print</button>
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


    // Fungsi kirim WA
    document.getElementById('sendWhatsapp').addEventListener('click', () => {
        // Ambil data struk, format teks WA
        let admin = "<?php echo addslashes($_SESSION['username']); ?>";
        let member = "<?php echo addslashes($memberName); ?>";
        let phone = "<?php echo $memberPhone; ?>";
        let code = "<?php echo $transactionCode; ?>";
        let date = "<?php echo $transactionDate; ?>";
        let totalBeforeDiscount = "<?php echo number_format($originalTotal, 0, ',', '.'); ?>";
        let discount = "<?php echo number_format($discount, 0, ',', '.'); ?>";
        let totalAfterDiscount = "<?php echo number_format($totalAfterDiscount, 0, ',', '.'); ?>";
        let paid = "<?php echo number_format($paid, 0, ',', '.'); ?>";
        let change = "<?php echo number_format($change, 0, ',', '.'); ?>";

        // Produk
        let products = <?php echo json_encode($products); ?>;

        let message = `*Struk Transaksi*\n` +
                      `Admin: ${admin}\n` +
                      `Nama Member: ${member}\n` +
                      `No. Telp Member: ${phone || '-'}\n` +
                      `Kode Transaksi: ${code}\n` +
                      `Tanggal: ${date}\n\n` +
                      `Produk:\n`;

        products.forEach(item => {
            message += `- ${item.name} x${item.quantity} @Rp${item.price.toLocaleString('id-ID')} = Rp${(item.price * item.quantity).toLocaleString('id-ID')}\n`;
        });

        message += `\nTotal Bayar (sebelum diskon): Rp${totalBeforeDiscount}` +
                   `\nDiskon: Rp${discount}` +
                   `\nTotal Setelah Diskon: Rp${totalAfterDiscount}` +
                   `\nUang Dibayar: Rp${paid}` +
                   `\nKembalian: Rp${change}`;

        if (!phone) {
            alert("Nomor telepon member tidak tersedia untuk kirim WhatsApp.");
            return;
        }

        // Format nomor telepon untuk WA (hilangkan +, spasi, dan awali 62 jika nomor lokal 08)
        let waNumber = phone.trim();
        if (waNumber.startsWith('0')) {
            waNumber = '62' + waNumber.slice(1);
        }
        waNumber = waNumber.replace(/[^0-9]/g, '');

        let url = `https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank');
    });

    // Tombol print
    document.getElementById('printStruk').addEventListener('click', function() {
        window.print();
    });
</script>

</body>
</html>
