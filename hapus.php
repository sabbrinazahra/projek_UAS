<?php
require 'koneksi.php';

$id = $_GET['id'];

// Ambil data gambar dulu untuk dihapus dari folder
$queryData = "SELECT gambar FROM produk WHERE id = $id";
$result = mysqli_query($koneksi, $queryData);
$row = mysqli_fetch_assoc($result);

if ($row) {
    // Hapus file gambar dari folder uploads
    if ($row['gambar'] != 'default.jpg') {
        unlink('uploads/' . $row['gambar']);
    }

    // Hapus data dari database
    $query = "DELETE FROM produk WHERE id = $id";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href = 'index.php';
          </script>";
}
?>
