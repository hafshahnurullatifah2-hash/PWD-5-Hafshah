<?php
require_once 'koneksi.php';

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['register'])) {
    $nama       = trim($_POST['nama'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    $users = load_users();

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($password) < 4) {
        $error = 'Password minimal 4 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (find_user_by_username($users, $username) !== null) {
        $error = 'Username sudah terdaftar, gunakan username lain.';
    } else {
        $maxId = 0;
        foreach ($users as $u) {
            if ((int) $u['id'] > $maxId) {
                $maxId = (int) $u['id'];
            }
        }

        $users[] = [
            'id'       => $maxId + 1,
            'nama'     => $nama,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];

        save_users($users);
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - Perpustakaan Digital</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="header">
    <div class="container">
      <h1>Registrasi Akun</h1>
      <p>Buat akun baru untuk mengakses sistem manajemen perpustakaan.</p>
    </div>
  </header>

  <main class="container auth-layout">
    <section class="card">
      <h2>Daftar Akun Baru</h2>
      <p class="subtitle">Lengkapi data pendaftaran di bawah ini.</p>

      <?php if ($error !== ''): ?>
        <div class="alert-error"><?= htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST" action="register.php">
        <div class="form-group">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required />
        </div>

        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Masukkan username" required />
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Minimal 4 karakter" required />
        </div>

        <div class="form-group">
          <label for="konfirmasi_password">Konfirmasi Password</label>
          <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password" required />
        </div>

        <button type="submit" name="register" class="btn btn-primary">Daftar Sekarang</button>
      </form>

      <p class="auth-switch">
        Sudah punya akun? <a href="login.php">Login di sini</a>
      </p>
    </section>
  </main>
</body>
</html>