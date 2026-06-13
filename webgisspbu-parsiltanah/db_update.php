<?php
include 'koneksi.php';
$sql = "ALTER TABLE spbu ADD COLUMN alamat_lengkap TEXT DEFAULT NULL;";
if ($conn->query($sql) === TRUE) {
    echo "Sukses_DB";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
