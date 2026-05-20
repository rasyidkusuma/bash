<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-commerce</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; }
        h1 { color: #333; text-align: center; }
        .cards { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card h2 { margin-top: 0; color: #333; }
        .card a { display: block; margin: 10px 0; color: #0066cc; text-decoration: none; padding: 8px; border-left: 3px solid #0066cc; padding-left: 12px; }
        .card a:hover { background: #f0f0f0; }
        .admin-card { grid-column: 1 / -1; background: #fff3cd; border-color: #ffc107; }
        .admin-card h2 { color: #856404; }
        .admin-card a { color: #856404; border-color: #856404; }
        .admin-link { background: #ffc107; color: #333; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold; }
        .admin-link:hover { background: #ffb700; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dashboard E-commerce</h1>
        
        <div class="cards">
            <div class="card">
                <h2>Pelanggan</h2>
                <a href="produk.php">Daftar Produk</a>
                <a href="baru.php">Produk Terbaru</a>
                <a href="cart.php">Keranjang Belanja</a>
            </div>

            <div class="card">
                <h2>Manajemen Produk</h2>
                <a href="tambah.php">Tambah Produk</a>
                <a href="produk.php">Edit/Hapus Produk</a>
            </div>

            <div class="card admin-card">
                <h2>Admin Panel</h2>
                <p>Kelola pesanan, lihat status, dan update data pesanan pelanggan.</p>
                <a href="admin_login.php" class="admin-link">Masuk ke Admin</a>
            </div>
        </div>
    </div>
</body>
</html>
