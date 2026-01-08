<?php
header("Content-Type: application/json");
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['user_id']) && !empty($data['app_name'])) {
    $user_id = mysqli_real_escape_string($conn, $data['user_id']);
    $app_icon = mysqli_real_escape_string($conn, $data['app_icon'] ?? '🔒');
    $app_name = mysqli_real_escape_string($conn, $data['app_name']);
    $username = mysqli_real_escape_string($conn, $data['username']);
    $password = mysqli_real_escape_string($conn, $data['password']);
    $notes = mysqli_real_escape_string($conn, $data['notes'] ?? '');

    $query = "INSERT INTO passwords (user_id, app_icon, app_name, username, password, notes, created_at, updated_at) 
              VALUES ('$user_id', '$app_icon', '$app_name', '$username', '$password', '$notes', NOW(), NOW())";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true, "message" => "Password saved"]);
    } else {
        echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
    }
}
?>