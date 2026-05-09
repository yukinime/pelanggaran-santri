<?php
// Konfigurasi database untuk InfinityFree
$dbhost = '127.0.0.1'; // Ganti dengan host dari vPanel kamu
$dbuser = 'root';           // Ganti dengan username dari vPanel
$dbpass = '';           // Ganti dengan password database kamu
$dbname = 'pelanggaran'; // Ganti dengan nama database dari vPanel
$charset = 'utf8mb4';

// Koneksi PDO
$db_dsn = "mysql:host=$dbhost;dbname=$dbname;charset=$charset";
try {
    $db = new PDO($db_dsn, $dbuser, $dbpass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Koneksi database (PDO) gagal: ' . $e->getMessage());
}

// Koneksi MySQLi (jika dibutuhkan oleh bagian lain dari kode)
$con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$con) {
    die('Koneksi database (MySQLi) gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($con, $charset);

// Base URL hosting
$base   = 'http://localhost/pelanggaran_skripsi/';
$basead = $base . 'admin/';
$basegu = $base . 'guru/';
$basewa = $base . 'walimurid/';
?>
