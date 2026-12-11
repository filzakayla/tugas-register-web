<?php
require "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);
$email = trim($data["email"] ?? "");
$password = trim($data["password"] ?? "");

if ($email === "" || $password === "") {
    echo json_encode(["status" => "error", "message" => "Email dan Password wajib diisi!"]);
    exit;
}

$cek = $conn->prepare("SELECT id FROM users WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email/Username sudah terdaftar!"]);
    exit;
}
$cek->close();

$stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $password);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registrasi berhasil! Silakan login."]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan data!"]);
}

$stmt->close();
$conn->close();