<?php
require_once '../config.php';

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

if (!$id || !$status) {
    echo json_encode(['success' => false]);
    exit;
}

// Cek apakah sudah ada record pembayaran
$cek = $conn->query("SELECT id FROM pembayaran WHERE pesanan_id=$id");

if ($cek && $cek->num_rows > 0) {
    // Update jika ada
    $conn->query("UPDATE pembayaran SET status='$status' WHERE pesanan_id=$id");
} else {
    // Insert jika belum ada (misal pesanan cash)
    $conn->query("INSERT INTO pembayaran (pesanan_id, status) VALUES ($id, '$status')");
}

echo json_encode(['success' => true]);
