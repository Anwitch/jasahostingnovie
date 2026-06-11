<?php
include 'koneksi.php';
$sql = "SELECT * FROM parsil_tanah";
$result = $conn->query($sql);
$data = array();
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}
header('Content-Type: application/json');
echo json_encode($data);
$conn->close();
?>