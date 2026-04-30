<?php
require_once '../config.php';

// SESSION AMAN
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit('Akses ditolak');
}

$mulai  = $_GET['mulai'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$where = "";
if ($mulai && $sampai) {
    $where = "AND DATE(p.tanggal) BETWEEN '$mulai' AND '$sampai'";
}

$sql = "
SELECT 
    p.id AS pesanan_id,
    u.username,
    p.tanggal,
    p.total AS total_pesanan,
    pr.nama AS produk,
    d.qty,
    d.harga
FROM pesanan p
JOIN users u ON p.user_id = u.id
JOIN pesanan_detail d ON d.pesanan_id = p.id
JOIN produk pr ON d.produk_id = pr.id
WHERE p.status='Selesai' $where
ORDER BY p.tanggal DESC, p.id ASC
";

$result = $conn->query($sql);

// HEADER EXCEL
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_penjualan_detail.xls");

// HEADER KOLOM
echo "No\tID Pesanan\tPembeli\tTanggal\tProduk\tQty\tHarga (Rp)\tSubtotal Produk (Rp)\tTOTAL PESANAN (Rp)\n";

$no = 1;
$lastPesanan = null;

while ($row = $result->fetch_assoc()) {

    $subtotal = $row['qty'] * $row['harga'];

    echo $no++ . "\t";
    echo $row['pesanan_id'] . "\t";
    echo $row['username'] . "\t";
    echo date('d-m-Y', strtotime($row['tanggal'])) . "\t";
    echo $row['produk'] . "\t";
    echo $row['qty'] . "\t";
    echo number_format($row['harga'],0,',','.') . "\t";
    echo number_format($subtotal,0,',','.') . "\t";

    // TOTAL PESANAN hanya ditampilkan 1x per pesanan
    if ($lastPesanan !== $row['pesanan_id']) {
        echo number_format($row['total_pesanan'],0,',','.');
        $lastPesanan = $row['pesanan_id'];
    }

    echo "\n";
}

exit;
