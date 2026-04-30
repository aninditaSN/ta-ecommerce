<?php
// File: api/google-login.php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php'; // sudah memanggil session_start()

// Inisialisasi Google Client
$client = new Google_Client();
$client->setClientId('GOOGLE_CLIENT_ID');
$client->setClientSecret('GOOGLE_CLIENT_SECRET');
$client->setRedirectUri('http://localhost/ecommerce/api/google-login.php');
$client->addScope(['email', 'profile']);

// Jika belum ada kode otorisasi dari Google, arahkan ke halaman login Google
if (!isset($_GET['code'])) {
    $auth_url = $client->createAuthUrl();
    header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));
    exit;
}

// Tukar authorization code dengan access token
$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

// Jika gagal mendapatkan token
if (isset($token['error'])) {
    $_SESSION['notif'] = ['type' => 'error', 'msg' => 'Login Google gagal. Silakan coba lagi.'];
    header('Location: ../login.php');
    exit;
}

$client->setAccessToken($token['access_token']);

// Ambil data profil pengguna dari Google
$google_oauth = new Google_Service_Oauth2($client);
$google_account_info = $google_oauth->userinfo->get();

$email = $google_account_info->email;
$name  = $google_account_info->name;

// Cek apakah pengguna sudah ada di database
$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Jika belum ada, buat akun baru (password NULL karena login via Google)
    $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, NULL, 'konsumen')");
    $stmt_insert->bind_param("ss", $name, $email);
    $stmt_insert->execute();
    $user_id = $stmt_insert->insert_id;
    $role = 'konsumen';
    $stmt_insert->close();
} else {
    // Jika sudah ada, ambil datanya
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $role    = $user['role'];
    $name    = $user['username'];
}
$stmt->close();

// Set session login
// Setelah set session login
$_SESSION['id']   = $user_id;
$_SESSION['nama'] = $name;
$_SESSION['role'] = $role;

// ===== CEK APAKAH PROFIL SUDAH LENGKAP =====
$check = $conn->prepare("SELECT no_hp, alamat FROM users WHERE id = ?");
$check->bind_param("i", $user_id);
$check->execute();
$checkData = $check->get_result()->fetch_assoc();

if (empty($checkData['no_hp']) || empty($checkData['alamat'])) {
    header('Location: ../lengkapi_profil.php');
    exit;
}

// Redirect berdasarkan role
if ($role === 'admin') {
    header('Location: ../admin/dashboard.php');
} else {
    header('Location: ../index.php');
}
exit;

if (!isset($_SESSION['id'])) {
    header('Location: ../login.php');
    exit;
}
?>
