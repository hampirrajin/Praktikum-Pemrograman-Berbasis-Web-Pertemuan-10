<?php
require_once '../../koneksi.php';

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['id' => $id];
    foreach (['nama', 'kontak', 'kategori'] as $kolom) {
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
        $stmt = $koneksi->prepare('UPDATE pengajar SET nama = ?, kontak = ?, kategori = ? WHERE id = ?');
        $stmt->bind_param('sssi', $data['nama'], $data['kontak'], $data['kategori'], $id);
        $stmt->execute();
        header('Location: index.php?ok=ubah');
        exit;
    }
} else {
    // Pertama kali dibuka: ambil data lama berdasarkan id
    $stmt = $koneksi->prepare('SELECT * FROM pengajar WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if (!$data) {
        header('Location: index.php');   // id tidak ada
        exit;
    }
}

$judul = 'Ubah Pengajar';
$tombol = 'Simpan Perubahan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Ubah Pengajar</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
