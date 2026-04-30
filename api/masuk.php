<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Cek username
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result(); // gunakan store_result biar aman di semua server

    if ($stmt->num_rows === 0) {
        $_SESSION['notif'] = ['type' => 'error', 'msg' => 'Username tidak ditemukan'];
        header("Location: ../login.php");
        exit;
    }

    // Ambil hasil query
    $stmt->bind_result($id, $username_db, $password_db, $role);
    $stmt->fetch();
    $stmt->close();

    // Verifikasi password
    if (!password_verify($password, $password_db)) {
        $_SESSION['notif'] = ['type' => 'error', 'msg' => 'Password salah'];
        header("Location: ../login.php");
        exit;
    }

    // Simpan session
    $_SESSION['id'] = $id;
    $_SESSION['nama'] = $username_db;
    $_SESSION['role'] = $role;

    // Arahkan sesuai role
    if ($role === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}
?>
