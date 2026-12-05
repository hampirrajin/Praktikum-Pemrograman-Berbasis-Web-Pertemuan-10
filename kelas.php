<?php
require_once 'koneksi.php';
$semua_kelas = ambil_semua('SELECT * FROM kelas ORDER BY id');
$daftar_kategori = array_column(ambil_semua('SELECT nama FROM kategori ORDER BY id'), 'nama') ?: ['Musik', 'Komputer', 'Komunikasi'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Kelas | SkillShare Campus</title>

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
    <!-- ===== HALAMAN DAFTAR KELAS (Aura) ===== -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h2 mb-0">Daftar Kelas</h1>
      <a href="tambah.php" class="btn btn-primary">+ Tambah Kelas</a>
    </div>

    <label for="cari" class="visually-hidden">Cari kelas</label>
    <input type="search" id="cari" class="form-control mb-4" placeholder="Cari nama kelas atau pengajar">

    <!-- Satu kolom untuk setiap kategori. Kartu kelas dibuat PHP dari tabel kelas. -->
    <div class="row g-4">
<?php foreach ($daftar_kategori as $kategori) { ?>
      <div class="col-md-4">
        <h2 class="h4"><?= e(ikon_kategori($kategori)) ?> Kelas <?= e($kategori) ?></h2>
        <p class="small text-muted">Penanggung jawab: <?= e(teks_pj($kategori)) ?></p>
<?php $ada = false; ?>
<?php foreach ($semua_kelas as $k) { ?>
<?php if ($k['kategori'] !== $kategori) { continue; } ?>
<?php $ada = true; $sisa = sisa_kuota($k); ?>
        <div class="card shadow-sm mb-3 kartu-kelas" data-cari="<?= e(mb_strtolower($k['nama'] . ' ' . $k['pengajar'])) ?>">
          <div class="card-body">
            <h3 class="h5 card-title"><?= e($k['nama']) ?></h3>
            <p class="card-text mb-1">Pengajar: <?= e($k['pengajar']) ?></p>
            <p class="card-text mb-2">Jadwal: <?= e($k['jadwal']) ?></p>
<?php if ($sisa <= 0) { ?>
            <p><span class="badge bg-danger">Kuota penuh</span></p>
<?php } else { ?>
            <p><span class="badge bg-primary">Sisa <?= $sisa ?> dari <?= $k['kuota'] ?> kursi</span></p>
<?php } ?>
            <a href="detail.php?id=<?= $k['id'] ?>" class="btn btn-primary btn-sm">Detail</a>
          </div>
        </div>
<?php } ?>
<?php if (!$ada) { ?>
        <p class="text-muted">Belum ada kelas.</p>
<?php } ?>
      </div>
<?php } ?>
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

    // Kotak cari: sembunyikan kartu yang tidak cocok dengan kata yang diketik
    document.getElementById('cari').addEventListener('input', function () {
      const kata = this.value.trim().toLowerCase();
      document.querySelectorAll('.kartu-kelas').forEach(function (kartu) {
        kartu.style.display = kartu.getAttribute('data-cari').includes(kata) ? '' : 'none';
      });
    });
  </script>
</body>
</html>
