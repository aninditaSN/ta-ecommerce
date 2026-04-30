<?php
// admin/ubah_status.php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'msg' => 'Akses ditolak']);
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$aksi = $_POST['aksi'] ?? '';

if (!$id || !$aksi) {
    echo json_encode(['success' => false, 'msg' => 'Parameter tidak lengkap']);
    exit;
}

// valid aksi yang diterima
$allowed = ['kirim', 'batal', 'selesai']; // tambahkan 'selesai' jika perlu
if (!in_array($aksi, $allowed)) {
    echo json_encode(['success' => false, 'msg' => 'Aksi tidak dikenal']);
    exit;
}

// mapping aksi => status
$status_map = [
    'kirim' => 'Dikirim',
    'batal' => 'Batal',
    'selesai' => 'Selesai'
];

$new_status = $status_map[$aksi];

$update_sql = $conn->prepare("UPDATE pesanan SET status=? WHERE id=?");
$update_sql->bind_param('si', $new_status, $id);
$ok = $update_sql->execute();

if (!$ok) {
    echo json_encode(['success' => false, 'msg' => 'Gagal update database']);
    exit;
}

// trigger pusher
require_once __DIR__ . '/includes/pusher_trigger.php';
triggerPusher('status_update', [
    'pesanan_id' => $id,
    'status' => $new_status
]);

echo json_encode(['success' => true, 'msg' => 'Status diubah', 'status' => $new_status, 'id' => $id]);
exit;
