<?php
// database.php - helper untuk mengecek koneksi
require_once 'koneksi.php';

echo "Terhubung ke database: ";
echo htmlspecialchars($koneksi->host_info);
