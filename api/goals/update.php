<?php
error_reporting(0);
ob_start();
header("Content-Type: application/json");
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['id'])) {
    $id = mysqli_real_escape_string($conn, $data['id']);
    $goal_name = mysqli_real_escape_string($conn, $data['goal_name']);
    $current = mysqli_real_escape_string($conn, $data['current_amount']);
    $target = mysqli_real_escape_string($conn, $data['target_amount']);
    $icon = mysqli_real_escape_string($conn, $data['icon']);

    $query = "UPDATE goals SET 
              goal_name = '$goal_name', 
              current_amount = '$current', 
              target_amount = '$target', 
              icon = '$icon' 
              WHERE id = '$id'";

    ob_clean();
    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
    }
} else {
    ob_clean();
    echo json_encode(["success" => false, "message" => "ID tidak ditemukan"]);
}
exit;