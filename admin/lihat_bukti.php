<?php
require_once '../config.php';

$id = $_GET['id'] ?? 0;

$q = $conn->query("SELECT bukti FROM pembayaran WHERE pesanan_id=$id LIMIT 1");

if ($q && $q->num_rows > 0) {
    $row = $q->fetch_assoc();
    echo "/ecommerce/uploads/bukti/" . $row['bukti'];
} else {
    echo "";
}
