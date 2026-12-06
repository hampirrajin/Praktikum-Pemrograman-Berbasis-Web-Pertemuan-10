<?php
require_once 'koneksi.php';

// Pilihan di form diambil dari tabel. Kalau tabelnya belum ada, dipakai daftar cadangan.
$daftar_pengajar = array_column(ambil_semua('SELECT nama FROM pengajar ORDER BY nama'), 'nama');
$daftar_kategori = array_column(ambil_semua('SELECT nama FROM kategori ORDER BY id'), 'nama') ?: ['Musik', 'Komputer', 'Komunikasi'];
$daftar_lokasi = array_column(ambil_semua('SELECT nama FROM lokasi ORDER BY id'), 'nama') ?: ['Gedung A', 'Gedung B', 'Gedung C', 'Aula'];

$error = '';
$data = ['nama' => '', 'kategori' => '', 'pengajar' => '', 'jadwal' => '', 'lokasi' => '', 'kuota' => '', 'deskripsi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $kolom => $kosong) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

    // Cek isian satu per satu (sama seperti di UTS). Salah satu salah -> pesan error, tidak disimpan.
    if (mb_strlen($data['nama']) < 5) {
        $error = 'Nama kelas minimal 5 karakter.';
    } elseif (!in_array($data['kategori'], $daftar_kategori, true)) {
        $error = 'Pilih salah satu kategori.';
    } elseif (!in_array($data['pengajar'], $daftar_pengajar, true)) {
        $error = 'Pilih pengajar dari daftar.';
    } elseif (mb_strlen($data['jadwal']) < 5) {
        $error = 'Isi jadwal, contoh: Sabtu, 28 Nov 2026 - 10.00';
    } elseif (!in_array($data['lokasi'], $daftar_lokasi, true)) {
        $error = 'Pilih lokasi di kampus.';
    } elseif (!ctype_digit($data['kuota']) || $data['kuota'] < 1 || $data['kuota'] > 100) {
        $error = 'Kuota harus angka bulat antara 1 sampai 100.';
    } elseif (mb_strlen($data['deskripsi']) < 15) {
        $error = 'Deskripsi minimal 15 karakter.';
    }

    if ($error === '') {
        try {
            $kuota = (int) $data['kuota'];
            $stmt = $koneksi->prepare('INSERT INTO kelas (nama, kategori, pengajar, jadwal, lokasi, kuota, deskripsi) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssis', $data['nama'], $data['kategori'], $data['pengajar'], $data['jadwal'], $data['lokasi'], $kuota, $data['deskripsi']);
            $stmt->execute();
            header('Location: kelas.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = 'Kelas belum bisa disimpan. Pastikan tabel kelas (milik Aura) sudah dibuat.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Kelas | SkillShare Campus</title>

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
        <li class="nav-item"><a class="nav-link active" href="tambah.php">Tambah Kelas</a></li>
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
    <!-- ===== HALAMAN TAMBAH KELAS (Lingga) ===== -->
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <h1 class="h2 text-center mb-4">Tambah Kelas</h1>

        <div class="card shadow-sm">
          <div class="card-body p-4">
<?php if ($error !== '') { ?>
            <div id="pesan-error" class="alert alert-danger"><?= e($error) ?></div>
<?php } ?>

            <form method="post" novalidate>
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Kelas</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= e($data['nama']) ?>" placeholder="Contoh: Belajar Ukulele 1 Jam">
              </div>

              <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select class="form-select" id="kategori" name="kategori">
                  <option value="">-- Pilih Kategori --</option>
<?php foreach ($daftar_kategori as $pilihan) { ?>
                  <option value="<?= e($pilihan) ?>" <?= $data['kategori'] === $pilihan ? 'selected' : '' ?>><?= e($pilihan) ?></option>
<?php } ?>
                </select>
              </div>

              <div class="mb-3">
                <label for="pengajar" class="form-label">Nama Pengajar</label>
                <!-- Pilihan pengajar diambil dari tabel pengajar (Admin &rarr; Pengajar) -->
                <select class="form-select" id="pengajar" name="pengajar">
                  <option value="">-- Pilih Pengajar --</option>
<?php foreach ($daftar_pengajar as $pilihan) { ?>
                  <option value="<?= e($pilihan) ?>" <?= $data['pengajar'] === $pilihan ? 'selected' : '' ?>><?= e($pilihan) ?></option>
<?php } ?>
                </select>
              </div>

              <div class="mb-3">
                <label for="jadwal" class="form-label">Jadwal</label>
                <input type="text" class="form-control" id="jadwal" name="jadwal" value="<?= e($data['jadwal']) ?>" placeholder="Contoh: Sabtu, 28 Nov 2026 - 10.00">
              </div>

              <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi di Kampus</label>
                <select class="form-select" id="lokasi" name="lokasi">
                  <option value="">-- Pilih Lokasi --</option>
<?php foreach ($daftar_lokasi as $pilihan) { ?>
                  <option value="<?= e($pilihan) ?>" <?= $data['lokasi'] === $pilihan ? 'selected' : '' ?>><?= e($pilihan) ?></option>
<?php } ?>
                </select>
              </div>

              <div class="mb-3">
                <label for="kuota" class="form-label">Kuota (Jumlah Peserta)</label>
                <input type="number" class="form-control" id="kuota" name="kuota" min="1" max="100" value="<?= e($data['kuota']) ?>" placeholder="Contoh: 10">
              </div>

              <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Cerita singkat yang akan dipelajari"><?= e($data['deskripsi']) ?></textarea>
              </div>

              <button type="submit" class="btn btn-primary w-100">Simpan Kelas</button>
            </form>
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
  </script>
</body>
</html>
