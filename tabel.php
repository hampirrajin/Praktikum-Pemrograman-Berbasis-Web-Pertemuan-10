<?php
require_once 'koneksi.php';

$semua_pendaftaran = ambil_semua('SELECT * FROM pendaftaran ORDER BY id');
$peta_kelas = [];   // id kelas -> data kelasnya
foreach (ambil_semua('SELECT * FROM kelas') as $k) {
    $peta_kelas[$k['id']] = $k;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Pendaftaran | SkillShare Campus</title>

  <!-- Bootstrap CSS (lewat CDN, tidak perlu instalasi) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@10.3.0/dist/style.css">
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
        <li class="nav-item"><a class="nav-link active" href="tabel.php">Data Pendaftaran</a></li>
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
    <!-- ===== HALAMAN DATA PENDAFTARAN (Raga) ===== -->
    <h1 class="h2 text-center">Data Pendaftaran</h1>
    <p class="text-center text-muted mb-4">Pendaftar baru berstatus <strong>Menunggu</strong>. Penanggung jawab menekan tombol <strong>Terima</strong> untuk menerimanya.</p>

<?php if (isset($_GET['ok'])) { ?>
    <div class="alert alert-success">Pendaftaran diterima.</div>
<?php } ?>
    <div id="pesan-error" class="alert alert-warning" style="display: none"></div>

    <div class="card shadow-sm">
      <div class="card-body">
        <!-- table-responsive: di layar kecil tabel bisa digeser ke samping -->
        <div class="table-responsive">
        <table id="tabel-pendaftaran" class="table">
          <thead>
            <tr>
              <th>No</th>
              <th>Peserta</th>
              <th>Kelas</th>
              <th>Kategori</th>
              <th>Penanggung Jawab (CP)</th>
              <th>Tanggal Daftar</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="isi-tabel">
<?php $no = 0; ?>
<?php foreach ($semua_pendaftaran as $p) { ?>
<?php if (!isset($peta_kelas[$p['id_kelas']])) { continue; }   // kelasnya sudah dihapus, lewati ?>
<?php $kelas = $peta_kelas[$p['id_kelas']]; $no++; ?>
            <tr>
              <td><?= $no ?></td>
              <td><?= e($p['nama']) ?></td>
              <td><?= e($kelas['nama']) ?></td>
              <td><?= e($kelas['kategori']) ?></td>
              <td><?= e(teks_pj($kelas['kategori'])) ?></td>
              <td><?= e($p['tanggal']) ?></td>
              <td><?= badge_status($p['status']) ?></td>
              <td>
<?php if ($p['status'] === 'Menunggu') { ?>
                <form method="post" action="terima.php">
                  <input type="hidden" name="id" value="<?= $p['id'] ?>">
                  <button type="submit" class="btn btn-success btn-sm">Terima</button>
                </form>
<?php } else { ?>
                -
<?php } ?>
              </td>
            </tr>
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
  <script src="https://cdn.jsdelivr.net/npm/simple-datatables@10.3.0/dist/umd/simple-datatables.js"></script>

  <!-- ===== JavaScript khusus halaman ini ===== -->
  <script>
    siapkanNavbar();

    // Ubah tabel biasa menjadi tabel interaktif (cari, urutkan, halaman)
    if (typeof simpleDatatables === 'undefined') {
      // Pustaka tabel gagal dimuat (biasanya karena internet mati). Tabel biasa tetap tampil.
      tampilkanError('Fitur cari dan urutkan belum aktif. Cek koneksi internet, lalu muat ulang halaman.');
    } else {
      new simpleDatatables.DataTable('#tabel-pendaftaran', {
        searchable: true,        // ada kotak cari
        sortable: true,          // judul kolom bisa diklik untuk mengurutkan
        perPage: 10,             // 10 baris per halaman
        perPageSelect: [5, 10, 20],
        labels: {
          placeholder: 'Cari data...',
          perPage: 'data per halaman',
          noRows: 'Belum ada data pendaftaran',
          noResults: 'Tidak ada hasil yang cocok',
          info: 'Menampilkan {start} sampai {end} dari {rows} data'
        }
      });
    }
  </script>
</body>
</html>
