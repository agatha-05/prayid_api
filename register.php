<?php
header("Content-Type: application/json");
include "koneksi.php"; // Menggunakan koneksi.php agar seragam

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "message" => "Username dan password wajib diisi"
    ]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// PERBAIKAN: Menggunakan $koneksi bukan $conn
$check = $koneksi->prepare("SELECT id FROM users WHERE username=?");
$check->bind_param("s", $username);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Username sudah digunakan"
    ]);
    exit;
}

// PERBAIKAN: Menggunakan $koneksi bukan $conn
$stmt = $koneksi->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Registrasi berhasil"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Registrasi gagal"
    ]);
}
?>