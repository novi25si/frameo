<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FRAMEO - Self Photo Studio</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    body {
      background-color: #fffaf5;
      color: #362614;
      line-height: 1.5;
    }

    .navbar {
      background-color: #362614;
      padding: 18px 10%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #ffffff;
    }

    .logo {
      font-size: 20px;
      font-weight: 800;
      letter-spacing: 0.5px;
      text-decoration: none;
      color: #ffffff;
    }

    .nav-links {
      display: flex;
      gap: 28px;
      align-items: center;
      flex-wrap: wrap;
    }

    .nav-links a {
      color: #e2d5c8;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: #ff9233;
      font-weight: 700;
    }

    .btn-login-nav {
      border: 1px solid #ff9233;
      color: #ff9233 !important;
      padding: 7px 14px;
      border-radius: 7px;
      font-weight: 700 !important;
    }

    .container {
      width: 100%;
      max-width: 1000px;
      margin: 40px auto 56px;
      padding: 0 24px;
    }

    .hero-box {
      background-image: linear-gradient(
        to right,
        rgba(255, 237, 213, 0.96) 0%,
        rgba(255, 237, 213, 0.88) 48%,
        rgba(255, 237, 213, 0.14) 100%
      ), url("{{ asset('background.jpg') }}");
      background-size: cover;
      background-position: right center;
      background-repeat: no-repeat;
      border: 1px solid #fed7aa;
      border-radius: 16px;
      padding: 52px 44px;
      margin-bottom: 44px;
    }

    .hero-box h1 {
      font-size: 36px;
      font-weight: 800;
      color: #362614;
      line-height: 1.18;
      margin-bottom: 12px;
      text-transform: uppercase;
    }

    .hero-box p {
      font-size: 15px;
      color: #7c2d12;
      margin-bottom: 24px;
      max-width: 440px;
    }

    .hero-meta {
      margin-top: 14px;
      font-size: 13px;
      font-weight: 500;
      color: #5c3a21;
    }

    .btn-orange {
      display: inline-block;
      background-color: #d94e00;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      padding: 13px 28px;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-decoration: none;
      text-align: center;
    }

    .btn-orange:hover {
      background-color: #b84200;
    }

    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 12px;
      margin-bottom: 20px;
    }

    .section-title {
      font-size: 18px;
      font-weight: 800;
      color: #b84200;
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }

    .section-link {
      font-size: 13.5px;
      font-weight: 700;
      color: #b84200;
      text-decoration: none;
    }

    .paket-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-bottom: 44px;
    }

    .paket-card {
      position: relative;
      background-color: #ffffff;
      border: 1px solid #fed7aa;
      border-radius: 14px;
      padding: 24px 22px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .paket-card.featured {
      border: 2px solid #d94e00;
      box-shadow: 0 10px 24px rgba(217, 78, 0, 0.1);
    }

    .popular-tag {
      position: absolute;
      top: -12px;
      right: 18px;
      background-color: #362614;
      color: #fffaf5;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      padding: 4px 10px;
      border-radius: 999px;
    }

    .paket-name {
      font-size: 14px;
      font-weight: 800;
      color: #b84200;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      margin-bottom: 6px;
    }

    .paket-price {
      font-size: 24px;
      font-weight: 800;
      color: #362614;
      margin-bottom: 4px;
    }

    .paket-desc {
      font-size: 13.5px;
      color: #78716c;
      margin-bottom: 18px;
    }

    .paket-card .btn-orange {
      width: 100%;
    }

    .steps-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }

    .step-card {
      background-color: #fff4e8;
      border: 1px solid #fed7aa;
      border-radius: 12px;
      padding: 18px 20px;
    }

    .step-number {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background-color: #362614;
      color: #ffffff;
      font-size: 12px;
      font-weight: 800;
      margin-bottom: 10px;
    }

    .step-card h3 {
      font-size: 14.5px;
      font-weight: 700;
      color: #362614;
      margin-bottom: 4px;
    }

    .step-card p {
      font-size: 13px;
      color: #6b5340;
    }

    @media (max-width: 768px) {
      .navbar {
        padding: 16px 20px;
        flex-direction: column;
        gap: 12px;
      }
      .paket-grid,
      .steps-grid {
        grid-template-columns: 1fr;
      }
      .hero-box {
        padding: 32px 24px;
      }
      .hero-box h1 {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>

  <header class="navbar">
    <a href="{{ route('home') }}" class="logo">FRAMEO</a>
    <nav class="nav-links">
      <a href="{{ route('home') }}" class="active">Beranda</a>
      <a href="{{ route('paket.index') }}">Paket Foto</a>
      <a href="{{ route('reservasi') }}">Reservasi</a>
      <a href="{{ route('status') }}">Status</a>
      <a href="{{ route('login') }}" class="btn-login-nav">Login Admin</a>
    </nav>
  </header>

  <main class="container">
    <section class="hero-box">
      <h1>MOMEN TERBAIK,<br>DALAM SATU FRAME.</h1>
      <p>Self photo studio untuk mengabadikan cerita bersama.</p>
      <a href="{{ route('reservasi') }}" class="btn-orange">BOOKING SEKARANG</a>
      <div class="hero-meta">Buka setiap hari, 10.00 – 21.00 WIB • Ganti dengan alamat studionya</div>
    </section>

    <div class="section-head">
      <h2 class="section-title">RINGKASAN PAKET</h2>
      <a href="{{ route('paket.index') }}" class="section-link">Lihat Detail Paket →</a>
    </div>

    <div class="paket-grid">
      <div class="paket-card">
        <div>
          <div class="paket-name">BASIC</div>
          <div class="paket-price">Rp75.000</div>
          <div class="paket-desc">1–2 orang • 15 menit</div>
        </div>
        <a href="{{ route('reservasi', ['paket' => 'Basic']) }}" class="btn-orange">BOOKING BASIC</a>
      </div>

      <div class="paket-card featured">
        <span class="popular-tag">Paling Laris</span>
        <div>
          <div class="paket-name">COUPLE</div>
          <div class="paket-price">Rp120.000</div>
          <div class="paket-desc">2 orang • 25 menit</div>
        </div>
        <a href="{{ route('reservasi', ['paket' => 'Couple']) }}" class="btn-orange">BOOKING COUPLE</a>
      </div>

      <div class="paket-card">
        <div>
          <div class="paket-name">GROUP</div>
          <div class="paket-price">Rp150.000</div>
          <div class="paket-desc">3–6 orang • 30 menit</div>
        </div>
        <a href="{{ route('reservasi', ['paket' => 'Group']) }}" class="btn-orange">BOOKING GROUP</a>
      </div>
    </div>

    <h2 class="section-title" style="margin-bottom: 20px;">CARA BOOKING</h2>
    <div class="steps-grid">
      <div class="step-card">
        <span class="step-number">1</span>
        <h3>Pilih Paket &amp; Jadwal</h3>
        <p>Tentukan paket favoritmu lalu isi tanggal dan jam sesi di halaman Reservasi.</p>
      </div>
      <div class="step-card">
        <span class="step-number">2</span>
        <h3>Datang &amp; Foto Bebas</h3>
        <p>Gunakan remote shutter sendiri tanpa fotografer agar pose lebih santai.</p>
      </div>
      <div class="step-card">
        <span class="step-number">3</span>
        <h3>Cetak &amp; Terima File</h3>
        <p>Pilih foto terbaik untuk langsung dicetak dan unduh semua file digitalnya.</p>
      </div>
    </div>
  </main>

</body>
</html>
