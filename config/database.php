<?php
// config/database.php
$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan jika menggunakan XAMPP default
$db   = "vaultify_db"; // Pastikan nama database ini ada di phpMyAdmin Anda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die(json_encode(["success" => false, "message" => "Gagal terhubung ke database"]));
}
?>