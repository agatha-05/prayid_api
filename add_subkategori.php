<?php
include 'koneksi.php';

$id_kategori = $_POST['id_kategori'];
$nama = $_POST['nama'];

$query = mysqli_query($koneksi, "INSERT INTO sub_kategori (id_kategori, nama) VALUES ('$id_kategori', '$nama')");

if($query) {
    echo json_encode(["status" => "berhasil"]);
} else {
    echo json_encode(["status" => "gagal"]);
}
?>