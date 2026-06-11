<?php
include 'koneksi.php';
$id = $_POST['id'];
$sql = "DELETE FROM masjid WHERE id='$id'";
echo mysqli_query($conn, $sql) ? "Sukses" : "Gagal: " . mysqli_error($conn);
?>