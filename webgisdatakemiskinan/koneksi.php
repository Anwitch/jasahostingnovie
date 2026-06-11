<?php
$conn = new mysqli("localhost", "root", "", "webgis_baru");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>