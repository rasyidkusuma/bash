<?php
require_once 'koneksi.php';

$sql = "SELECT * FROM produk ORDER BY tanggal_ditambahkan DESC";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        img { max-width: 120px; height: auto; }
    </style>
</head>
<body>
    <h1>Daftar Produk</h1>
    <p><a href="baru.php">Lihat Produk Terbaru</a> | <a href="tambah.php">Tambah Produk</a> | <a href="cart.php">Lihat Keranjang</a></p>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Tanggal Ditambahkan</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_produk']) ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['stok']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_ditambahkan']) ?></td>
                        <td>
                            <?php if (!empty($row['gambar'])): ?>
                                <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= urlencode($row['id_produk']) ?>">Edit</a> |
                            <a href="hapus.php?id=<?= urlencode($row['id_produk']) ?>" onclick="return confirm('Hapus produk ini?');">Hapus</a> |
                            <a href="cart.php?add=<?= urlencode($row['id_produk']) ?>">Tambah ke Keranjang</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Tidak ada produk dalam database.</p>
    <?php endif; ?>
</body>
</html>
