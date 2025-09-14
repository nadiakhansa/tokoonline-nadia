<?php
// Konfigurasi Database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Default username XAMPP
define('DB_PASSWORD', ''); // Default password XAMPP
define('DB_DATABASE', 'tokoonline');

// Membuat koneksi
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Memulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>