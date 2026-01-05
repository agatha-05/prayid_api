<?php
include 'koneksi.php';

$action    = $_POST['action'] ?? '';
$id        = $_POST['id'] ?? '';
$nama      = mysqli_real_escape_string($koneksi, $_POST['nama_kategori'] ?? '');
// Tambahkan variabel deskripsi untuk subjudul
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? ''); 
$image     = $_POST['image'] ?? '';

$nama_file = "";
if (!empty($image)) {
    $nama_file = "cat_" . time() . ".jpg";
    $path = "icons/" . $nama_file;
    file_put_contents($path, base64_decode($image));
}

if ($action == 'insert') {
    // Tambahkan kolom deskripsi ke dalam query INSERT
    $query = "INSERT INTO kategori (nama_kategori, deskripsi, icon) 
              VALUES ('$nama', '$deskripsi', '$nama_file')";
} elseif ($action == 'update') {
    $sql_image = !empty($nama_file) ? ", icon='$nama_file'" : "";
    // Tambahkan update kolom deskripsi di sini
    $query = "UPDATE kategori SET 
                nama_kategori='$nama', 
                deskripsi='$deskripsi' 
                $sql_image 
              WHERE id='$id'";
} elseif ($action == 'delete') {
    $query = "DELETE FROM kategori WHERE id='$id'";
}

if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error: " . mysqli_error($koneksi);
}
?>