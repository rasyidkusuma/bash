<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_pemesan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama === '' || $email === '' || $telepon === '' || $alamat === '') {
        $message = 'Semua field harus diisi.';
    } else {
        $orderId = saveOrder($nama, $email, $telepon, $alamat, $_SESSION['cart']);
        if ($orderId) {
            $_SESSION['cart'] = [];
            header('Location: invoice.php?order_id=' . urlencode($orderId));
            exit;
        } else {
            $message = 'Gagal membuat pesanan.';
        }
    }
}

// Hitung total harga
$total = 0.00;
$items = [];
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $in = implode(',', array_map('intval', $ids));
    $sql = "SELECT id_produk, nama_produk, harga FROM produk WHERE id_produk IN ($in)";
    $res = $koneksi->query($sql);
    while ($row = $res->fetch_assoc()) {
        $pid = $row['id_produk'];
        $qty = $_SESSION['cart'][$pid];
        $subtotal = $row['harga'] * $qty;
        $total += $subtotal;
        $items[] = [
            'id_produk' => $pid,
            'nama_produk' => $row['nama_produk'],
            'harga' => $row['harga'],
            'qty' => $qty,
            'subtotal' => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        .checkout-box { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-section { border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        .summary-section { border: 1px solid #ccc; padding: 20px; border-radius: 8px; background: #f9f9f9; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="tel"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        input[type="submit"] { margin-top: 16px; padding: 10px 18px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
        input[type="submit"]:hover { background: #218838; }
        .message { margin: 16px 0; padding: 12px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        .total { text-align: right; font-weight: bold; font-size: 18px; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Checkout</h1>
        <p><a href="cart.php">Kembali ke Keranjang</a></p>
        <?php if ($message !== ''): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <div class="checkout-box">
            <div class="form-section">
                <h2>Data Pemesan</h2>
                <form method="post" action="checkout.php">
                    <label for="nama_pemesan">Nama Lengkap</label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>

                    <label for="telepon">Nomor Telepon</label>
                    <input type="tel" id="telepon" name="telepon" required>

                    <label for="alamat">Alamat Pengiriman</label>
                    <textarea id="alamat" name="alamat" rows="6" required></textarea>

                    <input type="submit" value="Pesan Sekarang">
                </form>
            </div>
            <div class="summary-section">
                <h2>Ringkasan Pesanan</h2>
                <?php if (!empty($items)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <tr>
                                    <td><?= htmlspecialchars($it['nama_produk']) ?></td>
                                    <td>Rp <?= number_format($it['harga'], 0, ',', '.') ?></td>
                                    <td><?= $it['qty'] ?></td>
                                    <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="total">Total: Rp <?= number_format($total, 0, ',', '.') ?></div>
                <?php else: ?>
                    <p>Keranjang kosong.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
