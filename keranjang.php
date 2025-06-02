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
    <title>Keranjang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
    function renderCartItems() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const now = Date.now();
    // Filter produk yang belum lewat 1 menit
    cart = cart.filter(item => !item.addedAt || (now - item.addedAt < 60000));
    localStorage.setItem('cart', JSON.stringify(cart));

    const container = document.getElementById('keranjang-container');
    const totalAmountElement = document.getElementById('total-amount');
    container.innerHTML = '';

    if (cart.length === 0) {
        container.innerHTML = '<p>Tidak ada produk di keranjang.</p>';
        totalAmountElement.textContent = 'Rp 0';
        return;
    }

    let totalAmount = 0;
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        totalAmount += itemTotal;
        container.innerHTML += `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}" style="width: 80px; height: 80px; border-radius: 10px;">
                <div>
                    <h4>${item.name}</h4>
                    <p>Rp ${item.price.toLocaleString()}</p>
                    <p>Jumlah: ${item.quantity}</p>
                    <div class="quantity-controls">
                        <button onclick="updateQuantity('${item.id}', -1)">-</button>
                        <span>${item.quantity}</span>
                        <button onclick="updateQuantity('${item.id}', 1)">+</button>
                    </div>
                </div>
            </div>
        `;
    });

    totalAmountElement.textContent = `Rp ${totalAmount.toLocaleString()}`;
}


    function updateQuantity(productId, change) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const index = cart.findIndex(item => item.id === productId);
    
    if (index !== -1) {
        cart[index].quantity += change;
        if (cart[index].quantity <= 0) cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        renderCartItems();
    }
}


    function updateCartCount() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        const cartCountElement = document.getElementById('cart-count');
        if (cartCountElement) cartCountElement.textContent = totalItems;
    }

    // Panggil saat halaman dimuat
    window.onload = function() {
        updateCartCount();
        renderCartItems();
        setInterval(renderCartItems, 10000); // cek setiap 10 detik
    }
</script>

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
    .cart-item {
        display: flex;
        gap: 20px;
        background-color: #ffffff;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        align-items: center;
    }

    .cart-item img {
        border-radius: 10px;
        width: 80px;
        height: 80px;
    }

    .cart-item h4 {
        margin: 0;
        font-size: 18px;
        color: #333;
    }

    .cart-item p {
        margin: 0;
        color: #555;
    }

    .quantity-controls {
        margin-top: 10px;
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .quantity-controls button {
        padding: 5px 10px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .quantity-controls button:hover {
        background-color: #388E3C;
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
        <h2 class="breadcrumb"><a href="transaksi_lama.php">Transaksi</a><a href ="transaksi.php">/ + Transaksi Baru</a> / Keranjang</h2>
        </div>
        <div class="data-category">
            <div class="header">
                <h3>Keranjang</h3>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <!-- Ikon keranjang -->
                    <button onclick="window.location.href='keranjang.php';" style="background: none; border: none; cursor: pointer;">
                        <i class="fas fa-shopping-cart" style="font-size: 20px; color: white;"></i></button> 
                </div>
            </div>
            <div class= "keranjang-container" id="keranjang-container" style="display: flex; flex-direction: column; gap: 10px;"></div>
        <div id="checkout-container" class="checkout-container" style="display: none;">
            <button class="checkout-btn" onclick="checkout()">Checkout</button></div>
            <div id="checkout-summary" class="checkout-summary" style="
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background-color: #ffffff; 
            padding: 15px; 
            margin-top: 20px; 
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        ">
            <h4>Total Pembayaran: <span id="total-amount">Rp 0</span></h4>
            <button onclick="openModal()" style="
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        ">
            Checkout
        </button>
        <!-- Modal Checkout -->
        <div id="checkoutModal" style="
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 999;
            justify-content: center;
            align-items: center;
        ">
            <div style="
                background-color: white;
                padding: 20px;
                border-radius: 10px;
                width: 400px;
                max-width: 90%;
                text-align: center;
            ">
               <h3>Total Bayar: <span id="modal-total">Rp 0</span></h3>
                <label for="member-phone">Nomor Telepon Member:</label><br>
                <input type="text" id="member-phone" placeholder="08xxxxxxxxxx" style="width: 100%; padding: 8px; margin: 10px 0;"><br>
                <small style="color: green;">* Jika nomor terdaftar sebagai member, Anda akan mendapatkan diskon 10% dan tambahan 1.000 poin.</small>

                <label for="amount-paid">Jumlah Uang Dibayar:</label><br>
                <input type="number" id="amount-paid" placeholder="Masukkan jumlah uang" style="width: 100%; padding: 8px; margin: 10px 0;" oninput="hitungKembalian();"><br>
                <p id="change-output" style="font-weight:bold;color:#388E3C;"></p>


                <div style="margin-top: 15px;">
                    <button onclick="handlePayment()" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px;">Bayar</button>
                    <button onclick="closeModal()" style="padding: 10px 20px; background-color: #ccc; border: none; border-radius: 5px; margin-left: 10px;">Batal</button>
                </div>
            </div>
        </div>
            <script>
            function openModal() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
        
            const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
            document.getElementById('modal-total').textContent = `Rp ${total.toLocaleString()}`;
            document.getElementById('checkoutModal').style.display = 'flex';
            document.getElementById('amount-paid').value = '';
            document.getElementById('change-output').textContent = '';
        }

        function closeModal() {
            document.getElementById('checkoutModal').style.display = 'none';
        }
        
        // console.log("handlePayment() triggered");
        function hitungKembalian() {
    const totalText = document.getElementById('modal-total').textContent;
    const total = parseInt(totalText.replace(/[^\d]/g, ''), 10);
    const bayar = parseInt(document.getElementById('amount-paid').value, 10);
    let kembalian = 0;
    if (!isNaN(bayar) && bayar >= total) {
        kembalian = bayar - total;
    }
    document.getElementById('change-output').textContent = "Kembalian: Rp " + kembalian.toLocaleString();
}

        function handlePayment() {
            const totalText = document.getElementById('modal-total').textContent;
            const total = parseInt(totalText.replace(/[^\d]/g, ''), 10);

            const bayar = parseInt(document.getElementById('amount-paid').value, 10);
            const phone = document.getElementById('member-phone').value.trim();

            if (isNaN(bayar) || bayar < total) {
                alert("Jumlah yang dibayar tidak cukup.");
                return;
            }

            const change = bayar - total;
            document.getElementById('change-output').value = `Rp ${change.toLocaleString()}`;

            // Lanjut ke proses checkout - kirim data ke server
            const cart = JSON.parse(localStorage.getItem('cart')) || [];

            fetch('checkout_process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
               body: JSON.stringify({
                cart: cart,
                phone: phone,
                total: total,
                bayar: bayar,
                kembali: change,
                isMember: phone !== "" // true kalau member
                })

            })
            .then(res => res.text())
            .then(text => {
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    alert("Server membalas sesuatu yang bukan JSON. Cek console.");
                    return;
                }

                if (data.success) {
                    localStorage.removeItem('cart');
                    updateCartCount();
                    renderCartItems();
                    closeModal();
                    // Jika uang pas, langsung ke struk, kembalian 0
                    window.location.href = 'struk.php?code=' + data.code + '&paid=' + bayar + '&total=' + total + '&change=' + change;
                } else {
                    alert("Terjadi kesalahan saat menyimpan transaksi.");
                }
            })
        }

            setInterval(function() {
                fetch('update_member_status.php');
            }, 30000); // cek setiap 30 detik


        </script>
        </div>
        </div>
    </div>
</body>
</html>
