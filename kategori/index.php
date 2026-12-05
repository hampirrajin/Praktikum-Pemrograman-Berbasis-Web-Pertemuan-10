<?php
require_once '../../koneksi.php';
$judul = 'Data Kategori';
require '../_atas.php';
$hasil = $koneksi->query('SELECT * FROM kategori ORDER BY id');
?>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h3 mb-0">Data Kategori</h1>
      <div>
        <a href="../index.php" class="btn btn-outline-secondary">&larr; Kembali ke Admin</a>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Kategori</a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-striped align-middle bg-white">
        <thead>
          <tr><th>ID</th><th>Ikon</th><th>Nama</th><th>Deskripsi</th><th>Penanggung Jawab</th><th>CP</th><th>Aksi</th></tr>
        </thead>
        <tbody>
<?php while ($b = $hasil->fetch_assoc()) { ?>
          <tr>
            <td><?= $b['id'] ?></td>
            <td><?= e($b['ikon']) ?></td>
            <td><?= e($b['nama']) ?></td>
            <td><?= e($b['deskripsi']) ?></td>
            <td><?= e($b['penanggung_jawab']) ?></td>
            <td><?= e($b['cp']) ?></td>
            <td class="text-nowrap">
              <a href="ubah.php?id=<?= $b['id'] ?>" class="btn btn-warning btn-sm">Ubah</a>
              <form action="hapus.php" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
<?php } ?>
<?php if ($hasil->num_rows === 0) { ?>
          <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
<?php } ?>
        </tbody>
      </table>
    </div>
<?php require '../_bawah.php'; ?>
