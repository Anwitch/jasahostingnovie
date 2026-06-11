<?php
// Sistem otomatis membaca ENV dari Coolify. Jika di laptop (localhost), akan kembali memakai setingan Laragon.
$host     = getenv('DB_HOST')     ?: 'localhost';
$dbname   = getenv('DB_NAME')     ?: 'webgis_baru'; 
$username = getenv('DB_USER')     ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$port     = '3306'; // Port internal standar MySQL

try {
    // Membuat koneksi standar PDO
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    
    // Mengatur mode error PDO agar mudah dilacak jika terjadi masalah
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Jika sebelumnya kodemu menggunakan variabel $conn untuk mysqli, 
    // kita alias-kan $conn menjadi $pdo agar kamu tidak perlu mengubah ratusan baris kode lama di file lain.
    $conn = $pdo; 
    
} catch (PDOException $e) {
    // Tangkap dan tampilkan error jika koneksi gagal
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>