<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../config.php';

// Ambil jumlah pesanan baru
$notif_query = $conn->query("SELECT COUNT(*) AS jml FROM pesanan WHERE status='Diproses'");
$notif = $notif_query->fetch_assoc()['jml'] ?? 0;
?>

<!-- SIDEBAR -->
<aside id="sidebar"
  class="fixed top-0 left-0 h-screen w-64 bg-pink-600 text-white flex flex-col p-5
         transform -translate-x-full md:translate-x-0
         transition-transform duration-300 z-40">

  <h1 class="text-2xl font-bold mb-4 text-center">🌸 Toko Indah</h1>

  <nav class="flex flex-col space-y-2" id="sidebarMenu">
    <a href="dashboard.php" class="p-3 rounded-lg hover:bg-white/20">🏠 Dashboard</a>
    <a href="produk.php" class="p-3 rounded-lg hover:bg-white/20">🧁 Data Produk</a>
    <a href="pesanan.php" class="p-3 rounded-lg hover:bg-white/20">📦 Pesanan</a>
    <a href="laporan.php" class="p-3 rounded-lg hover:bg-white/20">📊 Laporan</a>
    <a href="konsumen.php" class="p-3 rounded-lg hover:bg-white/20">👩‍💼 Konsumen</a>
    <a href="feedback.php" class="p-3 rounded-lg hover:bg-white/20">💬 Feedback</a>

    <a href="../logout.php"
       class="mt-auto p-3 rounded-lg bg-white text-pink-600 font-semibold hover:bg-pink-50">
      🚪 Logout
    </a>
  </nav>
</aside>

<!-- OVERLAY (HANYA MOBILE) -->
<div id="sidebarOverlay"
     class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"></div>

<!-- TOGGLE BUTTON -->
<button id="toggleSidebar"
  class="md:hidden fixed top-4 left-4 z-50 bg-pink-600 text-white p-2 rounded-lg shadow-lg transition">
  ☰
</button>

<!-- Audio notifikasi -->
<audio id="notifSound" src="/ecommerce/assets/sound/notif.wav" preload="auto"></audio>

