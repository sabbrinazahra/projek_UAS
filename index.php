<?php
require 'koneksi.php';

$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$kategoriFilter = isset($_GET['kategori']) ? trim((string)$_GET['kategori']) : '';
$sort = isset($_GET['sort']) ? (string)$_GET['sort'] : 'newest';

$kategoriList = [];
$catRes = mysqli_query($koneksi, "SELECT DISTINCT kategori FROM produk WHERE TRIM(COALESCE(kategori,'')) <> '' ORDER BY kategori ASC");
if ($catRes) {
    while ($row = mysqli_fetch_assoc($catRes)) {
        $val = trim((string)($row['kategori'] ?? ''));
        if ($val !== '') $kategoriList[] = $val;
    }
}

$sortSql = 'created_at DESC';
if ($sort === 'price_asc') $sortSql = 'harga ASC, created_at DESC';
if ($sort === 'price_desc') $sortSql = 'harga DESC, created_at DESC';
if ($sort === 'name_asc') $sortSql = 'nama_produk ASC, created_at DESC';

$sql = "SELECT * FROM produk";
$where = [];
$params = [];
$types = '';
if ($q !== '') {
    $where[] = "nama_produk LIKE ?";
    $params[] = '%' . $q . '%';
    $types .= 's';
}
if ($kategoriFilter !== '') {
    $where[] = "kategori = ?";
    $params[] = $kategoriFilter;
    $types .= 's';
}
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY " . $sortSql;

$stmt = mysqli_prepare($koneksi, $sql);
$result = false;
if ($stmt) {
    if (count($params) > 0) {
        $bindArgs = [$stmt, $types];
        foreach ($params as $i => $v) {
            $bindArgs[] = &$params[$i];
        }
        mysqli_stmt_bind_param(...$bindArgs);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

$produkList = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $produkList[] = $row;
    }
}

$isFiltered = ($q !== '' || $kategoriFilter !== '' || $sort !== 'newest');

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n="page_home_title">Katalog Fashion</title>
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
                <a class="nav__link nav__link--active" href="index.php" data-i18n="nav_home">Home</a>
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

    <section class="hero hero--slide-1" id="hero">
        <div class="container hero__inner">
            <div class="hero__content">
                <p class="hero__eyebrow" data-i18n="hero_eyebrow">Koleksi pilihan untuk gaya harianmu</p>
                <h1 class="hero__title" data-i18n="hero_title">Katalog Fashion Terbaru</h1>
                <p class="hero__desc" data-i18n="hero_desc">Jelajahi item terbaru, cek kategori dan harga, lalu lihat detail dalam satu klik.</p>
                <div class="hero__actions">
                    <a href="#katalog" class="btn btn-primary" data-i18n="hero_cta_catalog">Jelajahi Koleksi</a>
                    <a href="admin.php" class="btn btn-ghost" data-i18n="hero_cta_add">Kelola Produk</a>
                </div>
                <div class="hero__meta">
                    <div class="meta-pill">
                        <span class="meta-pill__label" data-i18n="meta_products">Produk</span>
                        <span class="meta-pill__value"><?= count($produkList); ?></span>
                    </div>
                    <div class="meta-pill">
                        <span class="meta-pill__label" data-i18n="meta_mode">Koleksi</span>
                        <span class="meta-pill__value" data-i18n="meta_mode_value">Musim Ini</span>
                    </div>
                </div>
            </div>
            <div class="hero__visual" aria-hidden="true">
                <div class="hero-card hero-card--a"></div>
                <div class="hero-card hero-card--b"></div>
                <div class="hero-card hero-card--c"></div>
            </div>
        </div>
    </section>

    <main class="container" id="katalog">
        <div class="section-head">
            <div>
                <h2 class="section-title" data-i18n="section_title">Koleksi Terbaru</h2>
                <p class="section-subtitle" data-i18n="section_subtitle">Klik “Detail” untuk melihat kategori, harga, dan deskripsi tanpa pindah halaman.</p>
            </div>
            <div class="section-actions">
                <a href="admin.php" class="btn btn-success" data-i18n="btn_add">Tambah Produk</a>
            </div>
        </div>

        <form class="catalog-controls" method="get" action="#katalog">
            <input
                class="input"
                type="search"
                name="q"
                value="<?= e($q); ?>"
                placeholder="Cari produk..."
                data-i18n-placeholder="filter_search_placeholder"
                aria-label="Cari produk"
                data-i18n-aria="filter_search_aria"
            >
            <select class="select" name="kategori" aria-label="Category">
                <option value="" data-i18n="filter_category_all">Semua Kategori</option>
                <?php foreach ($kategoriList as $kat) : ?>
                    <option value="<?= e($kat); ?>" <?= ($kategoriFilter === $kat) ? 'selected' : ''; ?>><?= e($kat); ?></option>
                <?php endforeach; ?>
            </select>
            <select class="select" name="sort" aria-label="Sort">
                <option value="newest" <?= ($sort === 'newest') ? 'selected' : ''; ?> data-i18n="sort_newest">Terbaru</option>
                <option value="price_asc" <?= ($sort === 'price_asc') ? 'selected' : ''; ?> data-i18n="sort_price_asc">Harga Termurah</option>
                <option value="price_desc" <?= ($sort === 'price_desc') ? 'selected' : ''; ?> data-i18n="sort_price_desc">Harga Termahal</option>
                <option value="name_asc" <?= ($sort === 'name_asc') ? 'selected' : ''; ?> data-i18n="sort_name_asc">Nama A–Z</option>
            </select>
            <button class="btn btn-ghost" type="submit" data-i18n="btn_apply_filters">Terapkan</button>
            <?php if ($isFiltered) : ?>
                <a class="btn btn-ghost" href="index.php#katalog" data-i18n="btn_reset_filters">Reset</a>
            <?php endif; ?>
            <div class="results-pill" aria-live="polite">
                <span data-i18n="results_prefix">Menampilkan</span>
                <span class="results-pill__value"><?= count($produkList); ?></span>
                <span data-i18n="results_suffix">produk</span>
            </div>
        </form>

        <div class="catalog">
            <?php if (count($produkList) === 0) : ?>
                <div class="empty-state reveal is-visible">
                    <?php if ($isFiltered) : ?>
                        <h3 class="empty-state__title" data-i18n="no_results_title">Tidak ada hasil</h3>
                        <p class="empty-state__text" data-i18n="no_results_text">Coba ubah kata kunci atau pilih kategori lain.</p>
                        <a href="index.php#katalog" class="btn btn-ghost" data-i18n="btn_reset_filters">Reset</a>
                    <?php else : ?>
                        <h3 class="empty-state__title" data-i18n="empty_title">Belum ada produk</h3>
                        <p class="empty-state__text" data-i18n="empty_text">Tambahkan produk pertama Anda agar katalog tampil di halaman ini.</p>
                        <a href="admin.php" class="btn btn-success" data-i18n="btn_add">Tambah Produk</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php
            foreach ($produkList as $row) :
                $id = (int)$row['id'];
                $nama = $row['nama_produk'] ?? '';
                $kategori = $row['kategori'] ?? '';
                $harga = (int)($row['harga'] ?? 0);
                $imgSrc = productImageSrc($row['gambar'] ?? '', $nama);
            ?>
                <article class="product-card reveal" data-product-id="<?= $id; ?>">
                    <div class="product-card__media">
                        <img
                            src="<?= e($imgSrc); ?>"
                            alt="<?= e($nama); ?>"
                            loading="lazy"
                            decoding="async"
                        >
                        <?php if (trim((string)$kategori) !== '') : ?>
                            <span class="badge"><?= e($kategori); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="product-card__body">
                        <h3 class="product-card__title"><?= e($nama); ?></h3>
                        <div class="product-card__meta">
                            <span class="product-card__price">Rp <?= number_format($harga, 0, ',', '.'); ?></span>
                        </div>
                        <div class="product-card__actions">
                            <a href="detail.php?id=<?= $id; ?>" class="btn btn-primary js-detail" data-product-id="<?= $id; ?>" data-i18n="btn_detail">Detail</a>
                            <a href="edit.php?id=<?= $id; ?>" class="btn btn-warning" data-i18n="btn_edit">Edit</a>
                            <button type="button" class="btn btn-danger" onclick="confirmDelete(<?= $id; ?>)" data-i18n="btn_delete">Hapus</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>

    <div class="modal" id="productModal" aria-hidden="true">
        <div class="modal__backdrop" data-close-modal></div>
        <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <button class="modal__close" type="button" aria-label="Tutup" data-i18n-aria="modal_close" data-close-modal>&times;</button>
            <div class="modal__content">
                <div class="modal__media">
                    <img id="modalImage" src="" alt="" decoding="async">
                </div>
                <div class="modal__body">
                    <div class="modal__top">
                        <h3 class="modal__title" id="modalTitle"></h3>
                        <div class="modal__chips">
                            <span class="chip" id="modalCategory" style="display:none"></span>
                        </div>
                    </div>
                    <p class="modal__price" id="modalPrice"></p>
                    <div class="modal__desc" id="modalDesc"></div>
                    <div class="modal__actions">
                        <a class="btn btn-ghost" id="modalOpenPage" href="#" data-i18n="modal_open_page">Buka Halaman Detail</a>
                        <button class="btn btn-primary" type="button" data-close-modal data-i18n="modal_close">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p data-i18n="footer_text">&copy; 2024 Katalog Fashion</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
