<?php
header('Content-Type: application/json');
include "../../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'], $data['username'], $data['email'])) {
    $id = $data['id'];
    $username = $data['username'];
    $email = $data['email'];

    $query = "UPDATE users SET username = '$username', email = '$email' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true, "message" => "Profil berhasil diperbarui"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal memperbarui profil"]);
    }
}
?>