<?php
require "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);
$email = trim($data["email"] ?? "");
$password = trim($data["password"] ?? "");

$stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "user" => [
            "email" => $row["email"],
            "password" => $row["password"]
        ]
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Email atau Password salah!"]);
}

$stmt->close();
$conn->close();