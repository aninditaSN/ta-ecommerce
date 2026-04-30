<?php
require_once 'config.php';
header('Content-Type: application/json');

$produk_id = intval($_GET['produk_id'] ?? 0);

if ($produk_id <= 0) {
    echo json_encode(['avgRating' => 0, 'ratingCount' => 0, 'comments' => [], 'error' => 'Invalid produk_id']);
    exit;
}

// ambil statistik rating (rata-rata dan jumlah)
$stmt = $conn->prepare("SELECT COALESCE(AVG(rating),0) AS avgRating, COUNT(rating) AS ratingCount FROM feedback WHERE produk_id=?");
if (!$stmt) {
    echo json_encode(['avgRating' => 0, 'ratingCount' => 0, 'comments' => [], 'error' => 'Prepare error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $produk_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$avgRating = floatval($stats['avgRating'] ?? 0);
$ratingCount = intval($stats['ratingCount'] ?? 0);
$stmt->close();

// ambil komentar dari tabel feedback
$stmt = $conn->prepare("
  SELECT u.username AS nama, f.komentar, f.rating, DATE_FORMAT(f.created_at, '%d %M %Y %H:%i') AS tanggal
  FROM feedback f
  LEFT JOIN users u ON f.user_id = u.id
  WHERE f.produk_id=?
  ORDER BY f.created_at DESC
");
if (!$stmt) {
    echo json_encode(['avgRating' => $avgRating, 'ratingCount' => $ratingCount, 'comments' => [], 'error' => 'Prepare error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $produk_id);
if (!$stmt->execute()) {
    echo json_encode(['avgRating' => $avgRating, 'ratingCount' => $ratingCount, 'comments' => [], 'error' => 'Execute error: ' . $stmt->error]);
    exit;
}
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
  $comments[] = $row;
}
$stmt->close();

echo json_encode(['avgRating' => $avgRating, 'ratingCount' => $ratingCount, 'comments' => $comments, 'error' => null]);
