<?php
include 'koneksi.php';

// PERBAIKAN: Tambahkan kolom 'deskripsi' ke dalam query SELECT
$query = mysqli_query($koneksi, "SELECT id, nama_kategori AS nama, icon, deskripsi FROM kategori");

$data = [];
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
}

header('Content-Type: application/json');
// Sekarang output JSON akan berisi: id, nama, icon, dan deskripsi
echo json_encode(["data" => $data]);
?>