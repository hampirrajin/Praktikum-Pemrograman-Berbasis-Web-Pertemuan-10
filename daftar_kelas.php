<?php
// daftar_kelas.php - dipanggil tombol "Daftar Kelas" di detail.php (Aura). Menambah satu baris ke tabel pendaftaran.
require_once 'koneksi.php';

$id_kelas = (int) ($_POST['id_kelas'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$kelas = ambil_semua('SELECT * FROM kelas WHERE id = ?', 'i', $id_kelas);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$kelas || $nama === '') {
    header('Location: kelas.php');
    exit;
}

$sudah = ambil_semua('SELECT id FROM pendaftaran WHERE id_kelas = ? AND nama = ?', 'is', $id_kelas, $nama);
if (!$sudah && sisa_kuota($kelas[0]) > 0) {
    $tanggal = tanggal_hari_ini();
    $status = 'Menunggu';
    $stmt = $koneksi->prepare('INSERT INTO pendaftaran (id_kelas, nama, tanggal, status) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('isss', $id_kelas, $nama, $tanggal, $status);
    $stmt->execute();
    header('Location: detail.php?id=' . $id_kelas . '&pesan=ok');
    exit;
}
header('Location: detail.php?id=' . $id_kelas . '&pesan=gagal');
exit;
