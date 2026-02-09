<?php
session_start();
if (!isset($_SESSION['data'])) {
  header("Location: ../login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin</title>
</head>
<body>

<h1>Dashboard Admin</h1>
<p>Selamat datang, <?= $_SESSION['data']['nama_lengkap']; ?></p>

<a href="../../controllers/c_login.php?aksi=logout">Logout</a>

</body>
</html>
