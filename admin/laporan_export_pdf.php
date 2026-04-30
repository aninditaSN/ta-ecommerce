<?php
require_once '../config.php';
require_once __DIR__ . '/fpdf/fpdf.php';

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

/*
|====================================================
| QUERY DETAIL + TOTAL PESANAN (TERMASUK ONGKIR)
|====================================================
*/
$sql = "
SELECT 
    p.id AS pesanan_id,
    p.tanggal,
    u.username,
    p.total AS total_pesanan,
    pr.nama AS produk,
    d.qty,
    d.harga
FROM pesanan p
JOIN users u ON p.user_id = u.id
JOIN pesanan_detail d ON d.pesanan_id = p.id
JOIN produk pr ON pr.id = d.produk_id
WHERE p.status='Selesai' $where
ORDER BY p.tanggal DESC, p.id
";

$result = $conn->query($sql);

/*
|====================================================
| INIT PDF
|====================================================
*/
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

/* ---------- HEADER ---------- */
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Laporan Penjualan',0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Periode: '.($mulai ?: '-').' s/d '.($sampai ?: '-'),0,1,'C');
$pdf->Cell(0,8,'Tanggal Cetak: '.date('d-m-Y'),0,1,'C');
$pdf->Ln(5);

/* ---------- HEADER TABEL ---------- */
$pdf->SetFont('Arial','B',9);
$pdf->Cell(10,8,'No',1);
$pdf->Cell(26,8,'Tanggal',1);
$pdf->Cell(30,8,'Pembeli',1);
$pdf->Cell(42,8,'Produk',1);
$pdf->Cell(10,8,'Qty',1);
$pdf->Cell(22,8,'Harga',1);
$pdf->Cell(25,8,'Subtotal',1);
$pdf->Cell(25,8,'Total Pesanan',1);
$pdf->Ln();

/* ---------- ISI TABEL ---------- */
$pdf->SetFont('Arial','',9);

$no = 1;
$lastPesanan = null;
$grandTotal = 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $subtotal = $row['qty'] * $row['harga'];

        $pdf->Cell(10,8,$no++,1);
        $pdf->Cell(26,8,date('d-m-Y', strtotime($row['tanggal'])),1);
        $pdf->Cell(30,8,$row['username'],1);
        $pdf->Cell(42,8,$row['produk'],1);
        $pdf->Cell(10,8,$row['qty'],1);
        $pdf->Cell(22,8,'Rp '.number_format($row['harga'],0,',','.'),1);
        $pdf->Cell(25,8,'Rp '.number_format($subtotal,0,',','.'),1);

        // Total pesanan hanya 1x per pesanan
        if ($lastPesanan !== $row['pesanan_id']) {
            $pdf->Cell(25,8,'Rp '.number_format($row['total_pesanan'],0,',','.'),1);
            $grandTotal += $row['total_pesanan'];
            $lastPesanan = $row['pesanan_id'];
        } else {
            $pdf->Cell(25,8,'',1);
        }

        $pdf->Ln();
    }
} else {
    $pdf->Cell(0,10,'Tidak ada data penjualan.',1,1,'C');
}

/* ---------- GRAND TOTAL ---------- */
$pdf->Ln(3);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(165,10,'GRAND TOTAL PENDAPATAN',1);
$pdf->Cell(25,10,'Rp '.number_format($grandTotal,0,',','.'),1);

/* ---------- OUTPUT ---------- */
$pdf->Output('I','Laporan_Penjualan.pdf');
exit;
