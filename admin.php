<?php
require 'koneksi.php';
require 'upload.php';

if (isset($_POST['submit'])) {
    $nama = htmlspecialchars($_POST['nama_produk']);
    $harga = htmlspecialchars($_POST['harga']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $kategori = htmlspecialchars($_POST['kategori']);

    // Upload gambar
    $gambar = uploadImage($_FILES['gambar']);

    if (!$gambar) {
        // Jika gagal upload, stop proses
        echo "<script>alert('Gagal upload gambar!');</script>";
    } else {
        $query = "INSERT INTO produk (nama_produk, deskripsi, harga, kategori, gambar) 
                  VALUES ('$nama', '$deskripsi', '$harga', '$kategori', '$gambar')";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>
                    alert('Data berhasil ditambahkan!');
                    window.location.href = 'index.php';
                  </script>";
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n="admin_add_title">Tambah Produk - Admin</title>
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
                <a class="nav__link nav__link--active" href="admin.php" data-i18n="nav_add">Tambah Produk</a>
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

    <main class="container form-page">
        <div class="form-card">
        <h2 data-i18n="admin_add_heading">Tambah Produk Baru</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama_produk" data-i18n="form_name">Nama Produk</label>
                <input type="text" name="nama_produk" id="nama_produk" required>
            </div>
            
            <div class="form-group">
                <label for="harga" data-i18n="form_price">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" required>
            </div>

            <div class="form-group">
                <label for="kategori" data-i18n="form_category">Kategori</label>
                <select name="kategori" id="kategori">
                    <option value="Pria" data-i18n="category_men">Pria</option>
                    <option value="Wanita" data-i18n="category_women">Wanita</option>
                    <option value="Anak-anak" data-i18n="category_kids">Anak-anak</option>
                    <option value="Aksesoris" data-i18n="category_accessories">Aksesoris</option>
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi" data-i18n="form_description">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="5"></textarea>
            </div>

            <div class="form-group">
                <label for="gambar" data-i18n="form_image">Gambar Produk</label>
                <input type="file" name="gambar" id="gambar" onchange="previewImage(this)">
                <br>
                <img id="preview" src="#" alt="Preview Gambar" style="display: none; width: 200px; margin-top: 10px;">
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-success" data-i18n="btn_save_product">Simpan Produk</button>
                <a href="index.php" class="btn btn-danger" data-i18n="btn_cancel">Batal</a>
            </div>
        </form>
        </div>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>
