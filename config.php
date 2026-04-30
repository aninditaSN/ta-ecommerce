<?php
// Mulai session hanya sekali
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi ke database
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ecommerce';

$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}
?>
