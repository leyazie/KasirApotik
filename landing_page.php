<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <title>Kasir Digital</title>
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fefefe;
      color: #333;
    }
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 10%;
      background-color: #ACE1AF;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .logo {
      display: flex;
      align-items: center;
      font-size: 24px;
      font-weight: bold;
      color: #355E3B;
    }
    .logo img {
      width: 45px;
      border-radius: 50%;
      margin-right: 10px;
    }
    .signin-btn {
      background: #355E3B;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .signin-btn:hover {
      background: #2d4f31;
    }

    .hero {
      position: relative;
      background: url('foto/apotek-hero.jpg') center/cover no-repeat;
      height: 400px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      padding: 20px;
      z-index: 1;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(2px);
      z-index: -1;
    }

    .hero h1 {
      font-size: 38px;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 18px;
      margin-bottom: 20px;
    }

    .cta {
      background: #fff;
      color: #355E3B;
      border: 2px solid #355E3B;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .cta:hover {
      background: #355E3B;
      color: #fff;
    }

    .section {
      padding: 50px 10%;
      text-align: center;
    }
    .section h2 {
      font-size: 28px;
      color: #355E3B;
      margin-bottom: 20px;
    }

    .snack-grid {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      justify-content: center;
    }
    .snack-box {
      width: 180px;
      height: 180px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .snack-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .testimonial {
      font-style: italic;
      color: #555;
      margin-top: 20px;
    }

    footer {
      background: #355E3B;
      color: white;
      text-align: center;
      padding: 30px 10%;
      margin-top: 50px;
    }

    footer a {
      color: white;
      margin: 0 10px;
      text-decoration: none;
      font-weight: bold;
    }
    
    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="foto/Crips.png" alt="Logo" />
      BettyCare
    </div>
    <button class="signin-btn" onclick="location.href='login.php'">Login Kasir</button>
  </header>

  <section class="hero">
    <h1>Kasir Apotek</h1>
    <p>Kelola stok obat dan transaksi lebih cepat & efisien bersama Apotek Sehat.</p>
    <button class="cta" onclick="window.location.href='about.php'">Tentang kami</button>
  </section>

  <section class="section">
    <h2>Kategori Produk</h2>
    <p>Obat Bebas • Obat Bebas Terbatas • Obat Keras • Obat Tradisional </p>
  </section>

  <section class="section">
    <h2>Produk Populer</h2>
    <div class="snack-grid">
      <div class="snack-box"><img src="foto/paracetamol.jpg" alt="Paracetamol"></div>
      <div class="snack-box"><img src="foto/bodrex.jpg" alt="Bodrex"></div>
      <div class="snack-box"><img src="foto/antangin.jpg" alt="Antangin"></div>
      <div class="snack-box"><img src="foto/diapet.jpg" alt="Diapet"></div>
      <div class="snack-box"><img src="foto/betadine.jpg" alt="Betadine"></div>
    </div>
  </section>

  <section class="section">
    <h2>Testimoni Pengguna</h2>
    <p class="testimonial">"Aplikasi ini memudahkan pencatatan dan pengelolaan apotek saya. 👍" – dr. Lina, Bandung</p>
  </section>

  <footer>
  <p>&copy; 2025 Apotek Sehat. Semua hak dilindungi.</p>
  <i class="fas fa-envelope"></i>
    <a href="mailto:info@bettycare.com" style="color: #ACE1AF;">info@bettycare.com</a><br>
    <i class="fab fa-instagram"></i>
    <a href="https://instagram.com/bettycare" target="_blank" style="color: #ACE1AF;">@bettycare</a>
  </p>
</footer>


</body>
</html>
