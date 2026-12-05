<?php
require_once '../../koneksi.php';

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['id' => $id];
    foreach (['nama', 'email', 'sandi'] as $kolom) {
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
        $stmt = $koneksi->prepare('UPDATE akun SET nama = ?, email = ?, sandi = ? WHERE id = ?');
        $stmt->bind_param('sssi', $data['nama'], $data['email'], $hash, $id);
        $stmt->execute();
        header('Location: index.php?ok=ubah');
        exit;
    }
} else {
    // Pertama kali dibuka: ambil data lama berdasarkan id
    $stmt = $koneksi->prepare('SELECT * FROM akun WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if (!$data) {
        header('Location: index.php');   // id tidak ada
        exit;
    }
    $data['sandi'] = '';   // hash lama tidak ditampilkan
}

$judul = 'Ubah Akun';
$tombol = 'Simpan Perubahan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Ubah Akun</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
