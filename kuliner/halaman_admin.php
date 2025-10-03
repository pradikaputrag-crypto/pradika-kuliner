<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin | Kuliner Modern</title>
  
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

    .admin-dashboard {
      padding: 60px 50px;
      text-align: center;
    }

    .admin-dashboard h1 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }

    .admin-dashboard p {
      font-size: 1.2rem;
      margin-bottom: 40px;
    }

    .admin-actions {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
    }

    .admin-card {
      background-color: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      width: 280px;
      text-align: center;
    }

    .admin-card h3 {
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
      <div class="logo">Admin Panel</div>
      <ul class="nav-links">
        <li><a href="admin.php">Dashboard</a></li>
        <li><a href="#">Kelola Menu</a></li>
        <li><a href="#">Pesanan</a></li>
        <li><a href="#">Pengguna</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- Admin Dashboard -->
  <section class="admin-dashboard">
    <h1>Selamat Datang, Admin!</h1>
    <p>Gunakan panel ini untuk mengelola konten situs KulinerModern.</p>

    <div class="admin-actions">
      <div class="admin-card">
        <h3>Kelola Menu</h3>
        <p>Tambah, ubah, atau hapus item makanan dan minuman.</p>
        <a href="#" class="btn">Masuk</a>
      </div>
      <div class="admin-card">
        <h3>Pesanan Masuk</h3>
        <p>Lihat dan kelola pesanan pelanggan secara real-time.</p>
        <a href="#" class="btn">Lihat</a>
      </div>
      <div class="admin-card">
        <h3>Data Pengguna</h3>
        <p>Kelola informasi pengguna yang terdaftar di sistem.</p>
        <a href="#" class="btn">Kelola</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 KulinerModern. Panel Admin.</p>
  </footer>
</body>
</html>
