<?php
header("Content-Type: application/json");
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id']) && !empty($data['title']) && !empty($data['content'])) {
    $id = mysqli_real_escape_string($conn, $data['id']);
    $title = mysqli_real_escape_string($conn, $data['title']);
    $content = mysqli_real_escape_string($conn, $data['content']);

    $query = "UPDATE notes SET title = '$title', content = '$content', updated_at = NOW() WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true, "message" => "Note updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Update failed: " . mysqli_error($conn)]);
    }
}
?>