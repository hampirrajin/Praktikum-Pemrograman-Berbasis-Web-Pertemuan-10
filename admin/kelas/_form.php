<?php
// Form yang dipakai tambah.php dan ubah.php.
// Dari halaman pemanggil: $data (isi kotak), $error (pesan), $tombol (tulisan tombol)
// Pilihan kategori dan lokasi diambil dari tabel temanmu. Kalau tabelnya belum ada, dipakai daftar cadangan.
$daftar_kategori = array_column(ambil_semua('SELECT nama FROM kategori ORDER BY id'), 'nama') ?: ['Musik', 'Komputer', 'Komunikasi'];
$daftar_lokasi = array_column(ambil_semua('SELECT nama FROM lokasi ORDER BY id'), 'nama') ?: ['Gedung A', 'Gedung B', 'Gedung C', 'Aula'];
?>
<?php if ($error !== '') { ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php } ?>
    <form method="post" class="card card-body shadow-sm">
<?php if (isset($data['id'])) { ?>
      <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
<?php } ?>
      <div class="mb-3">
        <label class="form-label" for="nama">Nama Kelas</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($data['nama']) ?>">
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
      <div class="mb-3">
        <label class="form-label" for="pengajar">Nama Pengajar</label>
        <input type="text" class="form-control" id="pengajar" name="pengajar" value="<?= e($data['pengajar']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="jadwal">Jadwal</label>
        <input type="text" class="form-control" id="jadwal" name="jadwal" value="<?= e($data['jadwal']) ?>" placeholder="Contoh: Sabtu, 28 Nov 2026 - 10.00">
      </div>
      <div class="mb-3">
        <label class="form-label" for="lokasi">Lokasi</label>
        <select class="form-select" id="lokasi" name="lokasi">
          <option value="">-- Pilih Lokasi --</option>
<?php foreach ($daftar_lokasi as $pilihan) { ?>
          <option value="<?= e($pilihan) ?>" <?= $data['lokasi'] === $pilihan ? 'selected' : '' ?>><?= e($pilihan) ?></option>
<?php } ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label" for="kuota">Kuota</label>
        <input type="number" class="form-control" id="kuota" name="kuota" value="<?= e($data['kuota']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="deskripsi">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= e($data['deskripsi']) ?></textarea>
      </div>
      <div>
        <button type="submit" class="btn btn-primary"><?= e($tombol) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
