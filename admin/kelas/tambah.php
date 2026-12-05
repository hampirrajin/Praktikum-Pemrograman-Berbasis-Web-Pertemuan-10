<?php
require_once '../../koneksi.php';

$error = '';
$data = ['nama' => '', 'kategori' => '', 'pengajar' => '', 'jadwal' => '', 'lokasi' => '', 'kuota' => '', 'deskripsi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $kolom => $kosong) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

    // Periksa isian satu per satu (sama seperti di UTS)
    if (mb_strlen($data['nama']) < 5) {
        $error = 'Nama kelas minimal 5 karakter.';
    } elseif ($data['kategori'] === '') {
        $error = 'Pilih salah satu kategori.';
    } elseif (mb_strlen($data['pengajar']) < 3) {
        $error = 'Nama pengajar minimal 3 karakter.';
    } elseif (mb_strlen($data['jadwal']) < 5) {
        $error = 'Isi jadwal, contoh: Sabtu, 28 Nov 2026 - 10.00';
    } elseif ($data['lokasi'] === '') {
        $error = 'Pilih lokasi.';
    } elseif (!ctype_digit($data['kuota']) || $data['kuota'] < 1 || $data['kuota'] > 100) {
        $error = 'Kuota harus angka bulat antara 1 sampai 100.';
    } elseif (mb_strlen($data['deskripsi']) < 15) {
        $error = 'Deskripsi minimal 15 karakter.';
    }

    if ($error === '') {
        $kuota = (int) $data['kuota'];
        $stmt = $koneksi->prepare('INSERT INTO kelas (nama, kategori, pengajar, jadwal, lokasi, kuota, deskripsi) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssis', $data['nama'], $data['kategori'], $data['pengajar'], $data['jadwal'], $data['lokasi'], $kuota, $data['deskripsi']);
        $stmt->execute();
        header('Location: index.php?ok=tambah');
        exit;
    }
}

$judul = 'Tambah Kelas';
$tombol = 'Simpan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Tambah Kelas</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
