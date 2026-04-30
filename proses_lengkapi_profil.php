<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id'];
$no_hp   = $_POST['no_hp'] ?? null;
$alamat  = $_POST['alamat'] ?? null;

// Validasi
if (empty($no_hp) || empty($alamat)) {
    $_SESSION['notif'] = ['type' => 'error', 'msg' => 'Semua kolom wajib diisi!'];
    header("Location: lengkapi_profil.php");
    exit;
}

// Update
$stmt = $conn->prepare("UPDATE users SET no_hp=?, alamat=? WHERE id=?");
$stmt->bind_param("ssi", $no_hp, $alamat, $id_user);
$stmt->execute();
$stmt->close();

// Sukses
$_SESSION['notif'] = [
    'type' => 'success',
    'msg'  => 'Data berhasil disimpan.'
];

header("Location: index.php");
exit;
?>
