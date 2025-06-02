<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Scan Barcode / QR Code</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef3e3;
            margin: 0; padding: 20px;
            display: flex; flex-direction: column; align-items: center;
        }
        h2 {
            color: #2f3e24;
        }
        #reader {
            width: 300px;
            margin-top: 20px;
            border: 2px solid #A7B49E;
            border-radius: 10px;
        }
        #result {
            margin-top: 20px;
            font-size: 18px;
            color: #4CAF50;
            font-weight: bold;
            min-height: 24px;
        }
        button#stopScan {
            margin-top: 15px;
            padding: 8px 12px;
            background-color: #d9534f;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button#stopScan:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>

<h2>Scan Barcode / QR Code</h2>
<div id="reader"></div>
<div id="result">Hasil scan akan muncul di sini</div>
<button id="stopScan">Berhenti Scan</button>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const resultContainer = document.getElementById('result');
    const stopButton = document.getElementById('stopScan');
    let html5QrcodeScanner = new Html5Qrcode("reader");

    function onScanSuccess(decodedText, decodedResult) {
        // Tampilkan proses
        resultContainer.textContent = `Memproses kode: ${decodedText} ...`;

        // Hentikan scan untuk menghindari scan ganda
        html5QrcodeScanner.stop().then(() => {
            // Kirim data barcode ke backend untuk ditambahkan ke keranjang
            fetch('product.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `barcode=${encodeURIComponent(decodedText)}&action=add_to_cart`
            })
            .then(response => response.json())
            .then(data => {
                console.log('Response dari server:', data);
                if (data.success) {
                    let cart = JSON.parse(localStorage.getItem('cart')) || [];
                    // Cek apakah produk sudah ada di keranjang
                    const idx = cart.findIndex(item => item.id == data.product.id);
                    if (idx !== -1) {
                        cart[idx].quantity += 1;
                    } else {
                        cart.push({
                            id: data.product.id,
                            name: data.product.name,
                            price: data.product.price,
                            image: data.product.image,
                            quantity: 1,
                            addedAt: Date.now()
                        });
                    }
                    localStorage.setItem('cart', JSON.stringify(cart));
                    alert('Produk berhasil dimasukkan ke keranjang!');
                } else {
                    alert(data.message || 'Produk tidak ditemukan');
                }
            })
            .catch(err => {
                resultContainer.textContent = `Error server: ${err}`;
            });
        }).catch(err => {
            resultContainer.textContent = `Gagal menghentikan scan: ${err}`;
        });
    }

    function onScanError(errorMessage) {
        // Bisa diabaikan atau tampilkan error jika perlu
        // console.warn(`Scan error: ${errorMessage}`);
    }

    // Mulai scan
    const config = { fps: 10, qrbox: 250 };
    html5QrcodeScanner.start(
        { facingMode: "environment" },
        config,
        onScanSuccess,
        onScanError
    ).catch(err => {
        resultContainer.textContent = `Tidak bisa mengakses kamera: ${err}`;
    });

    // Event listener tombol berhenti scan, pasang di sini (bukan di dalam fungsi onScanSuccess)
    stopButton.addEventListener('click', () => {
        html5QrcodeScanner.stop().then(() => {
            window.location.href = 'transaksi.php';
        }).catch(err => {
            resultContainer.textContent = `Gagal berhenti scan: ${err}`;
        });
    });
</script>

</body>
</html>
