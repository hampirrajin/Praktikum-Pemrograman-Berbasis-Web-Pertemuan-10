<?php
// Form yang dipakai tambah.php dan ubah.php.
// Dari halaman pemanggil: $data (isi kotak), $error (pesan), $tombol (tulisan tombol)
// Pilihan kelas diambil dari tabel kelas (milik Aura).
$daftar_kelas = ambil_semua('SELECT id, nama FROM kelas ORDER BY id');
?>
<?php if ($error !== '') { ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php } ?>
    <form method="post" class="card card-body shadow-sm">
<?php if (isset($data['id'])) { ?>
      <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
<?php } ?>
      <div class="mb-3">
        <label class="form-label" for="id_kelas">Kelas</label>
        <select class="form-select" id="id_kelas" name="id_kelas">
          <option value="">-- Pilih Kelas --</option>
<?php foreach ($daftar_kelas as $kelas) { ?>
          <option value="<?= $kelas['id'] ?>" <?= (string) $data['id_kelas'] === (string) $kelas['id'] ? 'selected' : '' ?>><?= e($kelas['nama']) ?></option>
<?php } ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label" for="nama">Nama Peserta</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($data['nama']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="tanggal">Tanggal Daftar</label>
        <input type="text" class="form-control" id="tanggal" name="tanggal" value="<?= e($data['tanggal']) ?>" placeholder="Contoh: 3 Des 2026">
      </div>
      <div class="mb-3">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="Menunggu" <?= $data['status'] === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
          <option value="Diterima" <?= $data['status'] === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
        </select>
      </div>
      <div>
        <button type="submit" class="btn btn-primary"><?= e($tombol) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
