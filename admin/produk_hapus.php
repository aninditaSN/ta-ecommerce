<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Ambil nama gambar
    $stmt = $conn->prepare("SELECT img FROM produk WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Hapus gambar dari folder
    if ($row && $row['img'] && file_exists("../img/" . $row['img'])) {
        unlink("../img/" . $row['img']);
    }

    // Hapus data produk
    $stmt = $conn->prepare("DELETE FROM produk WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: produk.php");
exit;
?>
