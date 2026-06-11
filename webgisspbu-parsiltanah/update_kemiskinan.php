<?php
include 'koneksi.php';
$id = $_POST['id'];
$nama = $_POST['nama_kepala'];
$jumlah = $_POST['jumlah_kk'];
$alamat = $_POST['alamat'];
$sql = "UPDATE kemiskinan SET nama_kepala='$nama', jumlah_kk='$jumlah', alamat='$alamat' WHERE id='$id'";
echo mysqli_query($conn, $sql) ? "Sukses" : "Gagal: " . mysqli_error($conn);
?>