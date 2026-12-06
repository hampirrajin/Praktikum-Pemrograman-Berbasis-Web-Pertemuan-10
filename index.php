<?php require_once 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda | SkillShare Campus</title>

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
        <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="kelas.php">Daftar Kelas</a></li>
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

  <!-- Bagian atas Beranda -->
  <section class="hero text-white text-center py-5">
    <div class="container py-4">
      <h1 class="display-5 fw-bold text-white">Belajar Keterampilan Baru dari Teman Sekampus</h1>
      <p class="lead mt-3">SkillShare Campus membantu mahasiswa menawarkan dan mencari sesi belajar singkat, mulai dari musik, komputer, hingga komunikasi.</p>
      <a href="kelas.php" class="btn btn-light btn-lg me-2">Lihat Kelas</a>
      <a href="tambah.php" class="btn btn-outline-light btn-lg">Tambah Kelas</a>
    </div>
  </section>

  <main class="container py-4">
    <!-- ===== HALAMAN BERANDA (Fany) ===== -->
    <!-- 3 angka ringkasan (dihitung PHP dari database) -->
    <div class="row g-3 mb-5">
      <div class="col-md-4">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <div class="display-5 fw-bold text-primary" id="stat-kelas"><?= hitung('SELECT COUNT(*) FROM kelas') ?></div>
            <div class="text-muted">Kelas tersedia</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <div class="display-5 fw-bold text-primary" id="stat-pendaftaran"><?= hitung('SELECT COUNT(*) FROM pendaftaran') ?></div>
            <div class="text-muted">Pendaftaran</div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <div class="display-5 fw-bold text-primary" id="stat-pengajar"><?= hitung('SELECT COUNT(DISTINCT pengajar) FROM kelas') ?></div>
            <div class="text-muted">Pengajar</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Kartu kategori: satu kartu untuk setiap baris tabel kategori -->
    <h2 class="text-center mb-4">Kategori Keterampilan</h2>
    <div class="row g-4">
<?php foreach (ambil_semua('SELECT * FROM kategori ORDER BY id') as $k) { ?>
      <div class="col-md-4">
        <a href="kelas.php" class="card h-100 text-center text-decoration-none shadow-sm">
          <div class="card-body py-4">
            <div class="ikon-besar"><?= e($k['ikon']) ?></div>
            <h3 class="h5 text-dark mt-2"><?= e($k['nama']) ?></h3>
            <p class="text-muted mb-0"><?= e($k['deskripsi']) ?></p>
          </div>
        </a>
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
  </script>
</body>
</html>
