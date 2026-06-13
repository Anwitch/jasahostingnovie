<?php
require_once 'koneksi.php';
$stmt = $pdo->query('DESCRIBE donasi_digital');
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
