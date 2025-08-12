<?php
require 'vendor/autoload.php'; // jika pakai library barcode

if (!isset($_GET['code'])) exit;

// Contoh pakai Picqer Barcode
$barcode = $_GET['code'];
header('Content-Type: image/png');
$generator = new Picqer\Barcode\BarcodeGeneratorPNG();
echo $generator->getBarcode($barcode, $generator::TYPE_CODE_128);
