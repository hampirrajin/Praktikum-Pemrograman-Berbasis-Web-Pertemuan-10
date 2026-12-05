<?php
// terima.php - dipanggil tombol "Terima" di tabel.php (Raga). Mengubah status SATU pendaftaran.
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $koneksi->prepare("UPDATE pendaftaran SET status = 'Diterima' WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: tabel.php?ok=1');
exit;
