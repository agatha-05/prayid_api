<?php
include 'koneksi.php';

$id_kategori = $_GET['id_kategori'] ?? '';

// Tambahkan kolom icon di dalam SELECT
$query = mysqli_query($koneksi, "SELECT id, nama_sub AS nama, icon FROM sub_kategori WHERE id_kategori = '$id_kategori'");
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode(["data" => $data]);
?>