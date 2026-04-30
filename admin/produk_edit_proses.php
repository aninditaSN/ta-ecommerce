<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    // Ambil gambar lama
    $stmt = $conn->prepare("SELECT img FROM produk WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $old = $stmt->get_result()->fetch_assoc();
    $old_img = $old['img'];

    // Cek upload gambar baru
    if (!empty($_FILES['img']['name'])) {

        // Upload gambar baru
        $img = time() . '_' . basename($_FILES['img']['name']);
        move_uploaded_file($_FILES['img']['tmp_name'], "../img/" . $img);

        // Hapus gambar lama
        if ($old_img && file_exists("../img/" . $old_img)) {
            unlink("../img/" . $old_img);
        }

        $stmt = $conn->prepare(
            "UPDATE produk 
             SET nama=?, kategori=?, harga=?, stok=?, deskripsi=?, img=?
             WHERE id=?"
        );
        $stmt->bind_param("ssdissi", 
            $nama, 
            $kategori, 
            $harga, 
            $stok, 
            $deskripsi, 
            $img, 
            $id
        );

    } else {

        // Tanpa ganti gambar
        $stmt = $conn->prepare(
            "UPDATE produk 
             SET nama=?, kategori=?, harga=?, stok=?, deskripsi=?
             WHERE id=?"
        );
        $stmt->bind_param("ssdisi", 
            $nama, 
            $kategori, 
            $harga, 
            $stok, 
            $deskripsi, 
            $id
        );
    }

    $stmt->execute();
    header("Location: produk.php?update=success");
    exit;
}
?>
