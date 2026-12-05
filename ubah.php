<?php
require_once '../../koneksi.php';

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['id' => $id];
    foreach (['nama', 'ikon', 'deskripsi', 'penanggung_jawab', 'cp'] as $kolom) {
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
        $stmt = $koneksi->prepare('UPDATE kategori SET nama = ?, ikon = ?, deskripsi = ?, penanggung_jawab = ?, cp = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $data['nama'], $data['ikon'], $data['deskripsi'], $data['penanggung_jawab'], $data['cp'], $id);
        $stmt->execute();
        header('Location: index.php?ok=ubah');
        exit;
    }
} else {
    // Pertama kali dibuka: ambil data lama berdasarkan id
    $stmt = $koneksi->prepare('SELECT * FROM kategori WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if (!$data) {
        header('Location: index.php');   // id tidak ada
        exit;
    }
}

$judul = 'Ubah Kategori';
$tombol = 'Simpan Perubahan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Ubah Kategori</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
