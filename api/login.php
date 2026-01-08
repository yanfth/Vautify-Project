<?php
header("Content-Type: application/json");
// Koneksi keluar satu tingkat dari api ke config
include_once '../config/database.php'; 

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['username']) && !empty($data['password'])) {
    $username = mysqli_real_escape_string($conn, $data['username']);
    $password = $data['password'];

    // Sesuaikan nama tabel dengan gambar database Anda (users)
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            echo json_encode([
                "success" => true,
                "user" => [
                    "id" => $user['id'],
                    "username" => $user['username'],
                    "email" => $user['email']
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Password salah!"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Username tidak ditemukan!"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
}
?>