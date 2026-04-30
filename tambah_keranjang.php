<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Silakan login terlebih dahulu."
    ]);
    exit;
}

// Ambil input JSON / POST
$input = file_get_contents("php://input");
$data = !empty($input) ? json_decode($input, true) : $_POST;

$produk_id = isset($data['produk_id']) ? (int)$data['produk_id'] : 0;
$qty       = isset($data['qty']) ? (int)$data['qty'] : 1;
$user_id   = (int)$_SESSION['id'];

if ($produk_id <= 0 || $qty < 1) {
    echo json_encode([
        "success" => false,
        "message" => "Produk tidak valid."
    ]);
    exit;
}

/* ================= CEK STOK PRODUK ================= */

$stmt = $conn->prepare("SELECT stok FROM produk WHERE id = ?");
$stmt->bind_param("i", $produk_id);
$stmt->execute();
$result = $stmt->get_result();
$produk = $result->fetch_assoc();
$stmt->close();

if (!$produk) {
    echo json_encode([
        "success" => false,
        "message" => "Produk tidak ditemukan."
    ]);
    exit;
}

$stok = (int)$produk['stok'];

/* ================= CEK QTY DI KERANJANG ================= */

$stmt = $conn->prepare("
    SELECT qty FROM keranjang
    WHERE user_id = ? AND produk_id = ?
");
$stmt->bind_param("ii", $user_id, $produk_id);
$stmt->execute();
$result = $stmt->get_result();
$cart = $result->fetch_assoc();
$stmt->close();

$qty_di_keranjang = $cart ? (int)$cart['qty'] : 0;

/* ================= VALIDASI STOK ================= */

if (($qty_di_keranjang + $qty) > $stok) {
    echo json_encode([
        "success" => false,
        "message" => "Stok produk tidak mencukupi."
    ]);
    exit;
}

/* ================= INSERT / UPDATE ================= */

$stmt = $conn->prepare("
    INSERT INTO keranjang (user_id, produk_id, qty)
    VALUES (?, ?, ?)
    ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)
");
$stmt->bind_param("iii", $user_id, $produk_id, $qty);
$stmt->execute();
$stmt->close();

/* ================= HITUNG TOTAL ITEM ================= */

$stmt = $conn->prepare("
    SELECT COALESCE(SUM(qty),0) AS total
    FROM keranjang
    WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
$stmt->close();

/* ================= OUTPUT ================= */

echo json_encode([
    "success"   => true,
    "message"   => "Produk berhasil ditambahkan ke keranjang!",
    "cartCount" => (int)$total
]);
exit;
