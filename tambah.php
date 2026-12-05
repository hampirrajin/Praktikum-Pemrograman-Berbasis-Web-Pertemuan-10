<?php
require_once '../../koneksi.php';

$error = '';
$data = ['nama' => '', 'ikon' => '', 'deskripsi' => '', 'penanggung_jawab' => '', 'cp' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $kolom => $kosong) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

    if (mb_strlen($data['nama']) < 3) {
        $error = 'Nama kategori minimal 3 karakter.';
    } elseif ($data['ikon'] === '' || mb_strlen($data['ikon']) > 4) {
        $error = 'Isi ikon dengan satu emoji.';
    } elseif (mb_strlen($data['deskripsi']) < 5) {
        $error = 'Deskripsi minimal 5 karakter.';
    } elseif (mb_strlen($data['penanggung_jawab']) < 3) {
        $error = 'Nama penanggung jawab minimal 3 karakter.';
    } elseif (!preg_match('/^[0-9]{10,14}$/', $data['cp'])) {
        $error = 'Nomor CP harus 10 sampai 14 angka.';
    }

    if ($error === '') {
        $stmt = $koneksi->prepare('INSERT INTO kategori (nama, ikon, deskripsi, penanggung_jawab, cp) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $data['nama'], $data['ikon'], $data['deskripsi'], $data['penanggung_jawab'], $data['cp']);
        $stmt->execute();
        header('Location: index.php?ok=tambah');
        exit;
    }
}

$judul = 'Tambah Kategori';
$tombol = 'Simpan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Tambah Kategori</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
