<?php
include 'koneksi.php';

// Menghindari error "Undefined index"
$action = $_POST['action'] ?? '';
$id_kat = $_POST['id_kategori'] ?? '';
$id_sub = $_POST['id'] ?? '';
$nama   = mysqli_real_escape_string($koneksi, $_POST['nama_sub'] ?? '');
$arab   = mysqli_real_escape_string($koneksi, $_POST['arab'] ?? '');
$latin  = mysqli_real_escape_string($koneksi, $_POST['latin'] ?? '');
$desc   = mysqli_real_escape_string($koneksi, $_POST['terjemahan'] ?? '');
$image  = $_POST['image'] ?? '';

$nama_file = "";
// Logika upload foto
if (!empty($image)) {
    $nama_file = "img_" . time() . ".jpg";
    $path = "icons/" . $nama_file;
    // Pastikan folder 'icons' sudah ada di folder prayid_api
    file_put_contents($path, base64_decode($image));
}

if ($action == 'insert') {
    // Query Tambah Data
    $query = "INSERT INTO sub_kategori (id_kategori, nama_sub, bacaan_arab, latin, terjemahan, icon) 
              VALUES ('$id_kat', '$nama', '$arab', '$latin', '$desc', '$nama_file')";
} elseif ($action == 'update') {
    // Query Edit Data
    $sql_image = !empty($nama_file) ? ", icon='$nama_file'" : "";
    $query = "UPDATE sub_kategori SET 
              nama_sub='$nama', 
              bacaan_arab='$arab', 
              latin='$latin', 
              terjemahan='$desc' 
              $sql_image 
              WHERE id='$id_sub'";
}

if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>