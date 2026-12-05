<?php
require_once '../../koneksi.php';

$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = ['id' => $id];
    foreach (['id_kelas', 'nama', 'tanggal', 'status'] as $kolom) {
        $data[$kolom] = trim($_POST[$kolom] ?? '');
    }

    if (!ctype_digit($data['id_kelas']) || !ambil_semua('SELECT id FROM kelas WHERE id = ?', 'i', $data['id_kelas'])) {
        $error = 'Pilih kelas yang ada di tabel kelas.';
    } elseif (mb_strlen($data['nama']) < 3) {
        $error = 'Nama peserta minimal 3 karakter.';
    } elseif (mb_strlen($data['tanggal']) < 6) {
        $error = 'Isi tanggal, contoh: 3 Des 2026.';
    } elseif ($data['status'] !== 'Menunggu' && $data['status'] !== 'Diterima') {
        $error = 'Status harus Menunggu atau Diterima.';
    }

    if ($error === '') {
        $id_kelas = (int) $data['id_kelas'];
        $stmt = $koneksi->prepare('UPDATE pendaftaran SET id_kelas = ?, nama = ?, tanggal = ?, status = ? WHERE id = ?');
        $stmt->bind_param('isssi', $id_kelas, $data['nama'], $data['tanggal'], $data['status'], $id);
        $stmt->execute();
        header('Location: index.php?ok=ubah');
        exit;
    }
} else {
    // Pertama kali dibuka: ambil data lama berdasarkan id
    $stmt = $koneksi->prepare('SELECT * FROM pendaftaran WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if (!$data) {
        header('Location: index.php');   // id tidak ada
        exit;
    }
}

$judul = 'Ubah Pendaftaran';
$tombol = 'Simpan Perubahan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Ubah Pendaftaran</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
