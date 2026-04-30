<?php
require_once '../config.php';
header('Content-Type: application/json');

$statuses = ['Diproses', 'Dikirim', 'Selesai', 'Batal'];
$result = [];

foreach ($statuses as $st) {
    $q = $conn->query("SELECT COUNT(*) AS jml FROM pesanan WHERE status='$st'");
    $result[$st] = $q ? (int)$q->fetch_assoc()['jml'] : 0;
}

echo json_encode($result);
exit;
?>
