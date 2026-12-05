<?php
// Form yang dipakai tambah.php dan ubah.php.
// Dari halaman pemanggil: $data (isi kotak), $error (pesan), $tombol (tulisan tombol)
?>
<?php if ($error !== '') { ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php } ?>
    <form method="post" class="card card-body shadow-sm">
<?php if (isset($data['id'])) { ?>
      <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
<?php } ?>
      <div class="mb-3">
        <label class="form-label" for="nama">Nama Kategori</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($data['nama']) ?>" placeholder="Contoh: Olahraga">
      </div>
      <div class="mb-3">
        <label class="form-label" for="ikon">Ikon (emoji)</label>
        <input type="text" class="form-control" id="ikon" name="ikon" value="<?= e($data['ikon']) ?>" placeholder="Contoh: ⚽">
      </div>
      <div class="mb-3">
        <label class="form-label" for="deskripsi">Deskripsi Singkat</label>
        <input type="text" class="form-control" id="deskripsi" name="deskripsi" value="<?= e($data['deskripsi']) ?>" placeholder="Contoh: Futsal, Badminton, dan senam">
      </div>
      <div class="mb-3">
        <label class="form-label" for="penanggung_jawab">Penanggung Jawab</label>
        <input type="text" class="form-control" id="penanggung_jawab" name="penanggung_jawab" value="<?= e($data['penanggung_jawab']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="cp">Nomor CP</label>
        <input type="text" class="form-control" id="cp" name="cp" value="<?= e($data['cp']) ?>" placeholder="Contoh: 081234567890">
      </div>
      <div>
        <button type="submit" class="btn btn-primary"><?= e($tombol) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
