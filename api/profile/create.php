<?php
header('Content-Type: application/json');
include '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['username'], $data['email'], $data['password'])) {
    $username = $data['username'];
    $email = $data['email'];
    $password = password_hash($data['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true, "message" => "User berhasil dibuat"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal membuat user"]);
    }
}
?>