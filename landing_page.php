<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CrispJoy | Ngemil Lebih Seru</title>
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
      background-color: #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .logo {
      display: flex;
      align-items: center;
      font-size: 24px;
      font-weight: bold;
      color: #7da97b;
    }
    .logo img {
      width: 45px;
      border-radius: 50%;
      margin-right: 10px;
    }
    .signin-btn {
      background: #7da97b;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .signin-btn:hover {
      background: #5c8760;
    }
    .hero {
      background: url('foto/hero-snack.jpg') center/cover no-repeat;
      height: 400px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      padding: 20px;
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
      color: #7da97b;
      border: 2px solid #7da97b;
      padding: 12px 25px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .cta:hover {
      background: #7da97b;
      color: #fff;
    }
    .section {
      padding: 50px 10%;
      text-align: center;
    }
    .section h2 {
      font-size: 28px;
      color: #5f7c60;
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
      color: #666;
      margin-top: 20px;
    }
    footer {
      background: #7da97b;
      color: white;
      text-align: center;
      padding: 30px 10%;
      margin-top: 50px;
    }
    footer a {
      color: white;
      margin: 0 10px;
      text-decoration: none;
    }
    .hero {
    position: relative;
    background: url('foto/Crips.jpg') center/cover no-repeat;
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
    background: rgba(0, 0, 0, 0.5); /* blur hitam */
    backdrop-filter: blur(2px); /* efek blur */
    z-index: -1;
    }

  </style>
</head>
<body>

  <header>
    <div class="logo">
      <img src="foto/Crips.jpg" alt="Logo" />
      CrispJoy
    </div>
    <button class="signin-btn" onclick="location.href='login.php'">Sign In</button>
  </header>

  <section class="hero">
  <h1>Cemilan Seru untuk Hari yang Lebih Ceria!</h1>
  <p>Temukan berbagai macam snack yang lezat, gurih, dan bikin ketagihan hanya di CrispJoy.</p>
  <button class="cta" onclick="window.location.href='produk.php'">Mulai Belanja</button>
</section>


  <section class="section">
    <h2>Kategori Snack</h2>
    <p>Cokelat • Gurih • Manis • Ringan • Premium</p>
  </section>

  <section class="section">
    <h2>Produk Unggulan</h2>
    <div class="snack-grid">
      <div class="snack-box"><img src="foto/kitkat.jpg" alt="KitKat"></div>
      <div class="snack-box"><img src="foto/serealoreo.jpg" alt="Sereal Oreo"></div>
      <div class="snack-box"><img src="foto/kokokruns.jpg" alt="Koko Krunch"></div>
      <div class="snack-box"><img src="foto/diamond.jpg" alt="Diamond"></div>
      <div class="snack-box"><img src="foto/star.jpg" alt="Star"></div>
    </div>
  </section>

  <section class="section">
    <h2>Testimoni Pelanggan</h2>
    <p class="testimonial">"Snack-nya enak banget, pengiriman cepat! ⭐⭐⭐⭐⭐" – Dinda, Jakarta</p>
  </section>

  <footer>
    <p>&copy; 2025 CrispJoy. Semua Hak Dilindungi.</p>
    <p>
      <a href="#">Tentang Kami</a> | 
      <a href="#">Kontak</a> | 
      <a href="https://instagram.com">Instagram</a> | 
      <a href="https://wa.me/628997498189">WhatsApp</a>
    </p>
  </footer>

</body>
</html>
