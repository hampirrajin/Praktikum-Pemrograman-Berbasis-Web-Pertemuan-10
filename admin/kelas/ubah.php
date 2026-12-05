<?php
require_once '../../koneksi.php';

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['id' => $id];
    foreach (['nama', 'kategori', 'pengajar', 'jadwal', 'lokasi', 'kuota', 'deskripsi'] as $kolom) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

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
        $stmt = $koneksi->prepare('UPDATE kelas SET nama = ?, kategori = ?, pengajar = ?, jadwal = ?, lokasi = ?, kuota = ?, deskripsi = ? WHERE id = ?');
        $stmt->bind_param('sssssisi', $data['nama'], $data['kategori'], $data['pengajar'], $data['jadwal'], $data['lokasi'], $kuota, $data['deskripsi'], $id);
        $stmt->execute();
        header('Location: index.php?ok=ubah');
        exit;
    }
} else {
    // Pertama kali dibuka: ambil data lama berdasarkan id
    $stmt = $koneksi->prepare('SELECT * FROM kelas WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if (!$data) {
        header('Location: index.php');   // id tidak ada
        exit;
    }
}

$judul = 'Ubah Kelas';
$tombol = 'Simpan Perubahan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Ubah Kelas</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
