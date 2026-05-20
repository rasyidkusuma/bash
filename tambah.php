<?php
require_once 'koneksi.php';

$message = '';
$nama = '';
$deskripsi = '';
$harga = 0.00;
$stok = 0;
$statusBaru = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_produk'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = floatval($_POST['harga'] ?? 0);
    $stok = intval($_POST['stok'] ?? 0);
    $statusBaru = isset($_POST['status_baru']);
    $gambarPath = null;

    if ($nama === '') {
        $message = 'Nama produk harus diisi.';
    } else {
        if (!empty($_FILES['gambar']['name'])) {
            $uploaded = uploadImageFile($_FILES['gambar']);
            if ($uploaded === null) {
                $message = 'Upload gambar gagal. Gunakan file JPG/PNG/GIF yang valid.';
            } else {
                $gambarPath = $uploaded;
            }
        }

        if ($message === '') {
            $idProduk = saveProduk($nama, $deskripsi, $harga, $stok, $gambarPath, $statusBaru);
            $message = 'Produk berhasil disimpan. ID produk: ' . $idProduk;
            $nama = '';
            $deskripsi = '';
            $harga = 0.00;
            $stok = 0;
            $statusBaru = false;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 600px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        input[type="file"] { margin-top: 4px; }
        input[type="submit"] { margin-top: 16px; padding: 10px 18px; }
        .message { margin: 16px 0; padding: 12px; background: #f0f8ff; border: 1px solid #cce; }
    </style>
</head>
<body>
    <h1>Tambah Produk</h1>
    <p><a href="produk.php">Kembali ke Daftar Produk</a></p>
    <?php if ($message !== ''): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" action="tambah.php" enctype="multipart/form-data">
        <label for="nama_produk">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" required value="<?= htmlspecialchars($nama) ?>">

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"><?= htmlspecialchars($deskripsi) ?></textarea>

        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" step="0.01" min="0" value="<?= htmlspecialchars($harga) ?>">

        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars($stok) ?>">

        <label for="gambar">Upload Gambar</label>
        <input type="file" id="gambar" name="gambar" accept="image/*">

        <label><input type="checkbox" name="status_baru" value="1" <?= $statusBaru ? 'checked' : '' ?>> Tandai sebagai produk terbaru</label>

        <input type="submit" value="Simpan Produk">
    </form>
</body>
</html>
