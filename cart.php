<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah produk ke cart via query ?add=ID&qty=n
if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    $qty = max(1, intval($_GET['qty'] ?? 1));

    $stmt = $koneksi->prepare("SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $qty;
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    $stmt->close();
    header('Location: cart.php');
    exit;
}

// Hapus item dari cart via ?remove=ID
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

// Update kuantitas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $q) {
        $id = intval($id);
        $q = max(0, intval($q));
        if ($q <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $q;
        }
    }
    header('Location: cart.php');
    exit;
}

// Tampilkan cart
$items = [];
$total = 0.00;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $in = implode(',', array_map('intval', $ids));
    $sql = "SELECT id_produk, nama_produk, harga FROM produk WHERE id_produk IN ($in)";
    $res = $koneksi->query($sql);
    while ($row = $res->fetch_assoc()) {
        $pid = $row['id_produk'];
        $qty = $_SESSION['cart'][$pid];
        $row['qty'] = $qty;
        $row['subtotal'] = $row['harga'] * $qty;
        $total += $row['subtotal'];
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: left; }
        th { background: #f4f4f4; font-weight: bold; }
        input[type="number"] { width: 60px; padding: 4px; }
        .action-buttons { margin-top: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-update { background: #007bff; color: white; }
        .btn-update:hover { background: #0056b3; }
        .btn-checkout { background: #28a745; color: white; }
        .btn-checkout:hover { background: #218838; }
        .btn-continue { background: #6c757d; color: white; }
        .btn-continue:hover { background: #5a6268; }
        .total-section { text-align: right; padding: 20px 0; }
        .total-amount { font-size: 24px; font-weight: bold; color: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Keranjang Belanja</h1>
        <p><a href="produk.php">Lanjut Belanja</a></p>

        <?php if (empty($items)): ?>
            <p>Keranjang kosong.</p>
        <?php else: ?>
            <form method="post" action="cart.php">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= htmlspecialchars($it['nama_produk']) ?></td>
                                <td>Rp <?= number_format($it['harga'], 0, ',', '.') ?></td>
                                <td><input type="number" name="qty[<?= $it['id_produk'] ?>]" value="<?= $it['qty'] ?>" min="0"></td>
                                <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                                <td><a href="cart.php?remove=<?= $it['id_produk'] ?>">Hapus</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="total-section">
                    <strong>Total:</strong> <span class="total-amount">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>

                <div class="action-buttons">
                    <button type="submit" name="update" class="btn btn-update">Perbarui Keranjang</button>
                    <a href="checkout.php" class="btn btn-checkout">Lanjut ke Checkout</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
