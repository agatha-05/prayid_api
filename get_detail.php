<?php
include 'koneksi.php';

// Cek apakah parameter ID ada
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Mengambil semua kolom termasuk id, nama_sub, bacaan_arab, latin, terjemahan, dan icon
    $query = mysqli_query($koneksi, "SELECT * FROM sub_kategori WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
    } else {
        echo json_encode(["error" => "Data tidak ditemukan"]);
    }
} else {
    echo json_encode(["error" => "ID tidak disertakan"]);
}
?>