<?php
require_once '../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Filter tanggal
$mulai  = $_GET['mulai'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$where = "";
if ($mulai && $sampai) {
    $where = "AND DATE(p.tanggal) BETWEEN '$mulai' AND '$sampai'";
}

// Ambil data laporan
$sql = "SELECT p.id, u.username, p.total, p.tanggal
        FROM pesanan p
        JOIN users u ON p.user_id = u.id
        WHERE p.status='Selesai' $where
        ORDER BY p.tanggal DESC";

$result = $conn->query($sql);

$dataLaporan = [];
$totalPendapatan = 0;

while ($row = $result->fetch_assoc()) {
    $dataLaporan[] = $row;
    $totalPendapatan += $row['total'];
}

$jumlahPesanan = count($dataLaporan);

// Data grafik: jumlah pesanan per bulan
$chart = $conn->query("
    SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
           COUNT(*) AS total_pesanan
    FROM pesanan
    WHERE status='Selesai'
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
    ORDER BY bulan ASC
");

$chartData = [];
while ($c = $chart->fetch_assoc()) {
    $chartData[] = $c;
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<!-- MAIN -->
<main class="p-6 space-y-6 md:ml-64 transition-all">

  <div class="mb-6">
    <h2 class="text-3xl font-bold text-pink-600">📊 Laporan Penjualan</h2>
    <p class="text-gray-500 mt-1">Ringkasan transaksi dan pendapatan penjualan</p>
  </div>

  <!-- FILTER -->
  <form method="GET" class="bg-white p-4 rounded-lg shadow mb-6 flex flex-wrap gap-4 items-end">
    <div>
      <label class="text-sm text-gray-600">Mulai</label>
      <input type="date" name="mulai" value="<?= htmlspecialchars($mulai) ?>" class="border rounded p-2">
    </div>
    <div>
      <label class="text-sm text-gray-600">Sampai</label>
      <input type="date" name="sampai" value="<?= htmlspecialchars($sampai) ?>" class="border rounded p-2">
    </div>

    <button class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded font-semibold">
      Tampilkan
    </button>

    <a href="laporan.php" class="text-sm text-pink-600 underline">Reset</a>

    <div class="ml-auto flex gap-2">
  <a href="laporan_export_xls.php?mulai=<?= $mulai ?>&sampai=<?= $sampai ?>"
     class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold">
     ⬇ Export XLS
  </a>

  <a href="laporan_export_pdf.php?mulai=<?= $mulai ?>&sampai=<?= $sampai ?>"
     target="_blank"
     class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-semibold">
     ⬇ Export PDF
  </a>
  </div>
  </form>

  <!-- RINGKASAN -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    <div class="bg-white shadow rounded-lg p-4">
      <p class="text-sm text-gray-500">Total Pesanan</p>
      <p class="text-2xl font-bold text-pink-600"><?= $jumlahPesanan ?></p>
    </div>
    <div class="bg-white shadow rounded-lg p-4">
      <p class="text-sm text-gray-500">Total Pendapatan</p>
      <p class="text-2xl font-bold text-pink-600">
        Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
      </p>
    </div>
  </div>

  <!-- GRAFIK -->
  <div class="bg-white shadow rounded-lg p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">
      Jumlah Pesanan per Bulan
    </h3>
    <canvas id="chartPesanan" height="100"></canvas>
  </div>

  <!-- TABEL -->
  <div class="bg-white shadow rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">
      Detail Transaksi Penjualan
    </h3>

    <div class="overflow-x-auto">
      <table class="w-full text-sm border-collapse">
        <thead>
          <tr class="bg-pink-100 text-pink-700">
            <th class="p-3 text-center">No</th>
            <th class="p-3">Pembeli</th>
            <th class="p-3 text-center">Tanggal</th>
            <th class="p-3 text-right">Total</th>
          </tr>
        </thead>
        <tbody>
<?php if (!empty($dataLaporan)): ?>
  <?php $no=1; foreach ($dataLaporan as $d): ?>
    
    <!-- BARIS UTAMA PESANAN -->
    <tr class="border-b bg-white hover:bg-pink-50">
      <td class="p-3 text-center font-semibold"><?= $no++ ?></td>
      <td class="p-3 font-semibold"><?= htmlspecialchars($d['username']) ?></td>
      <td class="p-3 text-center"><?= date('d-m-Y', strtotime($d['tanggal'])) ?></td>
      <td class="p-3 text-right font-semibold">
        Rp <?= number_format($d['total'], 0, ',', '.') ?>
      </td>
    </tr>

    <!-- DETAIL PESANAN -->
    <?php
      $detail = $conn->query("
        SELECT pr.nama, d.qty, d.harga
        FROM pesanan_detail d
        JOIN produk pr ON d.produk_id = pr.id
        WHERE d.pesanan_id = {$d['id']}
      ");
      while ($item = $detail->fetch_assoc()):
    ?>
      <tr class="bg-pink-50/50 text-gray-700">
        <td class="p-3"></td>
        <td class="p-3 text-sm">
          └ <?= htmlspecialchars($item['nama']) ?>
        </td>
        <td class="p-3 text-center text-sm">
          <?= $item['qty'] ?> x <?= number_format($item['harga'],0,',','.') ?>
        </td>
        <td class="p-3 text-right text-sm">
          Rp <?= number_format($item['qty'] * $item['harga'],0,',','.') ?>
        </td>
      </tr>
    <?php endwhile; ?>

  <?php endforeach; ?>
<?php else: ?>
  <tr>
    <td colspan="4" class="text-center py-4 text-gray-500">
      Tidak ada data penjualan
    </td>
  </tr>
<?php endif; ?>
</tbody>
      </table>
    </div>
  </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?= json_encode(array_column($chartData,'bulan')) ?>;
const data   = <?= json_encode(array_column($chartData,'total_pesanan')) ?>;

new Chart(document.getElementById('chartPesanan'), {
  type: 'bar',
  data: {
    labels: labels,
    datasets: [{
      label: 'Jumlah Pesanan',
      data: data,
      backgroundColor: '#f472b6',
      barPercentage: 0.6,
      categoryPercentage: 0.6
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          stepSize: 1,
          precision: 0
        }
      }
    },
    plugins: {
      legend: { display: false }
    }
  }
});
</script>

<?php require_once 'includes/footer.php'; ?>
