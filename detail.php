<?php
require_once 'koneksi.php';

// id kelas diambil dari alamat. Contoh: detail.php?id=2
$id = (int) ($_GET['id'] ?? 0);
$hasil = ambil_semua('SELECT * FROM kelas WHERE id = ?', 'i', $id);
if (!$hasil) {
    header('Location: kelas.php');   // id salah / kelas tidak ada: kembali ke Daftar Kelas
    exit;
}
$k = $hasil[0];
$sisa = sisa_kuota($k);
$persen = min(100, round(hitung_pendaftar($k['id']) / $k['kuota'] * 100));
$peserta = ambil_semua('SELECT nama, status FROM pendaftaran WHERE id_kelas = ? ORDER BY id', 'i', $k['id']);
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($k['nama']) ?> | SkillShare Campus</title>

  <!-- Bootstrap CSS (lewat CDN, tidak perlu instalasi) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS tambahan milik kita -->
  <link rel="stylesheet" href="css/style.css">

  <!-- JavaScript bersama (data dan fungsi yang dipakai semua halaman) -->
  <script src="js/script.js"></script>
  <!-- Kalau belum login, otomatis dikirim ke halaman Login -->
  <script>wajibLogin();</script>
</head>

<body>

  <!-- ===== NAVBAR (sama di semua halaman setelah login) ===== -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">SKILLSHARE CAMPUS</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-utama" aria-controls="menu-utama" aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu-utama">
        <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link active" href="kelas.php">Daftar Kelas</a></li>
        <li class="nav-item"><a class="nav-link" href="tambah.php">Tambah Kelas</a></li>
        <li class="nav-item"><a class="nav-link" href="tabel.php">Data Pendaftaran</a></li>
        <li class="nav-item"><a class="nav-link" href="statistik.php">Statistik</a></li>
        <li class="nav-item"><a class="nav-link" href="peta.php">Peta</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
        </ul>
        <span class="navbar-text me-3">Halo, <strong id="nama-user"></strong></span>
        <button type="button" id="tombol-keluar" class="btn btn-light btn-sm">Keluar</button>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <!-- ===== HALAMAN DETAIL KELAS (Aura) ===== -->
    <a href="kelas.php">&larr; Kembali ke Daftar Kelas</a>

<?php if ($pesan === 'ok') { ?>
    <div class="alert alert-success mt-3">Pendaftaran berhasil! Statusmu: Menunggu. Hubungi penanggung jawab: <?= e(teks_pj($k['kategori'])) ?></div>
<?php } elseif ($pesan === 'gagal') { ?>
    <div class="alert alert-warning mt-3">Pendaftaran tidak bisa diproses (kamu sudah terdaftar atau kuota penuh).</div>
<?php } ?>

    <div class="row g-4 mt-1">
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <span class="badge bg-primary"><?= e(ikon_kategori($k['kategori'])) ?> <?= e($k['kategori']) ?></span>
            <h1 class="h2 mt-2"><?= e($k['nama']) ?></h1>

            <dl class="row mt-3">
              <dt class="col-sm-4">Pengajar</dt>
              <dd class="col-sm-8"><?= e($k['pengajar']) ?></dd>
              <dt class="col-sm-4">Jadwal</dt>
              <dd class="col-sm-8"><?= e($k['jadwal']) ?></dd>
              <dt class="col-sm-4">Lokasi</dt>
              <dd class="col-sm-8"><?= e($k['lokasi']) ?></dd>
              <dt class="col-sm-4">Penanggung jawab pendaftaran</dt>
              <dd class="col-sm-8"><?= e(teks_pj($k['kategori'])) ?></dd>
            </dl>

            <h2 class="h5">Tentang kelas ini</h2>
            <p><?= e($k['deskripsi']) ?></p>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h2 class="h5">Kuota Kursi</h2>
            <p class="mb-1">Tersisa <strong><?= max(0, $sisa) ?></strong> dari <strong><?= $k['kuota'] ?></strong> kursi</p>
            <div class="progress mb-3">
              <div class="progress-bar" style="width: <?= $persen ?>%"></div>
            </div>

            <!-- Nama pendaftar diisi JavaScript dari akun yang sedang login (LocalStorage) -->
            <form method="post" action="daftar_kelas.php">
              <input type="hidden" name="id_kelas" value="<?= $k['id'] ?>">
              <input type="hidden" name="nama" id="nama-pendaftar">
              <button type="submit" id="tombol-daftar" class="btn btn-primary w-100"<?= $sisa <= 0 ? ' disabled' : '' ?>><?= $sisa <= 0 ? 'Kuota penuh' : 'Daftar Kelas' ?></button>
            </form>
            <p class="small text-muted mt-2 mb-0">Setelah mendaftar, statusmu Menunggu sampai penanggung jawab menerimanya.</p>

            <h3 class="h6 mt-4">Peserta terdaftar</h3>
            <ul id="detail-peserta">
<?php foreach ($peserta as $p) { ?>
              <li data-nama="<?= e($p['nama']) ?>" data-status="<?= e($p['status']) ?>"><?= e($p['nama']) ?> <?= badge_status($p['status']) ?></li>
<?php } ?>
<?php if (!$peserta) { ?>
              <li>Belum ada peserta.</li>
<?php } ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="border-top bg-light text-center text-muted py-3 mt-5">
    &copy; 2026 SkillShare Campus &middot; Proyek UTS Pemrograman Web
  </footer>

  <!-- Bootstrap JS (supaya tombol menu di layar kecil berfungsi) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ===== JavaScript khusus halaman ini ===== -->
  <script>
    siapkanNavbar();

    // Isi nama pendaftar dari akun yang login. Kalau sudah ada di daftar peserta, tombol dimatikan.
    const namaSaya = ambilUser();
    document.getElementById('nama-pendaftar').value = namaSaya;
    document.querySelectorAll('#detail-peserta li[data-nama]').forEach(function (li) {
      if (li.getAttribute('data-nama') === namaSaya) {
        const tombol = document.getElementById('tombol-daftar');
        tombol.disabled = true;
        tombol.textContent = 'Kamu sudah terdaftar (' + li.getAttribute('data-status') + ')';
      }
    });
  </script>
</body>
</html>
