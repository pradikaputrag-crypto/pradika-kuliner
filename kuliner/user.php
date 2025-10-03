<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Beranda User | Kuliner Modern</title>
  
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
      color: #e63946;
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
      color: #e63946;
    }

    .user-dashboard {
      padding: 60px 50px;
      text-align: center;
    }

    .user-dashboard h1 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .user-dashboard p {
      font-size: 1.2rem;
      margin-bottom: 40px;
    }

    .user-actions {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
    }

    .user-card {
      background-color: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      width: 280px;
      text-align: center;
    }

    .user-card h3 {
      font-size: 1.4rem;
      margin-bottom: 10px;
    }

    .btn {
      padding: 12px 20px;
      background-color: #e63946;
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
      background-color: #d62839;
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
      <div class="logo">KulinerModern</div>
      <ul class="nav-links">
        <li><a href="user.php">Beranda</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#pesanan">Pesanan Saya</a></li>
        <li><a href="#profil">Profil</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- User Dashboard -->
  <section class="user-dashboard">
    <h1>Selamat Datang di KulinerModern!</h1>
    <p>Pesan makanan favoritmu dan nikmati layanan terbaik dari kami.</p>

    <div class="user-actions">
      <div class="user-card">
        <h3>Lihat Menu</h3>
        <p>Jelajahi berbagai hidangan lezat yang tersedia hari ini.</p>
        <a href="#menu" class="btn">Lihat Menu</a>
      </div>
      <div class="user-card">
        <h3>Pesanan Saya</h3>
        <p>Lacak status dan riwayat pesanan kamu dengan mudah.</p>
        <a href="#pesanan" class="btn">Lihat Pesanan</a>
      </div>
      <div class="user-card">
        <h3>Edit Profil</h3>
        <p>Perbarui informasi akunmu kapan saja.</p>
        <a href="#profil" class="btn">Edit Profil</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 KulinerModern. Hak cipta dilindungi.</p>
  </footer>

</body>
</html>
