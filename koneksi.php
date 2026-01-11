<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "katalog_fashion";
$port = 3306;

mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    http_response_code(500);
    $err = htmlspecialchars((string)mysqli_connect_error(), ENT_QUOTES, 'UTF-8');
    echo "<h2>Koneksi database gagal</h2>";
    echo "<p>Pastikan MySQL di XAMPP sudah ON (port 3306) dan database <code>katalog_fashion</code> sudah di-import dari <code>database.sql</code>.</p>";
    echo "<p><small>Detail: {$err}</small></p>";
    exit;
}
?>
