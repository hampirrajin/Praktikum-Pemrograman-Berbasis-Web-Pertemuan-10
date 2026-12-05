<?php
require_once '../../koneksi.php';

$error = '';
$data = ['nama' => '', 'email' => '', 'sandi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $kolom => $kosong) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

    if (mb_strlen($data['nama']) < 3) {
        $error = 'Nama pengguna minimal 3 karakter.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email belum benar.';
    } elseif (mb_strlen($data['sandi']) < 6) {
        $error = 'Kata sandi minimal 6 karakter.';
    }

    if ($error === '') {
        $hash = password_hash($data['sandi'], PASSWORD_DEFAULT);   // sandi tidak disimpan apa adanya
        $stmt = $koneksi->prepare('INSERT INTO akun (nama, email, sandi) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $data['nama'], $data['email'], $hash);
        $stmt->execute();
        header('Location: index.php?ok=tambah');
        exit;
    }
}

$judul = 'Tambah Akun';
$tombol = 'Simpan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Tambah Akun</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
