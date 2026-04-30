<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    // Upload gambar
    $img = null;
    if (!empty($_FILES['img']['name'])) {
        $img = time() . '_' . basename($_FILES['img']['name']);
        move_uploaded_file($_FILES['img']['tmp_name'], "../img/" . $img);
    }

    $stmt = $conn->prepare(
        "INSERT INTO produk (nama, kategori, harga, stok, deskripsi, img)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
    "ssdiss",
    $nama,
    $kategori,
    $harga,
    $stok,
    $deskripsi,
    $img
);
    $stmt->execute();

    header("Location: produk.php");
    exit;
}
?>
