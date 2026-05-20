<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$orderId = intval($_GET['id']);

$stmt = $koneksi->prepare("SELECT * FROM orders WHERE id_order = ?");
$stmt->bind_param('i', $orderId);
$stmt->execute();
$resultOrder = $stmt->get_result();
if ($resultOrder->num_rows === 0) {
    die('Pesanan tidak ditemukan.');
}
$order = $resultOrder->fetch_assoc();
$stmt->close();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['status_order'] ?? $order['status_order'];
    $stmt = $koneksi->prepare("UPDATE orders SET status_order = ? WHERE id_order = ?");
    $stmt->bind_param('si', $newStatus, $orderId);
    if ($stmt->execute()) {
        $message = 'Status pesanan berhasil diperbarui.';
        $order['status_order'] = $newStatus;
    } else {
        $message = 'Gagal memperbarui status pesanan.';
    }
    $stmt->close();
}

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
    <title>Detail Pesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            margin-top: 0;
        }
        .back-link {
            color: #007bff;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .section {
            margin-bottom: 24px;
        }
        .section h2 {
            background: #f4f4f4;
            padding: 12px;
            border-radius: 4px;
            color: #333;
        }
        .info-box {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 12px;
        }
        .info-box p {
            margin: 6px 0;
            color: #333;
        }
        .info-box strong {
            color: #000;
        }
        .status-form {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 4px;
        }
        select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }
        button {
            padding: 8px 16px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #f4f4f4;
            font-weight: bold;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending {
            background: #ffc107;
            color: black;
        }
        .status-proses {
            background: #17a2b8;
            color: white;
        }
        .status-selesai {
            background: #28a745;
            color: white;
        }
        .status-batal {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="admin_dashboard.php" class="back-link">← Kembali ke Dashboard</a>
        <h1>Detail Pesanan #<?= htmlspecialchars($order['id_order']) ?></h1>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="section">
            <h2>Data Pemesan</h2>
            <div class="info-box">
                <p><strong>Nama:</strong> <?= htmlspecialchars($order['nama_pemesan']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                <p><strong>Telepon:</strong> <?= htmlspecialchars($order['telepon']) ?></p>
                <p><strong>Alamat:</strong><br><?= nl2br(htmlspecialchars($order['alamat'])) ?></p>
                <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars($order['tanggal_order']) ?></p>
            </div>
        </div>

        <div class="section">
            <h2>Status Pesanan</h2>
            <div class="status-form">
                <form method="post" action="admin_order_detail.php?id=<?= urlencode($orderId) ?>">
                    <select name="status_order">
                        <option value="pending" <?= $order['status_order'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="proses" <?= $order['status_order'] === 'proses' ? 'selected' : '' ?>>Proses</option>
                        <option value="selesai" <?= $order['status_order'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="batal" <?= $order['status_order'] === 'batal' ? 'selected' : '' ?>>Batal</option>
                    </select>
                    <button type="submit">Update Status</button>
                </form>
                <p style="margin-top: 12px;">
                    <strong>Status Saat Ini:</strong>
                    <span class="status-badge status-<?= htmlspecialchars($order['status_order']) ?>">
                        <?= ucfirst(htmlspecialchars($order['status_order'])) ?>
                    </span>
                </p>
            </div>
        </div>

        <div class="section">
            <h2>Detail Item Pesanan</h2>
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
                        <tr style="font-weight: bold;">
                            <td colspan="3">TOTAL</td>
                            <td>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
