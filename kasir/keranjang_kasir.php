<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include('koneksi.php');
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang Belanja</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --mint: #ACE1AF;
      --dark-green: #355E3B;
      --white: #ffffff;
      --light-gray: #f9f9f9;
      --shadow: rgba(0, 0, 0, 0.05);
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--light-gray);
      margin: 0;
      padding: 0;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .cart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }
    
    .cart-items {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px var(--shadow);
      padding: 20px;
    }
    
    .cart-item {
      display: flex;
      align-items: center;
      padding: 15px 0;
      border-bottom: 1px solid #eee;
    }
    
    .cart-item:last-child {
      border-bottom: none;
    }
    
    .cart-item img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      margin-right: 15px;
    }
    
    .item-details {
      flex: 1;
    }
    
    .item-name {
      font-weight: 600;
      margin: 0 0 5px 0;
    }
    
    .item-price {
      color: #e67e22;
      font-weight: bold;
      margin: 0 0 5px 0;
    }
    
    .item-qty {
      display: flex;
      align-items: center;
    }
    
    .qty-btn {
      width: 30px;
      height: 30px;
      border: 1px solid #ddd;
      background: none;
      cursor: pointer;
      border-radius: 4px;
    }
    
    .qty-value {
      margin: 0 10px;
      min-width: 20px;
      text-align: center;
    }
    
    .remove-btn {
      background-color: #ff4444;
      color: white;
      border: none;
      padding: 5px 10px;
      border-radius: 4px;
      cursor: pointer;
      margin-left: 15px;
    }
    
    .cart-summary {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px var(--shadow);
      padding: 20px;
      margin-top: 20px;
    }
    
    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    
    .checkout-btn {
      background-color: var(--dark-green);
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
      font-weight: 600;
      margin-top: 15px;
    }
    
    .empty-cart {
      text-align: center;
      padding: 40px 0;
      color: #666;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="cart-header">
      <h2>Keranjang Belanja</h2>
      <a href="product_kasir.php" style="color: var(--dark-green); text-decoration: none;">
        <i class="fas fa-arrow-left"></i> Kembali ke Produk
      </a>
    </div>
    
    <div class="cart-items">
      <?php if (empty($_SESSION['cart'])): ?>
        <div class="empty-cart">
          <i class="fas fa-shopping-cart" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i>
          <h3>Keranjang Anda Kosong</h3>
          <p>Silakan tambahkan produk terlebih dahulu</p>
        </div>
      <?php else: ?>
        <?php 
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $item): 
          $subtotal = $item['price'] * $item['qty'];
          $total += $subtotal;
        ?>
          <div class="cart-item">
            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
            <div class="item-details">
              <h3 class="item-name"><?= htmlspecialchars($item['name']) ?></h3>
              <p class="item-price">Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
              <div class="item-qty">
                <button class="qty-btn" onclick="updateQty(<?= $id ?>, -1)">-</button>
                <span class="qty-value"><?= $item['qty'] ?></span>
                <button class="qty-btn" onclick="updateQty(<?= $id ?>, 1)">+</button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    
    <?php if (!empty($_SESSION['cart'])): ?>
    <div class="cart-summary">
      <div class="summary-row">
        <span>Total Harga:</span>
        <span style="font-weight: bold;">Rp <?= number_format($total, 0, ',', '.') ?></span>
      </div>
      <button class="checkout-btn" onclick="checkout()">
        <i class="fas fa-credit-card"></i> Proses Checkout
      </button>
    </div>
    <?php endif; ?>
  </div>

  <script>
// Fungsi untuk update jumlah di semua halaman
function updateCartCount() {
    fetch('get_cart_count.php')
        .then(res => res.json())
        .then(data => {
            const count = data.count || 0;
            const badge = document.getElementById('cart-count');
            if (badge) {
                badge.textContent = count;
                badge.style.display = count > 0 ? 'inline-block' : 'none';
            }
        });
}

// Panggil saat halaman dimuat
updateCartCount();

// Fungsi ketika jumlah berubah
function updateQty(productId, change) {
    fetch('update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${productId}&change=${change}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount(); // Update jumlah di icon
            location.reload();
        } else {
            alert(data.message || 'Gagal mengupdate jumlah');
        }
    });
}

function removeItem(productId) {
    if (confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')) {
        fetch('remove_from_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartCount(); // Update jumlah di icon
                location.reload();
            } else {
                alert(data.message || 'Gagal menghapus produk');
            }
        });
    }
}
</script>
</body>
</html>