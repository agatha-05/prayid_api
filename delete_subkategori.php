<?php
include 'koneksi.php';
$id = $_POST['id'];
$sql = "DELETE FROM sub_kategori WHERE id = '$id'";
if(mysqli_query($koneksi, $sql)) { echo "success"; } else { echo "failed"; }
?>