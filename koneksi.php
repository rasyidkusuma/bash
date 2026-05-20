<?php
// koneksi.php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ecommerce';

$koneksi = new mysqli($host, $user, $password);
if ($koneksi->connect_errno) {
    die('Koneksi gagal: ' . $koneksi->connect_error);
}
$koneksi->set_charset('utf8mb4');

if (!$koneksi->query("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die('Gagal membuat database: ' . $koneksi->error);
}

if (!$koneksi->select_db($database)) {
    die('Gagal memilih database: ' . $koneksi->error);
}

$sqlProduk = "CREATE TABLE IF NOT EXISTS produk (
    id_produk INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(255) NOT NULL,
    deskripsi TEXT DEFAULT NULL,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    stok INT NOT NULL DEFAULT 0,
    tanggal_ditambahkan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    gambar VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$koneksi->query($sqlProduk)) {
    die('Gagal membuat tabel produk: ' . $koneksi->error);
}

$sqlBaru = "CREATE TABLE IF NOT EXISTS baru (
    id_baru INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    produk_id INT UNSIGNED NOT NULL,
    status_baru TINYINT(1) NOT NULL DEFAULT 1,
    tanggal_baru DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id_produk) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$koneksi->query($sqlBaru)) {
    die('Gagal membuat tabel baru: ' . $koneksi->error);
}

$sqlOrders = "CREATE TABLE IF NOT EXISTS orders (
    id_order INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    status_order ENUM('pending','proses','selesai','batal') DEFAULT 'pending',
    tanggal_order DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$koneksi->query($sqlOrders)) {
    die('Gagal membuat tabel orders: ' . $koneksi->error);
}

$sqlOrderItems = "CREATE TABLE IF NOT EXISTS order_items (
    id_item INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    produk_id INT UNSIGNED NOT NULL,
    nama_produk VARCHAR(255) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    jumlah INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id_order) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id_produk) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$koneksi->query($sqlOrderItems)) {
    die('Gagal membuat tabel order_items: ' . $koneksi->error);
}

$uploadDir = __DIR__ . '/upload';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

function uploadImageFile(array $file): ?string
{
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
    $fileInfo = getimagesize($file['tmp_name']);
    if ($fileInfo === false || !isset($allowedTypes[$fileInfo['mime']])) {
        return null;
    }

    $extension = $allowedTypes[$fileInfo['mime']];
    $filename = uniqid('img_', true) . '.' . $extension;
    $target = __DIR__ . '/upload/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }

    return 'upload/' . $filename;
}

function saveProduk(string $nama, ?string $deskripsi, float $harga, int $stok, ?string $gambar, bool $tandaiBaru = false): int
{
    global $koneksi;

    $stmt = $koneksi->prepare("INSERT INTO produk (nama_produk, deskripsi, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        die('Gagal menyiapkan insert produk: ' . $koneksi->error);
    }

    $stmt->bind_param('ssdis', $nama, $deskripsi, $harga, $stok, $gambar);
    if (!$stmt->execute()) {
        die('Gagal menyimpan produk: ' . $stmt->error);
    }

    $produkId = $stmt->insert_id;
    $stmt->close();

    if ($tandaiBaru) {
        markProdukBaru($produkId);
    }

    return $produkId;
}

function markProdukBaru(int $produkId): void
{
    global $koneksi;

    $stmt = $koneksi->prepare("INSERT INTO baru (produk_id, status_baru) VALUES (?, 1)");
    if (!$stmt) {
        die('Gagal menyiapkan insert baru: ' . $koneksi->error);
    }

    $stmt->bind_param('i', $produkId);
    if (!$stmt->execute()) {
        die('Gagal menandai produk terbaru: ' . $stmt->error);
    }

    $stmt->close();
}

function removeProdukBaru(int $produkId): void
{
    global $koneksi;

    $stmt = $koneksi->prepare("DELETE FROM baru WHERE produk_id = ?");
    if (!$stmt) {
        die('Gagal menyiapkan hapus baru: ' . $koneksi->error);
    }

    $stmt->bind_param('i', $produkId);
    $stmt->execute();
    $stmt->close();
}

function saveOrder(string $nama, string $email, string $telepon, string $alamat, array $cart): ?int
{
    global $koneksi;

    $totalHarga = 0.00;
    foreach ($cart as $produkId => $qty) {
        $stmt = $koneksi->prepare("SELECT harga FROM produk WHERE id_produk = ?");
        $stmt->bind_param('i', $produkId);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($res) {
            $totalHarga += $res['harga'] * $qty;
        }
    }

    $stmt = $koneksi->prepare("INSERT INTO orders (nama_pemesan, email, telepon, alamat, total_harga, status_order) VALUES (?, ?, ?, ?, ?, 'pending')");
    if (!$stmt) {
        die('Gagal menyiapkan insert order: ' . $koneksi->error);
    }

    $stmt->bind_param('ssssd', $nama, $email, $telepon, $alamat, $totalHarga);
    if (!$stmt->execute()) {
        die('Gagal menyimpan order: ' . $stmt->error);
    }

    $orderId = $stmt->insert_id;
    $stmt->close();

    foreach ($cart as $produkId => $qty) {
        $stmtProd = $koneksi->prepare("SELECT nama_produk, harga FROM produk WHERE id_produk = ?");
        $stmtProd->bind_param('i', $produkId);
        $stmtProd->execute();
        $resProd = $stmtProd->get_result()->fetch_assoc();
        $stmtProd->close();

        if ($resProd) {
            $namaProduk = $resProd['nama_produk'];
            $harga = $resProd['harga'];
            $subtotal = $harga * $qty;

            $stmtItem = $koneksi->prepare("INSERT INTO order_items (order_id, produk_id, nama_produk, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtItem->bind_param('iisidi', $orderId, $produkId, $namaProduk, $harga, $qty, $subtotal);
            if (!$stmtItem->execute()) {
                die('Gagal menyimpan item order: ' . $stmtItem->error);
            }
            $stmtItem->close();
        }
    }

    return $orderId;
}
?> 
