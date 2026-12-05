<?php
require_once '../../koneksi.php';

$error = '';
$data = ['id_kelas' => '', 'nama' => '', 'tanggal' => '', 'status' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $kolom => $kosong) {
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
        $stmt = $koneksi->prepare('INSERT INTO pendaftaran (id_kelas, nama, tanggal, status) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('isss', $id_kelas, $data['nama'], $data['tanggal'], $data['status']);
        $stmt->execute();
        header('Location: index.php?ok=tambah');
        exit;
    }
}

$judul = 'Tambah Pendaftaran';
$tombol = 'Simpan';
require '../_atas.php';
?>
    <h1 class="h3 mb-3">Tambah Pendaftaran</h1>
<?php require '_form.php'; ?>
<?php require '../_bawah.php'; ?>
