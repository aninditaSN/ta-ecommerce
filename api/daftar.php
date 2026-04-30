<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $alamat   = trim($_POST['alamat'] ?? '');
    $role     = 'konsumen';

    // Cek apakah username atau email sudah ada
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $_SESSION['notif'] = ['type' => 'error', 'msg' => 'Username atau Email sudah terdaftar'];
        header("Location: ../login.php");
        exit;
    }
    $stmt->close();

    // Insert user baru
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, no_hp, alamat, role)
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $email, $password, $no_hp, $alamat, $role);

    if ($stmt->execute()) {
        $_SESSION['notif'] = ['type' => 'success', 'msg' => 'Registrasi berhasil! Silakan login.'];
    } else {
        $_SESSION['notif'] = ['type' => 'error', 'msg' => 'Terjadi kesalahan saat registrasi.'];
    }

    $stmt->close();
    header("Location: ../login.php");
    exit;
}
?>
