<?php
require_once '../../koneksi.php';

$error = '';
$data = ['nama' => '', 'latitude' => '', 'longitude' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $kolom => $kosong) {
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
        $stmt = $koneksi->prepare('INSERT INTO lokasi (nama, latitude, longitude) VALUES (?, ?, ?)');
        $stmt->bind_param('sdd', $data['nama'], $lat, $lng);
        $stmt->execute();
        header('Location: index.php?ok=tambah');
        exit;
    }
}

$judul = 'Tambah Lokasi';
$tombol = 'Simpan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Tambah Lokasi</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
