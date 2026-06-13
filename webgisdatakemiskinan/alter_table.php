<?php
require_once 'koneksi.php';
$pdo->exec("ALTER TABLE donasi_digital MODIFY metode_pembayaran VARCHAR(50) NOT NULL");
echo 'Table altered successfully';
