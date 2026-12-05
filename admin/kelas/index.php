<?php
require_once '../../koneksi.php';
$judul = 'Data Kelas';
require '../_atas.php';
$hasil = $koneksi->query('SELECT * FROM kelas ORDER BY id');
?>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h3 mb-0">Data Kelas</h1>
      <div>
        <a href="../index.php" class="btn btn-outline-secondary">&larr; Kembali ke Admin</a>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Kelas</a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-striped align-middle bg-white">
        <thead>
          <tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Pengajar</th><th>Jadwal</th><th>Lokasi</th><th>Kuota</th><th>Aksi</th></tr>
        </thead>
        <tbody>
<?php while ($k = $hasil->fetch_assoc()) { ?>
          <tr>
            <td><?= $k['id'] ?></td>
            <td><?= e($k['nama']) ?></td>
            <td><?= e($k['kategori']) ?></td>
            <td><?= e($k['pengajar']) ?></td>
            <td><?= e($k['jadwal']) ?></td>
            <td><?= e($k['lokasi']) ?></td>
            <td><?= $k['kuota'] ?></td>
            <td class="text-nowrap">
              <a href="ubah.php?id=<?= $k['id'] ?>" class="btn btn-warning btn-sm">Ubah</a>
              <form action="hapus.php" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus kelas ini?');">
                <input type="hidden" name="id" value="<?= $k['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
<?php } ?>
<?php if ($hasil->num_rows === 0) { ?>
          <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
<?php } ?>
        </tbody>
      </table>
    </div>
<?php require '../_bawah.php'; ?>
