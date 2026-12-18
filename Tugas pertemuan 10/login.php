<?php
require_once 'koneksi.php';

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = '';
$info = '';

if (isset($_GET['registered'])) {
    $info = 'Registrasi berhasil! Silakan login menggunakan akun Anda.';
} elseif (isset($_GET['auth']) && $_GET['auth'] === 'required') {
    $error = 'Silakan login terlebih dahulu untuk mengakses halaman perpustakaan.';
} elseif (isset($_GET['logout'])) {
    $info = 'Anda telah keluar dari session.';
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $users = load_users();
    $user = find_user_by_username($users, $username);

    if ($user !== null && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'       => (int) $user['id'],
            'nama'     => $user['nama'],
            'username' => $user['username'],
            'login_at' => date('Y-m-d H:i:s')
        ];

        header("Location: index.php");
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Perpustakaan Digital</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="header">
    <div class="container">
      <h1>Login Perpustakaan Digital</h1>
      <p>Masuk menggunakan session untuk mengelola data buku.</p>
    </div>
  </header>

  <main class="container auth-layout">
    <section class="card">
      <h2>Masuk ke Akun</h2>
      <p class="subtitle">Akun bawaan: username <strong>admin</strong>, password <strong>admin123</strong></p>

      <?php if ($info !== ''): ?>
        <div class="alert-info"><?= htmlspecialchars($info); ?></div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div class="alert-error"><?= htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST" action="login.php">
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Masukkan username" required />
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Masukkan password" required />
        </div>

        <button type="submit" name="login" class="btn btn-primary">Login</button>
      </form>

      <p class="auth-switch">
        Belum punya akun? <a href="register.php">Register di sini</a>
      </p>
    </section>
  </main>
</body>
</html>