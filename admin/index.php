<?php
require_once '../koneksi.php';
$judul = 'Menu Admin';
require '_atas.php';

// [nama menu, folder, pemilik, nama tabel, halaman UTS yang menampilkannya]
$menu = [
    ['Kategori',    'kategori',    'Fany',  'kategori',    'Beranda'],
    ['Kelas',       'kelas',       'Aura',  'kelas',       'Daftar Kelas dan Detail'],
    ['Lokasi',      'lokasi',      'Dela',  'lokasi',      'Peta'],
    ['Akun',        'akun',        'Hasbi', 'akun',        'Statistik'],
    ['Pendaftaran', 'pendaftaran', 'Raga',  'pendaftaran', 'Data Pendaftaran'],
    ['Pengajar',    'pengajar',    'Lingga','pengajar',    'Tambah Kelas'],
];
?>
    <h1 class="h3 mb-1">Admin SkillShare Campus</h1>
    <p class="text-muted mb-4">Pilih data yang mau dikelola.</p>

    <div class="row g-3">
<?php foreach ($menu as $m) { ?>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h2 class="h5">Data <?= e($m[0]) ?></h2>
            <p class="mb-1 small text-muted">Dikelola: <?= e($m[2]) ?> &middot; tampil di halaman <?= e($m[4]) ?></p>
            <p class="mb-3"><span class="badge bg-secondary"><?= hitung('SELECT COUNT(*) FROM ' . $m[3]) ?> data</span></p>
            <a href="<?= e($m[1]) ?>/index.php" class="btn btn-primary btn-sm">Buka</a>
          </div>
        </div>
      </div>
<?php } ?>
    </div>
<?php require '_bawah.php'; ?>
