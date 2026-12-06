<?php
// Form yang dipakai tambah.php dan ubah.php.
// Dari halaman pemanggil: $data (isi kotak), $error (pesan), $tombol (tulisan tombol)
// Pilihan kategori dari tabel milik Fany. Kalau tabelnya belum ada, dipakai daftar cadangan.
$daftar_kategori = array_column(ambil_semua('SELECT nama FROM kategori ORDER BY id'), 'nama') ?: ['Musik', 'Komputer', 'Komunikasi'];
?>
<?php if ($error !== '') { ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php } ?>
    <form method="post" class="card card-body shadow-sm">
<?php if (isset($data['id'])) { ?>
      <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
<?php } ?>
      <div class="mb-3">
        <label class="form-label" for="nama">Nama Pengajar</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($data['nama']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="kontak">Kontak (nomor HP)</label>
        <input type="text" class="form-control" id="kontak" name="kontak" value="<?= e($data['kontak']) ?>" placeholder="Contoh: 081234567890">
      </div>
      <div class="mb-3">
        <label class="form-label" for="kategori">Kategori</label>
        <select class="form-select" id="kategori" name="kategori">
          <option value="">-- Pilih Kategori --</option>
<?php foreach ($daftar_kategori as $pilihan) { ?>
          <option value="<?= e($pilihan) ?>" <?= $data['kategori'] === $pilihan ? 'selected' : '' ?>><?= e($pilihan) ?></option>
<?php } ?>
        </select>
      </div>
      <div>
        <button type="submit" class="btn btn-primary"><?= e($tombol) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
