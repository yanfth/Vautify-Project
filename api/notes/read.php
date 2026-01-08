<?php
// Mencegah teks error merusak format JSON
error_reporting(0);
header("Content-Type: application/json");

include_once '../../config/database.php';

if (isset($_GET['user_id'])) {
    $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
    
    // Ambil data hanya untuk user yang sedang login
    $query = "SELECT * FROM notes WHERE user_id = '$user_id' ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);

    $notes = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $notes[] = $row;
        }
        // Kirim respon sukses
        echo json_encode(["success" => true, "notes" => $notes]);
    } else {
        echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User ID tidak ditemukan"]);
}
exit;