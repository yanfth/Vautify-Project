<?php
include_once '../../config/database.php';

// Ambil user_id dari parameter URL
$user_id = mysqli_real_escape_string($conn, $_GET['user_id']);

// Filter query dengan WHERE user_id = ...
$query = "SELECT * FROM goals WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

$items = [];
while($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

echo json_encode(["success" => true, "goals" => $items]);
?>