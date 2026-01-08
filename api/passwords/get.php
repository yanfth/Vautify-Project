<?php
// Mencegah pesan error merusak format JSON
error_reporting(0);
header("Content-Type: application/json");

include_once '../../config/database.php';

// Pastikan parameter user_id ada
if (isset($_GET['user_id'])) {
    $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);

    // PERBAIKAN: Mengambil dari tabel 'passwords', bukan 'goals'
    $query = "SELECT * FROM passwords WHERE user_id = '$user_id' ORDER BY id DESC";
    $result = mysqli_query($conn, $query);

    $items = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $items[] = $row;
        }
        // Kirim respon dengan key 'passwords' agar sesuai dengan fetch di JavaScript
        echo json_encode(["success" => true, "passwords" => $items]);
    } else {
        echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User ID tidak disertakan"]);
}
exit;  