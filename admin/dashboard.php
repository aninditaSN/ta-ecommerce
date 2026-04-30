<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// ===== Ambil data dashboard =====

// Pesanan Baru
$result = $conn->query("SELECT COUNT(*) AS jml FROM pesanan WHERE status='Diproses'");
$jml_pesanan_baru = $result ? $result->fetch_assoc()['jml'] : 0;

// Total Produk
$result = $conn->query("SELECT COUNT(*) AS total FROM produk");
$total_produk = $result ? $result->fetch_assoc()['total'] : 0;

// Total Konsumen
$result = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='konsumen'");
$total_konsumen = $result ? $result->fetch_assoc()['total'] : 0;

// Pendapatan Hari Ini (pesanan Selesai)
$result = $conn->query("SELECT SUM(total) AS total FROM pesanan WHERE status='Selesai' AND DATE(tanggal) = CURDATE()");
$pendapatan_hari_ini = $result ? $result->fetch_assoc()['total'] : 0;

// Produk Terlaris
$result = $conn->query("
    SELECT p.nama, SUM(pd.qty) AS terjual 
    FROM pesanan_detail pd
    INNER JOIN produk p ON pd.produk_id = p.id
    GROUP BY pd.produk_id
    ORDER BY terjual DESC
    LIMIT 1
");
$produk_terlaris = '-';
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $produk_terlaris = $row['nama'];
}
?>

<main class="p-6 space-y-6 md:ml-64 transition-all">

  <h1 class="text-2xl font-bold text-gray-800">📊 Dashboard Admin</h1>

  <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <!-- Card Pesanan Baru -->
    <div class="bg-white rounded-xl shadow-md p-5 flex justify-between items-center border-l-4 border-pink-500">
      <div>
        <p class="text-gray-500">Pesanan Baru</p>
        <h2 id="orders-badge" class="text-3xl font-semibold text-gray-800"><?= $jml_pesanan_baru ?></h2>
      </div>
      <div class="text-pink-600 text-4xl">📦</div>
    </div>

    <!-- Card Total Produk -->
    <div class="bg-white rounded-xl shadow-md p-5 flex justify-between items-center border-l-4 border-blue-500">
      <div>
        <p class="text-gray-500">Total Produk</p>
        <h2 class="text-3xl font-semibold text-gray-800"><?= $total_produk ?></h2>
      </div>
      <div class="text-blue-600 text-4xl">🍰</div>
    </div>

    <!-- Card Total Konsumen -->
    <div class="bg-white rounded-xl shadow-md p-5 flex justify-between items-center border-l-4 border-green-500">
      <div>
        <p class="text-gray-500">Total Konsumen</p>
        <h2 class="text-3xl font-semibold text-gray-800"><?= $total_konsumen ?></h2>
      </div>
      <div class="text-green-600 text-4xl">👤</div>
    </div>

    <!-- Card Pendapatan Hari Ini -->
    <div class="bg-white rounded-xl shadow-md p-5 flex justify-between items-center border-l-4 border-yellow-500">
      <div>
        <p class="text-gray-500">Pendapatan Hari Ini</p>
        <h2 class="text-3xl font-semibold text-gray-800">Rp <?= number_format($pendapatan_hari_ini,0,",",".") ?></h2>
      </div>
      <div class="text-yellow-600 text-4xl">💰</div>
    </div>

  </div>

  <!-- Card Produk Terlaris -->
  <div class="mt-6 bg-white rounded-xl shadow-md p-5 flex justify-between items-center border-l-4 border-purple-500">
    <div>
      <p class="text-gray-500">Produk Terlaris</p>
      <h2 class="text-3xl font-semibold text-gray-800"><?= $produk_terlaris ?></h2>
    </div>
    <div class="text-purple-600 text-4xl">🍰</div>
  </div>
</main>

<?php require_once 'includes/footer.php'; ?>

<script>
// Polling untuk cek jumlah pesanan per status dan update badge real-time
let lastCounts = { Diproses: <?= (int)$jml_pesanan_baru ?> };

async function pollOrderCounts(){
  try{
    const res = await fetch('get_status_count.php');
    if(!res.ok) throw new Error('Fetch error');
    const data = await res.json(); // {Diproses: N, Dikirim: M, ...}

    if(!data || typeof data.Diproses === 'undefined') return;

    // Update badge di dashboard (halaman ini)
    const dashboardBadge = document.getElementById('orders-badge');
    if(dashboardBadge){
      dashboardBadge.textContent = data.Diproses;
    }

    // Update badge di sidebar (jika ada)
    const sidebarBadge = document.getElementById('badgePesanan');
    if(sidebarBadge){
      if(data.Diproses > 0){
        sidebarBadge.classList.remove('hidden');
        sidebarBadge.textContent = data.Diproses;
      } else {
        sidebarBadge.classList.add('hidden');
      }
    }

    // Notifikasi jika ada pesanan baru
    if(data.Diproses > (lastCounts.Diproses || 0)){
      const newOrders = data.Diproses - (lastCounts.Diproses || 0);
      if(typeof Toastify !== 'undefined'){
        Toastify({ 
          text: `Pesanan baru masuk (+${newOrders})`, 
          duration: 5000, 
          gravity: 'top', 
          position: 'right', 
          backgroundColor: '#ec4899' 
        }).showToast();
      } else {
        alert('📦 Pesanan baru masuk!');
      }
      // Play notif sound jika ada
      const audio = document.getElementById('notifSound');
      if(audio) audio.play().catch(e => console.log('Audio play blocked', e));
    }
    lastCounts.Diproses = data.Diproses;
  }catch(e){ 
    console.error('Polling error:', e); 
  }
}

// Start polling setiap 3 detik untuk lebih responsif
setInterval(pollOrderCounts, 3000);
// Run immediately on page load
pollOrderCounts();
</script>
