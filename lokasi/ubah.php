<?php
require_once '../../koneksi.php';

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['id' => $id];
    foreach (['nama', 'latitude', 'longitude'] as $kolom) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

    if (mb_strlen($data['nama']) < 3) {
        $error = 'Nama lokasi minimal 3 karakter.';
    } elseif (!is_numeric($data['latitude']) || $data['latitude'] < -90 || $data['latitude'] > 90) {
        $error = 'Latitude harus angka antara -90 sampai 90.';
    } elseif (!is_numeric($data['longitude']) || $data['longitude'] < -180 || $data['longitude'] > 180) {
        $error = 'Longitude harus angka antara -180 sampai 180.';
    }

    if ($error === '') {
        $lat = (float) $data['latitude'];
        $lng = (float) $data['longitude'];
        $stmt = $koneksi->prepare('UPDATE lokasi SET nama = ?, latitude = ?, longitude = ? WHERE id = ?');
        $stmt->bind_param('sddi', $data['nama'], $lat, $lng, $id);
        $stmt->execute();
        header('Location: index.php?ok=ubah');
        exit;
    }
} else {
    // Pertama kali dibuka: ambil data lama berdasarkan id
    $stmt = $koneksi->prepare('SELECT * FROM lokasi WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if (!$data) {
        header('Location: index.php');   // id tidak ada
        exit;
    }
}

$judul = 'Ubah Lokasi';
$tombol = 'Simpan Perubahan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Ubah Lokasi</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
