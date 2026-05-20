<?php
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: produk.php');
    exit;
}

$id = intval($_GET['id']);

$stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die('Produk tidak ditemukan');
}
$product = $result->fetch_assoc();
$stmt->close();

$message = '';
$statusBaru = false;
$gambarPath = $product['gambar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_produk'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $harga = floatval($_POST['harga'] ?? 0);
    $stok = intval($_POST['stok'] ?? 0);
    $statusBaru = isset($_POST['status_baru']);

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
            $stmt = $koneksi->prepare("UPDATE produk SET nama_produk = ?, deskripsi = ?, harga = ?, stok = ?, gambar = ? WHERE id_produk = ?");
            $stmt->bind_param('ssdisi', $nama, $deskripsi, $harga, $stok, $gambarPath, $id);
            if (!$stmt->execute()) {
                die('Gagal mengupdate produk: ' . $stmt->error);
            }
            $stmt->close();

            removeProdukBaru($id);
            if ($statusBaru) {
                markProdukBaru($id);
            }

            header('Location: produk.php');
            exit;
        }
    }
}

$stmt = $koneksi->prepare("SELECT COUNT(*) as cnt FROM baru WHERE produk_id = ? AND status_baru = 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$isBaru = ($res && $res['cnt'] > 0);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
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
    <h1>Edit Produk</h1>
    <p><a href="produk.php">Kembali ke Daftar Produk</a></p>
    <?php if ($message !== ''): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" action="edit.php?id=<?= urlencode($id) ?>" enctype="multipart/form-data">
        <label for="nama_produk">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" required value="<?= htmlspecialchars($product['nama_produk']) ?>">

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"><?= htmlspecialchars($product['deskripsi']) ?></textarea>

        <label for="harga">Harga</label>
        <input type="number" id="harga" name="harga" step="0.01" min="0" value="<?= htmlspecialchars($product['harga']) ?>">

        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars($product['stok']) ?>">

        <label for="gambar">Upload Gambar Baru</label>
        <input type="file" id="gambar" name="gambar" accept="image/*">
        <?php if (!empty($product['gambar'])): ?>
            <p>Gambar saat ini: <img src="<?= htmlspecialchars($product['gambar']) ?>" alt="gambar produk" style="max-width:120px;"></p>
        <?php endif; ?>

        <label><input type="checkbox" name="status_baru" value="1" <?= $isBaru ? 'checked' : '' ?>> Tandai sebagai produk terbaru</label>

        <input type="submit" value="Simpan Perubahan">
    </form>
</body>
</html>
