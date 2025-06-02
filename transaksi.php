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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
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
    /* Dropdown Button */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-btn {
        width: 235%;
        padding: 10px;
        height: 40px; /* Same height as the other buttons */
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
    /* Dropdown Content */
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

    /* Links inside the dropdown */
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

    /* Show the dropdown menu when hovering */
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
    .breadcrumb {
        font-size: 25px;
        color: white;
    }
    .product-container {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;  /* Mengurangi gap lebih kecil */
    }

    .product-card {
        background-color: white;
        padding: 8px; /* Mengurangi padding agar lebih kecil */
        width: 15%; /* Mengurangi lebar produk untuk lebih rapat */
        text-align: center;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        margin-bottom: 10px; /* Mengurangi jarak antar baris */
    }
    .product-card:hover {
        transform: scale(1.05);
    }

    .product-card img {
        width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .product-card h3 {
        font-size: 13px;  /* Ukuran teks lebih kecil */
        margin-top: 8px;
        color: #333;
    }

    .product-card p {
        font-size: 11px; /* Mengurangi ukuran teks untuk harga dan stok */
        margin: 4px 0;
        color: #728063;
    }

    .product-card .price {
        font-size: 14px; /* Harga sedikit lebih besar dari stok */
        font-weight: bold;
        color: #4CAF50;
    }

    .product-card .stock {
        font-size: 11px; /* Ukuran stok lebih kecil */
        color: #FF5722;
    }
    .product-card .description {
        font-size: 10px;
        color: #333;
        margin-top: 5px;
        text-align: center; /* Ini untuk menengahkan teks */
        padding: 5px;
        height: 30px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .product-card button {
    background-color: #4CAF50;
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 8px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
}

.product-card button:hover {
    background-color: #388E3C;
    transform: scale(1.05);
}

.product-card button:active {
    background-color: #2E7D32;
}

.product-card button.added {
    background-color: #FF5722;
    color: white;
    transform: scale(1.05);
}

.product-card button.added .fa-check {
    display: inline;
}

.product-card button .fa-check {
    display: none;
}

.product-card button .fa-cart-plus {
    display: inline;
}

@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 87, 34, 0.7);
    }
    70% {
        transform: scale(1.1);
        box-shadow: 0 0 20px 10px rgba(255, 87, 34, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 87, 34, 0);
    }
}

.product-card button.added.pulsing {
    animation: pulse 0.6s ease-out;
}
    .data-category {
        background-color: #dce3d1;
        padding: 20px;
        border-radius: 10px;
        margin-top: 10px;
    }
    .add-category {
        background-color: #f0ad4e;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .add-category:hover {
        background-color: #d78c3a;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-top: 20px;
    }
    th {
        background-color: #eef3e3;
        font-size: 10px; /* judul kolom lebih kecil */
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-top: 20px;
    }
    th, td {
        border-bottom: 1px solid #728063;
        padding: 6px;
        text-align: left;
        font-size: 10px;
        vertical-align: middle;
    }

    td img {
        width: 40px;
        height: auto;
    }

    .btn-edit, .btn-hapus {
        padding: 3px 6px;
        font-size: 10px;
    }
    th {
        background-color: #eef3e3;
    }
    .btn-edit {
        background-color: #5cb85c;
        color: white;
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .btn-hapus {
        background-color: #d9534f;
        color: white;
        padding: 5px 10px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .breadcrumb a {
            color: white;
            text-decoration: none;
            font-weight: bold;
    }
    .breadcrumb a:hover {
            text-decoration: underline;
    }
    .cart-icon {
        position: relative;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }
    .cart-count {
        position: absolute;
        top: -10px;
        right: -10px;
        background-color: #FF5722;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        text-align: center;
        font-size: 12px;
        font-weight: bold;
    }
    .cart-total {
    position: absolute;
    top: -10px;
    right: -40px;
    background-color: #FF5722;
    color: white;
    border-radius: 15px;
    padding: 3px 10px;
    font-size: 12px;
    font-weight: bold;
    white-space: nowrap;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}
.cart-notification {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #4CAF50;
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    font-size: 14px;
    display: none;
    opacity: 0;
    transition: opacity 0.5s ease, transform 0.5s ease;
    z-index: 9999;
    transform: translateY(50px);
}

.cart-notification.show {
    display: block;
    opacity: 1;
    transform: translateY(0);
}

</style>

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
        <h2 class="breadcrumb"><a href="transaksi_lama.php">Transaksi</a> / + Transaksi Baru</h2>
        </div>
        <div class="data-category">
            <div class="header">
                <h3>Transaksi</h3>
    
                <div style="display: flex; align-items: center; gap: 15px;">
                <button onclick="window.location.href='keranjang.php';" style="background: none; border: none; cursor: pointer; position: relative;">
                    <i class="fas fa-shopping-cart" style="font-size: 24px; color: white;"></i>
                    <span id="cart-count" class="cart-count">0</span>
                </button>
                
                <button onclick="window.location.href='scan.php';" style="background: none; border: none; cursor: pointer; cursor: pointer;">
                    <i class="fas fa-qrcode" style="font-size: 24px; color: white;"></i>
                </button>
                </div>

            </div>
            <div class="product-container">
         <?php
        include('koneksi.php');

        // Ambil data produk
        $query = "SELECT * FROM products";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $productId = htmlspecialchars($row['id']);
                $productName = htmlspecialchars($row['product_name']);
                $productPrice = htmlspecialchars($row['selling_price']);
                $productImage = htmlspecialchars($row['image']);
                $productQty = htmlspecialchars($row['qty']);
                $productDescription = htmlspecialchars($row['description']);

                echo "<div class='product-card'>";
                echo "<img src='" . $productImage . "' alt='Product Image'>";
                echo "<h3>" . $productName . "</h3>";
                echo "<p class='price'>Rp " . number_format($productPrice, 0, ',', '.') . "</p>";
                echo "<p class='stock'>Stok: " . $productQty . "</p>";
                echo "<p class='description'>" . $productDescription . "</p>";
                // Add the button with an onclick event to call addToCart with relevant parameters
                echo "<button id='btn-$productId' onclick=\"addToCart('$productId', '$productName', '$productPrice', '$productImage')\">
                <i class='fas fa-cart-plus'></i> Tambah ke Keranjang
                <i class='fas fa-check'></i>
            </button>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align: center;'>Tidak ada produk tersedia.</p>";
        }
        ?>

    <script>
        function addToCart(productId, productName, productPrice, productImage) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            // Cek apakah produk sudah ada di keranjang
            const existingItemIndex = cart.findIndex(item => item.id === productId);
            
            if (existingItemIndex !== -1) {
                // Tambahkan jumlah jika produk sudah ada
                cart[existingItemIndex].quantity += 1;
            } else {
                // Tambahkan produk baru jika belum ada
                cart.push({
                    id: productId,
                    name: productName,
                    price: parseFloat(productPrice),
                    image: productImage,
                    quantity: 1
                });
            }
            
            // Simpan kembali ke localStorage
            localStorage.setItem('cart', JSON.stringify(cart));
            
            // Notifikasi sukses
            alert(productName + ' telah ditambahkan ke keranjang!');
            
            // Update jumlah di ikon keranjang secara langsung
            updateCartCount();
            
            // Tambahkan animasi untuk efek tambah ke keranjang
            const btn = document.getElementById(`btn-${productId}`);
            btn.classList.add('added', 'pulsing');
            setTimeout(() => btn.classList.remove('pulsing'), 600);
        }

        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const totalUniqueItems = cart.length;
            
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) cartCountElement.textContent = totalUniqueItems;
        }

        // Panggil saat halaman dimuat
        window.onload = function() {
            updateCartCount();
        }
    </script>

        </div>
    </div>
    <div id="cart-notification" class="cart-notification">
    <span id="notification-message"></span>
        <script>
function showCartNotification(message) {
    const notification = document.getElementById('cart-notification');
    const messageElement = document.getElementById('notification-message');
    messageElement.textContent = message;
    
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalUniqueItems = cart.length;
    
    const cartCountElement = document.getElementById('cart-count');
    if (cartCountElement) cartCountElement.textContent = totalUniqueItems;
}

function addToCart(productId, productName, productPrice, productImage) {
    let stockElem = document.querySelector(`#btn-${productId}`).parentElement.querySelector('.stock');
    let currentStock = parseInt(stockElem.textContent.replace('Stok: ', ''));

    if (currentStock <= 0) {
        alert('Stok produk sudah habis!');
        return;
    }

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existingItemIndex = cart.findIndex(item => item.id === productId);

    if (existingItemIndex !== -1 && cart[existingItemIndex].quantity >= 5) {
        alert(`Maksimal 5 produk ${productName} dapat ditambahkan ke keranjang.`);
        return;
    }

    // Update stok di database
    fetch('update_stock.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `productId=${encodeURIComponent(productId)}&quantity=1`
    })
    .then(response => response.text())
    .then(data => {
        // Update localStorage cart
        if (existingItemIndex !== -1) {
            cart[existingItemIndex].quantity += 1;
        } else {
            cart.push({
                id: productId,
                name: productName,
                price: parseFloat(productPrice),
                image: productImage,
                quantity: 1
            });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        showCartNotification(`${productName} telah ditambahkan ke keranjang!`);

        // Animasi tombol
        const btn = document.getElementById(`btn-${productId}`);
        btn.classList.add('added', 'pulsing');
        setTimeout(() => btn.classList.remove('pulsing'), 600);

        // Update stok tampilan
        stockElem.textContent = `Stok: ${currentStock - 1}`;
    })
    .catch(error => {
        console.error('Gagal mengupdate stok:', error);
        alert('Terjadi kesalahan saat menambahkan produk.');
    });
}


window.onload = function() {
    updateCartCount();
};
</script>

    </div>
</body>
</html>
