<?php
require 'vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;

$code = $_GET['code'] ?? '';

header('Content-Type: image/png');
$generator = new BarcodeGeneratorPNG();
echo $generator->getBarcode($code, $generator::TYPE_CODE_128, 2, 60); // skala 2x, tinggi 60px
