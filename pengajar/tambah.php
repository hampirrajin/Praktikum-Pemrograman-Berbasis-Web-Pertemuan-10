<?php
require_once '../../koneksi.php';

$error = '';
$data = ['nama' => '', 'kontak' => '', 'kategori' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $kolom => $kosong) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

    if (mb_strlen($data['nama']) < 3) {
        $error = 'Nama pengajar minimal 3 karakter.';
    } elseif (!preg_match('/^[0-9]{10,14}$/', $data['kontak'])) {
        $error = 'Kontak harus 10 sampai 14 angka.';
    } elseif ($data['kategori'] === '') {
        $error = 'Pilih salah satu kategori.';
    }

    if ($error === '') {
        $stmt = $koneksi->prepare('INSERT INTO pengajar (nama, kontak, kategori) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $data['nama'], $data['kontak'], $data['kategori']);
        $stmt->execute();
        header('Location: index.php?ok=tambah');
        exit;
    }
}

$judul = 'Tambah Pengajar';
$tombol = 'Simpan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Tambah Pengajar</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
