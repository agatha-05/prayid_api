<?php
include 'koneksi.php';

$nama = $_POST['nama_kategori'];
$icon = $_POST['icon'];

$sql = "INSERT INTO kategori (nama_kategori, icon) VALUES ('$nama', '$icon')";
if(mysqli_query($koneksi, $sql)) {
    echo "success";
} else {
    echo "failed";
}
?>