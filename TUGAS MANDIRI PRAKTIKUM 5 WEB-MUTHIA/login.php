<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Website</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>LOGIN WEBSITE</header>

  <div class="login-page">
    <div class="login-box">
      <h2>Login</h2>
      <form method="post" action="ceklogin.php">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <input type="submit" value="Login">
      </form>
    </div>
  </div>

  <footer>2025 Praktikum Web 5 — Muthia</footer>
</body>
</html>
