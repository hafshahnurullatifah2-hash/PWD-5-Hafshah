<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id = $id");
$buku = mysqli_fetch_assoc($query);

if (!$buku) {
    header("Location: index.php");
    exit;
}

// UPDATE: Simpan perubahan stok, edisi, atau detail buku
if (isset($_POST['update'])) {
    $judul   = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $penulis = mysqli_real_escape_string($conn, trim($_POST['penulis']));
    $edisi   = mysqli_real_escape_string($conn, trim($_POST['edisi']));
    $stok    = max(0, (int) $_POST['stok']);

    mysqli_query($conn, "UPDATE buku SET 
        judul = '$judul',
        penulis = '$penulis',
        edisi = '$edisi',
        stok = $stok
        WHERE id = $id
    ");

    header("Location: index.php?status=updated");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Buku - Perpustakaan Digital</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="header">
    <div class="container">
      <h1>Edit Data Buku</h1>
      <p>Perbarui jumlah stok buku atau ubah edisi buku yang tersedia.</p>
    </div>
  </header>

  <main class="container edit-layout">
    <section class="card">
      <h2>Form Update Buku</h2>
      <p class="subtitle">ID Buku: #<?= $buku['id']; ?></p>

      <form method="POST" action="edit.php?id=<?= $buku['id']; ?>" class="form-vertical">
        <div class="form-group">
          <label for="judul">Judul Buku</label>
          <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($buku['judul']); ?>" required />
        </div>

        <div class="form-group">
          <label for="penulis">Penulis</label>
          <input type="text" id="penulis" name="penulis" value="<?= htmlspecialchars($buku['penulis']); ?>" required />
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="edisi">Edisi Buku</label>
            <input type="text" id="edisi" name="edisi" value="<?= htmlspecialchars($buku['edisi']); ?>" required />
          </div>

          <div class="form-group">
            <label for="stok">Jumlah Stok</label>
            <input type="number" id="stok" name="stok" min="0" value="<?= (int) $buku['stok']; ?>" required />
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
          <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>