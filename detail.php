<?php
require 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produk = null;
$stmt = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        $produk = mysqli_fetch_assoc($result);
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function placeholderDataUri($label) {
    $label = trim((string)$label);
    if ($label === '') {
        $label = 'Fashion';
    }
    $label = function_exists('mb_substr') ? mb_substr($label, 0, 28) : substr($label, 0, 28);
    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">'
        . '<defs><linearGradient id="g" x1="0" x2="1" y1="0" y2="1">'
        . '<stop offset="0" stop-color="#ffe4e6"/><stop offset="1" stop-color="#dbeafe"/>'
        . '</linearGradient></defs>'
        . '<rect width="800" height="800" fill="url(#g)"/>'
        . '<circle cx="620" cy="200" r="140" fill="#fb718533"/>'
        . '<circle cx="220" cy="620" r="220" fill="#1e40af26"/>'
        . '<text x="50%" y="52%" fill="#111827cc" font-family="Segoe UI, Arial" font-size="44" font-weight="700" text-anchor="middle">'
        . $safeLabel
        . '</text>'
        . '<text x="50%" y="60%" fill="#11182799" font-family="Segoe UI, Arial" font-size="22" text-anchor="middle">'
        . 'No Image'
        . '</text>'
        . '</svg>';

    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function productImageSrc($filename, $label) {
    $filename = (string)$filename;
    $path = 'uploads/' . $filename;
    if ($filename !== '' && file_exists($path)) {
        return $path;
    }
    return placeholderDataUri($label);
}

$isAjax = isset($_GET['ajax']) && $_GET['ajax'] === '1';

if (!$produk) {
    if ($isAjax) {
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Produk tidak ditemukan'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    echo "Produk tidak ditemukan!";
    exit;
}

if ($isAjax) {
    header('Content-Type: application/json; charset=utf-8');
    $nama = $produk['nama_produk'] ?? '';
    echo json_encode([
        'id' => (int)($produk['id'] ?? 0),
        'nama_produk' => $nama,
        'deskripsi' => $produk['deskripsi'] ?? '',
        'harga' => (int)($produk['harga'] ?? 0),
        'kategori' => $produk['kategori'] ?? '',
        'gambar_src' => productImageSrc($produk['gambar'] ?? '', $nama),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - <?= e($produk['nama_produk'] ?? ''); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="brand" href="index.php" aria-label="Katalog Fashion">
                <span class="brand__mark">KF</span>
                <span class="brand__text">Katalog Fashion</span>
            </a>
            <nav class="nav">
                <a class="nav__link" href="index.php" data-i18n="nav_home">Home</a>
                <a class="nav__link" href="admin.php" data-i18n="nav_add">Tambah Produk</a>
            </nav>
            <div class="header-controls">
                <div class="segmented" role="group" aria-label="Theme">
                    <button class="segmented__btn" type="button" data-theme-value="light" data-i18n="theme_light">Light</button>
                    <button class="segmented__btn" type="button" data-theme-value="dark" data-i18n="theme_dark">Dark</button>
                </div>
                <select class="select" id="langSelect" aria-label="Language">
                    <option value="id">ID</option>
                    <option value="en">EN</option>
                </select>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="detail-container">
            <div class="detail-img">
                <img src="<?= e(productImageSrc($produk['gambar'] ?? '', $produk['nama_produk'] ?? '')); ?>" alt="<?= e($produk['nama_produk'] ?? ''); ?>" decoding="async">
            </div>
            <div class="detail-info">
                <h2><?= e($produk['nama_produk'] ?? ''); ?></h2>
                <p class="price">Rp <?= number_format((int)($produk['harga'] ?? 0), 0, ',', '.'); ?></p>
                <p><strong data-i18n="detail_category">Kategori:</strong> <span class="js-category-value" data-category="<?= e($produk['kategori'] ?? ''); ?>"><?= e($produk['kategori'] ?? ''); ?></span></p>
                <br>
                <p><strong data-i18n="detail_description">Deskripsi:</strong></p>
                <p><?= nl2br(e($produk['deskripsi'] ?? '')); ?></p>
                <br>
                <a href="index.php" class="btn btn-primary" data-i18n="detail_back">Kembali ke Katalog</a>
            </div>
        </div>
    </div>

    <footer>
        <p data-i18n="footer_simple">&copy; 2024 Katalog Fashion</p>
    </footer>
    <script src="assets/js/script.js"></script>
</body>
</html>
