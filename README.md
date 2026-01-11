# Katalog Fashion (PHP + MySQL)

Purwarupa **Aplikasi Katalog Fashion berbasis web** untuk proyek UAS Mata Kuliah **Pemrograman Web Dasar**. Aplikasi ini berfokus pada **CRUD data produk** (tanpa login dan tanpa transaksi/pembayaran).

## Fitur Utama

- **Halaman Home/Katalog (`index.php`)**
  - Hero section modern + animasi masuk.
  - Produk tampil dalam card/grid (gambar, nama, harga, kategori).
  - Lazy loading gambar.
  - Animasi hover dan animasi muncul saat scroll.
  - Tombol **Detail** membuka **modal** (popup) dan memuat data secara dinamis dari server.
- **Halaman Detail Produk (`detail.php`)**
  - Tampilan detail lengkap produk.
  - Mendukung mode JSON untuk modal: `detail.php?id=...&ajax=1`.
- **Admin CRUD**
  - Tambah produk: `admin.php`
  - Edit produk: `edit.php`
  - Hapus produk: `hapus.php`
- **Upload Gambar**
  - Validasi ekstensi: `jpg/jpeg/png`
  - Batas ukuran: maksimal 2MB
  - Nama file dibuat unik otomatis.
  - Jika gambar tidak ada/invalid, home & detail memakai placeholder otomatis.

## Teknologi

- **PHP procedural** (tanpa framework)
- **MySQL** + **MySQLi**
- **HTML5 + CSS3 + JavaScript murni**

## Struktur Folder & File

```
projek_UAS/
├─ index.php              # Home / katalog (hero + grid + modal)
├─ detail.php             # Detail produk + endpoint JSON untuk modal
├─ admin.php              # Tambah produk
├─ edit.php               # Edit produk
├─ hapus.php              # Hapus produk (juga hapus file gambar)
├─ koneksi.php            # Koneksi database (MySQLi)
├─ upload.php             # Fungsi upload gambar
├─ database.sql           # Script SQL pembuatan database + tabel
├─ assets/
│  ├─ css/style.css       # Styling modern + animasi + modal
│  └─ js/script.js        # Slider hero + reveal on scroll + modal fetch
└─ uploads/               # Penyimpanan gambar produk hasil upload
```

## Struktur Database

Nama database: `katalog_fashion`  
Nama tabel: `produk`

Kolom:

- `id` (INT, primary key, auto increment)
- `nama_produk` (VARCHAR)
- `deskripsi` (TEXT)
- `harga` (INT)
- `kategori` (VARCHAR)
- `gambar` (VARCHAR)
- `created_at` (DATETIME)

File SQL tersedia di: `database.sql`.

## Cara Menjalankan (XAMPP)

1. **Pastikan Apache dan MySQL ON** di XAMPP Control Panel.
2. **Letakkan proyek** di folder `htdocs`, contoh:
   - `C:\xampp\htdocs\katalog-fashion\` (atau sesuai struktur folder Anda)
3. **Buat database & tabel**
   - Buka `http://localhost/phpmyadmin`
   - Import file `database.sql` dari proyek ini, atau copy-paste isi `database.sql` ke tab SQL lalu jalankan.
4. **Cek konfigurasi koneksi**
   - File: `koneksi.php`
   - Default:
     - host: `localhost`
     - user: `root`
     - password: kosong (`""`)
     - database: `katalog_fashion`
5. **Akses aplikasi**
   - `http://localhost/katalog-fashion/index.php`

## Cara Menjalankan (PHP Built-in Server)

Jika PHP sudah ada di XAMPP, Anda bisa menjalankan tanpa Apache:

```bash
C:\xampp\php\php.exe -S localhost:8000 -t C:\PemrogramanWebDasar\projek_UAS
```

Lalu buka:

- `http://localhost:8000/index.php`

## Cara Pakai Aplikasi

1. **Tambah Produk**
   - Buka `admin.php`
   - Isi nama, harga, kategori, deskripsi, dan upload gambar (opsional)
   - Klik **Simpan Produk**
2. **Edit Produk**
   - Dari home, klik tombol **Edit**
   - Anda bisa mengganti data, termasuk gambar (upload ulang)
3. **Hapus Produk**
   - Dari home, klik **Hapus**
   - Akan muncul konfirmasi
   - Data dihapus dari database dan file gambar (jika bukan placeholder) dihapus dari folder `uploads/`
4. **Lihat Detail (Modal)**
   - Dari home, klik **Detail**
   - Modal akan terbuka dan memuat data dari server melalui:
     - `detail.php?id={ID}&ajax=1`

## Penjelasan Singkat Alur Interaksi Home (Modern UI)

- **Hero section** tampil di atas untuk memberi “kesan landing page”.
- **Grid produk** menggunakan CSS Grid agar responsif (desktop → mobile).
- **Animasi scroll** memakai `IntersectionObserver`:
  - elemen `.reveal` akan mendapat class `.is-visible` saat masuk viewport.
- **Modal detail**:
  - tombol `.js-detail` menangkap klik (JS)
  - JS melakukan `fetch()` ke endpoint JSON (`detail.php?...&ajax=1`)
  - Data JSON dipakai untuk mengisi konten modal (judul, harga, kategori, deskripsi, gambar).

## Troubleshooting

- **Error: Unknown database `katalog_fashion`**
  - Import ulang `database.sql` di phpMyAdmin, pastikan database terbentuk.
- **Gambar tidak tampil**
  - Pastikan file ada di folder `uploads/`
  - Periksa nilai kolom `gambar` di database
  - Jika file tidak ditemukan, aplikasi otomatis menampilkan placeholder.
- **Upload gagal**
  - Pastikan ekstensi `jpg/jpeg/png`
  - Pastikan ukuran < 2MB
  - Pastikan folder `uploads/` bisa ditulis (di Windows biasanya aman untuk XAMPP lokal).

## Catatan Keamanan (Level Dasar)

Proyek ini dibuat untuk kebutuhan pembelajaran. Untuk produksi, sebaiknya:

- Gunakan prepared statement untuk query SQL.
- Validasi dan sanitasi input lebih ketat.
- Batasi tipe file upload, dan pertimbangkan scanning/mime-check.

