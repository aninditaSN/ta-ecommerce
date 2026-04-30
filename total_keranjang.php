<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

$user_id = $_SESSION['id'] ?? null;

// Jika belum login
if (!$user_id) {
    echo json_encode([
        'status' => false,
        'message' => 'User belum login',
        'total' => 0
    ]);
    exit;
}

// Query total item di keranjang
$sql = "SELECT IFNULL(SUM(qty), 0) AS total FROM keranjang WHERE user_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'status' => false,
        'message' => 'Query error',
        'total' => 0
    ]);
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode([
    'status' => true,
    'total' => intval($data['total'])
]);
exit;
