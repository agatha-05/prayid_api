<?php
include "koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM kategori");
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        "id" => $row["id"],
        "nama" => $row["nama_kategori"],
        "icon" => $row["icon"]
    ];
}

echo json_encode([
    "status" => true,
    "data" => $data
]);
