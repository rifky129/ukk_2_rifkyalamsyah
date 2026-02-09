<!DOCTYPE html>
<html>
<head>
  <title>Registrasi</title>
</head>
<body>

<h2>Registrasi</h2>

<form action="../controllers/c_login.php?aksi=registrasi" method="POST">
  <label>Nama Lengkap</label><br>
  <input type="text" name="nama_lengkap" required><br><br>

  <label>Username</label><br>
  <input type="text" name="username" required><br><br>

  <label>Password</label><br>
  <input type="password" name="password" required><br><br>

  <input type="hidden" name="role" value="admin">

  <button type="submit">Daftar</button>
</form>

<a href="login.php">Kembali ke Login</a>

</body>
</html>
