<?php
session_start();
if (isset($_SESSION['data'])) {
  header("Location: admin/dashboard.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form action="../controllers/c_login.php?aksi=login" method="POST">
  <label>Username</label><br>
  <input type="text" name="username" required><br><br>

  <label>Password</label><br>
  <input type="password" name="password" required><br><br>

  <button type="submit">Login</button>
</form>

<p>Belum punya akun? <a href="registrasi.php">Registrasi</a></p>

</body>
</html>
