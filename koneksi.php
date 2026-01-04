<?php
$conn = mysqli_connect("localhost","root","","prayid_db");

if (!$conn) {
    echo json_encode([
        "status" => false,
        "message" => "Koneksi database gagal"
    ]);
}
