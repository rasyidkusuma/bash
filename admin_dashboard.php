<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

$status_filter = $_GET['status'] ?? '';

$sql = "SELECT * FROM orders";
if ($status_filter !== '' && $status_filter !== 'all') {
    $sql .= " WHERE status_order = '" . $koneksi->real_escape_string($status_filter) . "'";
}
$sql .= " ORDER BY tanggal_order DESC";

$result = $koneksi->query($sql);
$orders = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        .filter-section {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .filter-section a {
            padding: 8px 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
        }
        .filter-section a.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
        .filter-section a:hover {
            background: #e9ecef;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #f4f4f4;
            font-weight: bold;
        }
        tr:hover {
            background: #f9f9f9;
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
        .action-link {
            color: #007bff;
            text-decoration: none;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard Admin - Pesanan</h1>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="filter-section">
            <a href="admin_dashboard.php" <?= $status_filter === '' ? 'class="active"' : '' ?>>Semua</a>
            <a href="admin_dashboard.php?status=pending" <?= $status_filter === 'pending' ? 'class="active"' : '' ?>>Pending</a>
            <a href="admin_dashboard.php?status=proses" <?= $status_filter === 'proses' ? 'class="active"' : '' ?>>Proses</a>
            <a href="admin_dashboard.php?status=selesai" <?= $status_filter === 'selesai' ? 'class="active"' : '' ?>>Selesai</a>
            <a href="admin_dashboard.php?status=batal" <?= $status_filter === 'batal' ? 'class="active"' : '' ?>>Batal</a>
        </div>

        <?php if (!empty($orders)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pemesan</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['id_order']) ?></td>
                            <td><?= htmlspecialchars($order['nama_pemesan']) ?></td>
                            <td><?= htmlspecialchars($order['email']) ?></td>
                            <td><?= htmlspecialchars($order['telepon']) ?></td>
                            <td>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="status-badge status-<?= htmlspecialchars($order['status_order']) ?>">
                                    <?= ucfirst(htmlspecialchars($order['status_order'])) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($order['tanggal_order']) ?></td>
                            <td>
                                <a href="admin_order_detail.php?id=<?= urlencode($order['id_order']) ?>" class="action-link">Lihat Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-message">
                <p>Tidak ada pesanan.</p>
            </div>
        <?php endif; ?>

        <p><a href="index.php">Kembali ke Halaman Utama</a></p>
    </div>
</body>
</html>
