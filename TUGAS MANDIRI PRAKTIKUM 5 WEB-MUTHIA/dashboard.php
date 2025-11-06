<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="header-left">Dashboard Website</div>
    <div class="header-right">Hi, <?php echo $_SESSION['username']; ?></div>
  </header>

  
  <div class="container">
   
    <aside class="sidebar">
      <a href="dashboard.php">Dashboard</a>
      <a href="makanan.php">Makanan Khas</a>
      <a href="logout.php">Keluar</a>
    </aside>

  
    <section class="main-content">
      <h2>Selamat Datang!</h2>
      <p>Anda telah berhasil login ke sistem menggunakan session.</p>
      <p>Silakan pilih menu di sidebar untuk melihat halaman lain.</p>
    </section>
  </div>


  <footer> 2025 Praktikum Web 5 — Muthia</footer>
</body>
</html>
