<?php
header("Content-Type: application/json");
// Keluar 2x: dari profile/ ke api/, lalu api/ ke root untuk cari config/
include_once '../../config/database.php'; 

$user_id = $_GET['id'] ?? 1; // Sesuaikan dengan cara Anda mengirim ID
$query = mysqli_query($conn, "SELECT id, username, email FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query);

if ($user) {
    echo json_encode(["success" => true, "data" => $user]);
} else {
    echo json_encode(["success" => false, "message" => "User tidak ditemukan"]);
}
?>