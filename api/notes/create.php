<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");
header("Content-Type: application/json");
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

// Pastikan mengecek user_id, title, dan content
if (!empty($data['user_id']) && !empty($data['title']) && !empty($data['content'])) {
    $user_id = mysqli_real_escape_string($conn, $data['user_id']);
    $title = mysqli_real_escape_string($conn, $data['title']);
    $content = mysqli_real_escape_string($conn, $data['content']);

    $query = "INSERT INTO notes (user_id, title, content, created_at, updated_at) 
              VALUES ('$user_id', '$title', '$content', NOW(), NOW())";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true, "message" => "Note created successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "SQL Error: " . mysqli_error($conn)]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
}
?>