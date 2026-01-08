<?php
header("Content-Type: application/json");
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id'])) {
    $id = mysqli_real_escape_string($conn, $data['id']);
    $app_icon = mysqli_real_escape_string($conn, $data['app_icon']);
    $app_name = mysqli_real_escape_string($conn, $data['app_name']);
    $username = mysqli_real_escape_string($conn, $data['username']);
    $password = mysqli_real_escape_string($conn, $data['password']);
    $notes = mysqli_real_escape_string($conn, $data['notes']);

    $query = "UPDATE passwords SET 
              app_icon = '$app_icon', 
              app_name = '$app_name', 
              username = '$username', 
              password = '$password', 
              notes = '$notes', 
              updated_at = NOW() 
              WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true, "message" => "Password updated"]);
    } else {
        echo json_encode(["success" => false, "message" => "Update failed"]);
    }
}
?>