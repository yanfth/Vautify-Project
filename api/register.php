<?php
// api/register.php
header("Content-Type: application/json");
include_once '../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['username']) && !empty($data['email']) && !empty($data['password'])) {
    $username = mysqli_real_escape_string($conn, $data['username']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $password = password_hash($data['password'], PASSWORD_BCRYPT); // Enkripsi password

    // Cek apakah email sudah ada
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' OR username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(["success" => false, "message" => "Username atau Email sudah terdaftar!"]);
    } else {
        $query = "INSERT INTO users (username, email, password, created_at, updated_at) 
                  VALUES ('$username', '$email', '$password', NOW(), NOW())";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(["success" => true, "message" => "Registrasi Berhasil!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal menyimpan data."]);
        }
    }
}
?>