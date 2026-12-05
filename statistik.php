<?php
require_once 'koneksi.php';

$semua_kelas = ambil_semua('SELECT * FROM kelas ORDER BY id');
$nama_kelas = [];
$kursi_diterima = [];
$kursi_menunggu = [];
$kursi_sisa = [];
$total_pendaftaran = 0;
$total_menunggu = 0;

// Jumlah pendaftar tiap kategori (kategori dari tabel kategori, mulai dari 0)
$per_kategori = [];
foreach (ambil_semua('SELECT nama FROM kategori ORDER BY id') as $kt) {
    $per_kategori[$kt['nama']] = 0;
}

foreach ($semua_kelas as $k) {
    $diterima = hitung_pendaftar($k['id'], 'Diterima');
    $menunggu = hitung_pendaftar($k['id'], 'Menunggu');

    $nama_kelas[] = $k['nama'];
    $kursi_diterima[] = $diterima;
    $kursi_menunggu[] = $menunggu;
    $kursi_sisa[] = max(0, sisa_kuota($k));
    $total_pendaftaran += $diterima + $menunggu;
    $total_menunggu += $menunggu;
    $per_kategori[$k['kategori']] = ($per_kategori[$k['kategori']] ?? 0) + $diterima + $menunggu;
}

$data_pie = [];
foreach ($per_kategori as $nama => $jumlah) {
    $data_pie[] = ['name' => $nama, 'y' => $jumlah];
}

// Pengguna: dari tabel akun (milik Hasbi). Sandi tidak diambil.
$daftar_akun = ambil_semua('SELECT id, nama, email FROM akun ORDER BY id');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Statistik | SkillShare Campus</title>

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
        <li class="nav-item"><a class="nav-link" href="kelas.php">Daftar Kelas</a></li>
        <li class="nav-item"><a class="nav-link" href="tambah.php">Tambah Kelas</a></li>
        <li class="nav-item"><a class="nav-link" href="tabel.php">Data Pendaftaran</a></li>
        <li class="nav-item"><a class="nav-link active" href="statistik.php">Statistik</a></li>
        <li class="nav-item"><a class="nav-link" href="peta.php">Peta</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
        </ul>
        <span class="navbar-text me-3">Halo, <strong id="nama-user"></strong></span>
        <button type="button" id="tombol-keluar" class="btn btn-light btn-sm">Keluar</button>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <!-- ===== HALAMAN STATISTIK (Hasbi) ===== -->
    <h1 class="h2 text-center">Statistik</h1>
    <p class="text-center text-muted mb-4">Ringkasan kelas, pendaftaran, dan pengguna yang dihitung langsung dari database.</p>

    <div class="row g-3 mb-4">
      <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <div class="display-5 fw-bold text-primary" id="total-kelas"><?= count($semua_kelas) ?></div>
            <div class="text-muted">Total kelas</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <div class="display-5 fw-bold text-primary" id="total-pendaftaran"><?= $total_pendaftaran ?></div>
            <div class="text-muted">Total pendaftaran</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <div class="display-5 fw-bold text-primary" id="total-menunggu"><?= $total_menunggu ?></div>
            <div class="text-muted">Menunggu diterima</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <div class="display-5 fw-bold text-primary" id="total-pengguna"><?= count($daftar_akun) ?></div>
            <div class="text-muted">Total pengguna</div>
          </div>
        </div>
      </div>
    </div>

    <div id="pesan-error" class="alert alert-warning" style="display: none"></div>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card shadow-sm"><div class="card-body">
          <div id="grafik-kuota" style="height: 400px"></div>
        </div></div>
      </div>
      <div class="col-lg-5">
        <div class="card shadow-sm"><div class="card-body">
          <div id="grafik-kategori" style="height: 400px"></div>
        </div></div>
      </div>
    </div>

    <div class="card shadow-sm mt-4">
      <div class="card-body">
        <h2 class="h5">Daftar Pengguna</h2>
        <div class="table-responsive">
          <table class="table table-sm mb-0" id="tabel-pengguna">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th></tr></thead>
            <tbody>
<?php foreach ($daftar_akun as $no => $a) { ?>
              <tr><td><?= $no + 1 ?></td><td><?= e($a['nama']) ?></td><td><?= e($a['email']) ?></td></tr>
<?php } ?>
<?php if (!$daftar_akun) { ?>
              <tr><td colspan="3" class="text-center text-muted">Belum ada pengguna.</td></tr>
<?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <footer class="border-top bg-light text-center text-muted py-3 mt-5">
    &copy; 2026 SkillShare Campus &middot; Proyek UTS Pemrograman Web
  </footer>

  <!-- Bootstrap JS (supaya tombol menu di layar kecil berfungsi) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/highcharts@13.1.1/highcharts.js"></script>

  <!-- ===== JavaScript khusus halaman ini ===== -->
  <script>
    siapkanNavbar();

    // Angka dari database (diisi PHP)
    const namaKelas = <?= json_encode($nama_kelas, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    const kursiDiterima = <?= json_encode($kursi_diterima) ?>;
    const kursiMenunggu = <?= json_encode($kursi_menunggu) ?>;
    const kursiSisa = <?= json_encode($kursi_sisa) ?>;
    const dataKategori = <?= json_encode($data_pie, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

    if (typeof Highcharts === 'undefined') {
      tampilkanError('Grafik belum bisa dimuat. Cek koneksi internet, lalu muat ulang halaman.');
    } else {
      // Grafik 1: batang, status pendaftar dan sisa kursi tiap kelas
      Highcharts.chart('grafik-kuota', {
        chart: { type: 'bar' },
        title: { text: 'Pendaftar dan Sisa Kursi per Kelas' },
        xAxis: { categories: namaKelas },
        yAxis: { min: 0, allowDecimals: false, title: { text: 'Jumlah kursi' } },
        plotOptions: { series: { stacking: 'normal' } },
        colors: ['#198754', '#FFC107', '#93C5FD'],
        series: [
          { name: 'Diterima', data: kursiDiterima },
          { name: 'Menunggu', data: kursiMenunggu },
          { name: 'Sisa kursi', data: kursiSisa }
        ],
        credits: { enabled: false }
      });

      // Grafik 2: lingkaran, jumlah pendaftar tiap kategori
      Highcharts.chart('grafik-kategori', {
        chart: { type: 'pie' },
        title: { text: 'Pendaftar per Kategori' },
        colors: ['#0B1B4D', '#2563EB', '#93C5FD', '#60A5FA', '#1D4ED8'],
        series: [{ name: 'Pendaftar', data: dataKategori }],
        credits: { enabled: false }
      });
    }
  </script>
</body>
</html>
