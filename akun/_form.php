<?php
// Form yang dipakai tambah.php dan ubah.php.
// Dari halaman pemanggil: $data (isi kotak), $error (pesan), $tombol (tulisan tombol)
// Di form ubah, kotak sandi sengaja kosong di awal: isi sandi baru (minimal 6 karakter) lalu simpan.
?>
<?php if ($error !== '') { ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php } ?>
    <form method="post" class="card card-body shadow-sm">
<?php if (isset($data['id'])) { ?>
      <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
<?php } ?>
      <div class="mb-3">
        <label class="form-label" for="nama">Nama Pengguna</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($data['nama']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($data['email']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="sandi">Kata Sandi</label>
        <input type="password" class="form-control" id="sandi" name="sandi" value="<?= e($data['sandi']) ?>" placeholder="Minimal 6 karakter">
      </div>
      <div>
        <button type="submit" class="btn btn-primary"><?= e($tombol) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
      </div>
    </form>
