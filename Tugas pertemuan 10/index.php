<?php
require_once 'koneksi.php';
require_login();

$currentUser = $_SESSION['user'];
$books = load_books();

// CREATE: Tambah buku baru
if (isset($_POST['tambah'])) {
    $judul   = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $edisi   = trim($_POST['edisi'] ?? '');
    $stok    = max(0, (int) ($_POST['stok'] ?? 0));

    if ($judul !== '' && $penulis !== '' && $edisi !== '') {
        $maxId = 0;
        foreach ($books as $b) {
            if ((int) $b['id'] > $maxId) {
                $maxId = (int) $b['id'];
            }
        }

        $newBook = [
            'id'      => $maxId + 1,
            'judul'   => $judul,
            'penulis' => $penulis,
            'edisi'   => $edisi,
            'stok'    => $stok
        ];

        array_unshift($books, $newBook);
        save_books($books);
        header("Location: index.php?status=created");
        exit;
    }
}

// DELETE: Hapus buku berdasarkan ID
if (isset($_GET['hapus'])) {
    $hapusId = (int) $_GET['hapus'];
    $books = array_values(array_filter($books, function ($b) use ($hapusId) {
        return (int) $b['id'] !== $hapusId;
    }));

    save_books($books);
    header("Location: index.php?status=deleted");
    exit;
}

$total_buku = count($books);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Perpustakaan Digital - CRUD & Session</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header class="header">
    <div class="container header-flex">
      <div>
        <h1>Perpustakaan Digital</h1>
        <p>Manajemen koleksi buku (Create, Read, Update, Delete) dengan Session PHP</p>
      </div>
      <div class="session-box">
        <span class="session-user">
          Login sebagai: <strong><?= htmlspecialchars($currentUser['nama']); ?></strong> (@<?= htmlspecialchars($currentUser['username']); ?>)
        </span>
        <a href="logout.php" class="btn btn-sm btn-delete">Logout</a>
      </div>
    </div>
  </header>

  <main class="container main-layout">
    <!-- Form Create Buku -->
    <section class="card">
      <h2>Tambah Buku Baru</h2>
      <p class="subtitle">Masukkan detail buku ke dalam katalog perpustakaan.</p>

      <form method="POST" action="index.php" class="form-vertical">
        <div class="form-group">
          <label for="judul">Judul Buku</label>
          <input type="text" id="judul" name="judul" placeholder="Contoh: Struktur Data" required />
        </div>

        <div class="form-group">
          <label for="penulis">Penulis</label>
          <input type="text" id="penulis" name="penulis" placeholder="Contoh: Rinaldi Munir" required />
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="edisi">Edisi Buku</label>
            <input type="text" id="edisi" name="edisi" placeholder="Contoh: Edisi 3" required />
          </div>

          <div class="form-group">
            <label for="stok">Jumlah Stok</label>
            <input type="number" id="stok" name="stok" min="0" value="1" required />
          </div>
        </div>

        <button type="submit" name="tambah" class="btn btn-primary">Simpan Buku</button>
      </form>
    </section>

    <!-- Tabel Read & Delete -->
    <section class="card">
      <div class="table-header">
        <div>
          <h2>Daftar Koleksi Buku</h2>
          <p class="subtitle">Total: <?= $total_buku; ?> judul buku</p>
        </div>

        <?php if (isset($_GET['status'])): ?>
          <span class="alert-badge">
            <?php
              if ($_GET['status'] === 'created') echo "Buku berhasil ditambahkan";
              elseif ($_GET['status'] === 'updated') echo "Data buku berhasil diperbarui";
              elseif ($_GET['status'] === 'deleted') echo "Buku berhasil dihapus";
            ?>
          </span>
        <?php endif; ?>
      </div>

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Judul Buku</th>
              <th>Penulis</th>
              <th>Edisi</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($total_buku > 0): ?>
              <?php $no = 1; ?>
              <?php foreach ($books as $row): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><strong><?= htmlspecialchars($row['judul']); ?></strong></td>
                  <td><?= htmlspecialchars($row['penulis']); ?></td>
                  <td><?= htmlspecialchars($row['edisi']); ?></td>
                  <td>
                    <?php if ((int) $row['stok'] > 0): ?>
                      <span class="badge-stock stock-available"><?= (int) $row['stok']; ?> tersedia</span>
                    <?php else: ?>
                      <span class="badge-stock stock-empty">Habis (0)</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="action-group">
                      <a href="edit.php?id=<?= (int) $row['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                      <a href="index.php?hapus=<?= (int) $row['id']; ?>"
                         class="btn btn-sm btn-delete"
                         onclick="return confirm('Yakin ingin menghapus buku ini?');">Hapus</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="empty-state">Belum ada data buku.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>