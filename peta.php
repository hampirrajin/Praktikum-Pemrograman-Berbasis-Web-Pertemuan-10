<?php
require_once 'koneksi.php';

$daftar_lokasi = ambil_semua('SELECT * FROM lokasi ORDER BY id');
$semua_kelas = ambil_semua('SELECT id, nama, jadwal, lokasi FROM kelas ORDER BY id');

// Satu titik peta untuk setiap baris tabel lokasi, lengkap dengan kelas yang ada di lokasi itu
$titik = [];
foreach ($daftar_lokasi as $l) {
    $kelas_di_sini = [];
    foreach ($semua_kelas as $k) {
        if ($k['lokasi'] === $l['nama']) {
            $kelas_di_sini[] = ['id' => (int) $k['id'], 'nama' => $k['nama'], 'jadwal' => $k['jadwal']];
        }
    }
    $titik[] = ['nama' => $l['nama'], 'lat' => (float) $l['latitude'], 'lng' => (float) $l['longitude'], 'kelas' => $kelas_di_sini];
}

// Cek: adakah kelas yang lokasinya belum terdaftar di tabel lokasi?
$nama_lokasi = array_column($daftar_lokasi, 'nama');
$lokasi_salah = [];
foreach ($semua_kelas as $k) {
    if (!in_array($k['lokasi'], $nama_lokasi, true)) {
        $lokasi_salah[] = '"' . $k['lokasi'] . '"';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peta Lokasi Kelas | SkillShare Campus</title>

  <!-- Bootstrap CSS (lewat CDN, tidak perlu instalasi) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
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
        <li class="nav-item"><a class="nav-link" href="statistik.php">Statistik</a></li>
        <li class="nav-item"><a class="nav-link active" href="peta.php">Peta</a></li>
        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
        </ul>
        <span class="navbar-text me-3">Halo, <strong id="nama-user"></strong></span>
        <button type="button" id="tombol-keluar" class="btn btn-light btn-sm">Keluar</button>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <!-- ===== HALAMAN PETA (Dela) ===== -->
    <h1 class="h2 text-center">Peta Lokasi Kelas</h1>
    <p class="text-center text-muted mb-1">Klik penanda untuk melihat kelas yang berlangsung di lokasi itu.</p>

<?php if ($lokasi_salah) { ?>
    <div class="alert alert-warning">Lokasi <?= e(implode(' ', array_unique($lokasi_salah))) ?> belum ada di tabel lokasi (Admin &rarr; Lokasi), jadi belum muncul di peta.</div>
<?php } ?>
    <div id="pesan-error" class="alert alert-warning" style="display: none"></div>

    <div id="peta" class="border rounded" style="height: 500px"></div>
  </main>

  <footer class="border-top bg-light text-center text-muted py-3 mt-5">
    &copy; 2026 SkillShare Campus &middot; Proyek UTS Pemrograman Web
  </footer>

  <!-- Bootstrap JS (supaya tombol menu di layar kecil berfungsi) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

  <!-- ===== JavaScript khusus halaman ini ===== -->
  <script>
    siapkanNavbar();

    // Data titik dari database (diisi PHP): [{nama, lat, lng, kelas: [{id, nama, jadwal}]}]
    const titik = <?= json_encode($titik, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

    if (typeof L === 'undefined') {
      // Leaflet gagal dimuat (biasanya karena internet mati)
      tampilkanError('Peta belum bisa dimuat. Cek koneksi internet, lalu muat ulang halaman.');
    } else {
      // 1) Buat peta dan pasang gambar petanya (OpenStreetMap)
      const peta = L.map('peta');
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(peta);

      // 2) Satu penanda untuk SETIAP baris tabel lokasi
      const semuaTitik = [];
      titik.forEach(function (t) {
        semuaTitik.push([t.lat, t.lng]);

        let daftarKelas = '';
        t.kelas.forEach(function (k) {
          daftarKelas += '<li><a href="detail.php?id=' + k.id + '">' + esc(k.nama) + '</a><br>' + esc(k.jadwal) + '</li>';
        });
        if (daftarKelas === '') {
          daftarKelas = '<li>Belum ada kelas di sini.</li>';
        }

        L.marker([t.lat, t.lng])
          .addTo(peta)
          .bindPopup('<strong>' + esc(t.nama) + '</strong><ul>' + daftarKelas + '</ul>');
      });

      // 3) Atur tampilan peta otomatis supaya semua penanda terlihat
      if (semuaTitik.length > 0) {
        peta.fitBounds(semuaTitik, { maxZoom: 17, padding: [30, 30] });
      } else {
        tampilkanError('Belum ada data lokasi. Tambahkan lewat Admin, menu Lokasi.');
        peta.setView([-6.9382, 107.6070], 17);
      }
    }
  </script>
</body>
</html>
