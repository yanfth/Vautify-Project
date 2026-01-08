<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id']) && !empty($data['username']) && !empty($data['email'])) {
    $id = mysqli_real_escape_string($conn, $data['id']);
    $username = mysqli_real_escape_string($conn, $data['username']);
    $email = mysqli_real_escape_string($conn, $data['email']);

    // Update query
    $query = "UPDATE users SET username = '$username', email = '$email', updated_at = NOW() WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        // Ambil data terbaru untuk dikirim balik ke frontend
        $result = mysqli_query($conn, "SELECT id, username, email FROM users WHERE id = '$id'");
        $updatedUser = mysqli_fetch_assoc($result);
        
        echo json_encode([
            "success" => true, 
            "message" => "Profil berhasil diperbarui!",
            "user" => $updatedUser
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal memperbarui database."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap."]);
}
?>