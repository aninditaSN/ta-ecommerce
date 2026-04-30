<?php
require_once '../config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit;
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="laporan_penjualan.csv"');

$output = fopen('php://output', 'w');

// Judul
fputcsv($output, ['LAPORAN PENJUALAN TOKO INDAH']);
fputcsv($output, ['Periode', 'Semua Periode']);
fputcsv($output, []);

// Header tabel
fputcsv($output, [
    'No',
    'Nama Pembeli',
    'Tanggal Transaksi',
    'Produk',
    'Jumlah',
    'Subtotal (Rp)'
]);

$sql = "
SELECT 
  p.id AS pesanan_id,
  u.username,
  p.tanggal,
  pr.nama AS produk,
  d.qty,
  (d.qty * d.harga) AS subtotal
FROM pesanan p
JOIN users u ON p.user_id = u.id
JOIN pesanan_detail d ON p.id = d.pesanan_id
JOIN produk pr ON d.produk_id = pr.id
WHERE p.status='Selesai'
ORDER BY p.tanggal ASC, p.id ASC
";

$result = $conn->query($sql);

$no = 1;
$lastPesanan = null;
$totalPendapatan = 0;

while ($row = $result->fetch_assoc()) {

    // Nomor hanya muncul di baris pertama pesanan
    $noTampil = ($lastPesanan !== $row['pesanan_id']) ? $no++ : '';

    fputcsv($output, [
        $noTampil,
        $row['username'],
        date('d-m-Y', strtotime($row['tanggal'])),
        $row['produk'],
        $row['qty'],
        $row['subtotal']
    ]);

    $totalPendapatan += $row['subtotal'];
    $lastPesanan = $row['pesanan_id'];
}

// Total
fputcsv($output, []);
fputcsv($output, ['', '', '', 'TOTAL PENDAPATAN', '', $totalPendapatan]);

fclose($output);
exit;
