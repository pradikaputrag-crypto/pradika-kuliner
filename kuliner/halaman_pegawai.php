<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pegawai | Kuliner Modern</title>
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #ffffff;
      color: #333;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      background-color: #ffffff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: 600;
      color: #2a9d8f;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    .nav-links a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: color 0.3s;
    }

    .nav-links a:hover {
      color: #2a9d8f;
    }

    .pegawai-dashboard {
      padding: 60px 50px;
      text-align: center;
    }

    .pegawai-dashboard h1 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .pegawai-dashboard p {
      font-size: 1.2rem;
      margin-bottom: 40px;
    }

    .pegawai-actions {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
    }

    .pegawai-card {
      background-color: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      width: 280px;
      text-align: center;
    }

    .pegawai-card h3 {
      font-size: 1.4rem;
      margin-bottom: 10px;
    }

    .btn {
      padding: 12px 20px;
      background-color: #2a9d8f;
      color: #fff;
      border: none;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      display: inline-block;
      margin-top: 15px;
      transition: background 0.3s;
    }

    .btn:hover {
      background-color: #21867a;
    }

    footer {
      margin-top: 80px;
      text-align: center;
      padding: 20px;
      background-color: #f1f1f1;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header>
    <nav class="navbar">
      <div class="logo">Pegawai Panel</div>
      <ul class="nav-links">
        <li><a href="pegawai.php">Dashboard</a></li>
        <li><a href="#">Pesanan</a></li>
        <li><a href="#">Laporan</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Pegawai Dashboard -->
  <section class="pegawai-dashboard">
    <h1>Selamat Datang, Pegawai!</h1>
    <p>Gunakan panel ini untuk menangani pesanan dan laporan harian di KulinerModern.</p>

    <div class="pegawai-actions">
      <div class="pegawai-card">
        <h3>Pesanan Aktif</h3>
        <p>Lihat dan proses pesanan yang sedang berlangsung.</p>
        <a href="#" class="btn">Lihat Pesanan</a>
      </div>
      <div class="pegawai-card">
        <h3>Riwayat Pesanan</h3>
        <p>Cek pesanan yang telah selesai dan riwayat pelanggan.</p>
        <a href="#" class="btn">Riwayat</a>
      </div>
      <div class="pegawai-card">
        <h3>Laporan Harian</h3>
        <p>Isi dan kirim laporan aktivitas harian pegawai.</p>
        <a href="#" class="btn">Isi Laporan</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 KulinerModern. Panel Pegawai.</p>
  </footer>
</body>
</html>
