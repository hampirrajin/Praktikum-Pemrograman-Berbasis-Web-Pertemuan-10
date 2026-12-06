<?php
// admin/_atas.php - kepala semua halaman admin. Halaman pemanggil mengisi $judul dulu.
$ke_admin = (realpath(dirname($_SERVER['SCRIPT_FILENAME'])) === realpath(__DIR__)) ? '' : '../';
$pesan_ok = [
    'tambah' => 'Data berhasil ditambahkan.',
    'ubah'   => 'Data berhasil diubah.',
    'hapus'  => 'Data berhasil dihapus.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> | Admin SkillShare Campus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="<?= $ke_admin ?>index.php">Admin SkillShare Campus</a>
      <a class="btn btn-outline-light btn-sm" href="<?= $ke_admin ?>../index.php">Lihat Website</a>
    </div>
  </nav>
  <main class="container py-4">
<?php if (isset($_GET['ok']) && isset($pesan_ok[$_GET['ok']])) { ?>
    <div class="alert alert-success"><?= e($pesan_ok[$_GET['ok']]) ?></div>
<?php } ?>
