<?php
// Baca environment variable dari Coolify, fallback ke localhost untuk development
$host = getenv('DB_HOST')     ?: 'localhost';
$user = getenv('DB_USER')     ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
$db   = getenv('DB_NAME')     ?: 'peta_spbu';
$port = getenv('DB_PORT')     ?: 3306;

try {
    // Gunakan PDO untuk konsistensi dengan modul lainnya
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}
?>