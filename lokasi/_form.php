<?php
// Form yang dipakai tambah.php dan ubah.php.
// Dari halaman pemanggil: $data (isi kotak), $error (pesan), $tombol (tulisan tombol)
// Cara cari koordinat: Google Maps -> klik kanan di titik gedung -> klik angka koordinat -> tempel.
?>
<?php if ($error !== '') { ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php } ?>
    <form method="post" class="card card-body shadow-sm">
<?php if (isset($data['id'])) { ?>
      <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
<?php } ?>
      <div class="mb-3">
        <label class="form-label" for="nama">Nama Lokasi</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($data['nama']) ?>" placeholder="Contoh: Perpustakaan">
      </div>
      <div class="mb-3">
        <label class="form-label" for="latitude">Latitude</label>
        <input type="text" class="form-control" id="latitude" name="latitude" value="<?= e($data['latitude']) ?>" placeholder="Contoh: -6.938032">
      </div>
      <div class="mb-3">
        <label class="form-label" for="longitude">Longitude</label>
        <input type="text" class="form-control" id="longitude" name="longitude" value="<?= e($data['longitude']) ?>" placeholder="Contoh: 107.607218">
      </div>
      <div>
        <button type="submit" class="btn btn-primary"><?= e($tombol) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
