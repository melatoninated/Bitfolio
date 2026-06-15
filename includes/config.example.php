<?php
// Salin file ini menjadi config.php lalu sesuaikan dengan konfigurasi lokal.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bitfolio');
define('BASE_URL', '/bitfolio');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('Koneksi database gagal: ' . htmlspecialchars($conn->connect_error));
}

$conn->set_charset('utf8mb4');
?>
