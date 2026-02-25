<?php
header('Content-Type: application/json');
include '../../config/database.php';

$user_id = $_GET['user_id'] ?? null;

if ($user_id) {
    $query = "DELETE FROM users WHERE id = '$user_id'";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(["success" => true, "message" => "User berhasil dihapus"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal menghapus user"]);
    }
}
?>