<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

include 'koneksi.php';
$transaction_code = $_GET['id'];

// Pakai transaction_code di WHERE, bukan id yang belum didefinisikan
$query = "SELECT t.transaction_code, t.date, t.total_price, t.final_amount,
                 m.username AS member_name,
                 GROUP_CONCAT(p.name SEPARATOR ', ') AS items
          FROM transactions t
          LEFT JOIN member m ON t.fid_member = m.id
          LEFT JOIN transaction_details td ON t.id = td.fid_transaction
          LEFT JOIN products p ON td.fid_product = p.id
          WHERE t.transaction_code = '$transaction_code'
          GROUP BY t.id";

$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

$html = "
<h2>Struk Transaksi</h2>
<p><strong>No. Transaksi:</strong> {$data['transaction_code']}</p>
<p><strong>Tanggal:</strong> {$data['date']}</p>
<p><strong>Member:</strong> {$data['member_name']}</p>
<p><strong>Produk:</strong> {$data['items']}</p>
<p><strong>Total:</strong> Rp ".number_format($data['total_price'],0,',','.')."</p>
<p><strong>Total Bayar:</strong> Rp ".number_format($data['final_amount'],0,',','.')."</p>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A5', 'portrait');
$dompdf->render();
$dompdf->stream("Struk-{$data['transaction_code']}.pdf", array("Attachment" => false));
?>
