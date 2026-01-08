<?php
header("Content-Type: application/json");
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id'])) {
    $id = mysqli_real_escape_string($conn, $data['id']);
    if (mysqli_query($conn, "DELETE FROM notes WHERE id = '$id'")) {
        echo json_encode(["success" => true, "message" => "Note deleted"]);
    } else {
        echo json_encode(["success" => false, "message" => "Delete failed"]);
    }
}
?>