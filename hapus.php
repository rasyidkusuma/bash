<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: produk.php');
    exit;
}

$id = intval($_GET['id']);

$stmt = $koneksi->prepare("DELETE FROM produk WHERE id_produk = ?");
$stmt->bind_param('i', $id);
if (!$stmt->execute()) {
    die('Gagal menghapus produk: ' . $stmt->error);
}
$stmt->close();

header('Location: produk.php');
exit;
