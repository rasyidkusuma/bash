<?php
require_once 'koneksi.php';

if (!isset($_GET['order_id'])) {
    header('Location: produk.php');
    exit;
}

$orderId = intval($_GET['order_id']);

$stmt = $koneksi->prepare("SELECT * FROM orders WHERE id_order = ?");
$stmt->bind_param('i', $orderId);
$stmt->execute();
$resultOrder = $stmt->get_result();
if ($resultOrder->num_rows === 0) {
    die('Pesanan tidak ditemukan.');
}
$order = $resultOrder->fetch_assoc();
$stmt->close();

$stmtItems = $koneksi->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmtItems->bind_param('i', $orderId);
$stmtItems->execute();
$resultItems = $stmtItems->get_result();
$items = [];
while ($row = $resultItems->fetch_assoc()) {
    $items[] = $row;
}
$stmtItems->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .invoice { max-width: 800px; margin: 0 auto; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 0; }
        .header p { margin: 5px 0; color: #666; }
        .section { margin-bottom: 20px; }
        .section h3 { background: #f4f4f4; padding: 10px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        .total-row { font-weight: bold; }
        .info-box { background: #f9f9f9; padding: 12px; border-radius: 4px; margin-bottom: 12px; }
        .info-box p { margin: 5px 0; }
        .action { text-align: center; margin-top: 30px; }
        .action a { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .action a:hover { background: #0056b3; }
        .status { padding: 8px 12px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="header">
            <h1>INVOICE</h1>
            <p>ID Pesanan: #<?= htmlspecialchars($order['id_order']) ?></p>
            <p>Tanggal: <?= htmlspecialchars($order['tanggal_order']) ?></p>
        </div>

        <div class="section">
            <h3>Status Pesanan</h3>
            <p><span class="status"><?= ucfirst(htmlspecialchars($order['status_order'])) ?></span></p>
        </div>

        <div class="section">
            <h3>Data Pemesan</h3>
            <div class="info-box">
                <p><strong>Nama:</strong> <?= htmlspecialchars($order['nama_pemesan']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                <p><strong>Telepon:</strong> <?= htmlspecialchars($order['telepon']) ?></p>
                <p><strong>Alamat:</strong><br><?= nl2br(htmlspecialchars($order['alamat'])) ?></p>
            </div>
        </div>

        <div class="section">
            <h3>Detail Pesanan</h3>
            <?php if (!empty($items)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= htmlspecialchars($it['nama_produk']) ?></td>
                                <td>Rp <?= number_format($it['harga'], 0, ',', '.') ?></td>
                                <td><?= $it['jumlah'] ?></td>
                                <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="3">TOTAL</td>
                            <td>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="action">
            <p>Terima kasih telah berbelanja bersama kami!</p>
            <a href="produk.php">Lanjut Belanja</a>
        </div>
    </div>
</body>
</html>
