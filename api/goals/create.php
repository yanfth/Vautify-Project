<?php
// Menghilangkan pesan warning agar tidak merusak JSON
error_reporting(0);
ob_start(); 

header("Content-Type: application/json");
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['user_id']) && !empty($data['goal_name'])) {
    $user_id = mysqli_real_escape_string($conn, $data['user_id']);
    $goal_name = mysqli_real_escape_string($conn, $data['goal_name']);
    $current = mysqli_real_escape_string($conn, $data['current_amount']);
    $target = mysqli_real_escape_string($conn, $data['target_amount']);
    $icon = mysqli_real_escape_string($conn, $data['icon'] ?? '🎯');

    $query = "INSERT INTO goals (user_id, goal_name, current_amount, target_amount, icon) 
              VALUES ('$user_id', '$goal_name', '$current', '$target', '$icon')";

    ob_clean(); // Bersihkan output buffer sebelum mengirim JSON
    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
    }
} else {
    ob_clean();
    echo json_encode(["success" => false, "message" => "Data input tidak lengkap"]);
}
exit;