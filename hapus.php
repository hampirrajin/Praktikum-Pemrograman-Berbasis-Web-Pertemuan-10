<?php
require_once '../../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $koneksi->prepare('DELETE FROM kategori WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: index.php?ok=hapus');
exit;
