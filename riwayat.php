<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

if (isset($_POST['selesai'])) {
    $pesanan_id = intval($_POST['pesanan_id']);
    $stmt = $conn->prepare("UPDATE pesanan SET status='Selesai', konfirmasi_selesai=1 WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $pesanan_id, $user_id);
    $stmt->execute();
    $stmt->close();

    $pesan = "Pesanan #$pesanan_id telah dikonfirmasi selesai oleh konsumen.";
    $stmt_notif = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status) VALUES (?, ?, 'baru')");
    $stmt_notif->bind_param("is", $user_id, $pesan);
    $stmt_notif->execute();
    $stmt_notif->close();

    require_once __DIR__ . '/admin/includes/pusher_trigger.php';
    triggerPusher('status_update', [
    'pesanan_id' => $pesanan_id,
    'status' => 'Selesai'
    ]);

    echo "<script>
        alert('Terima kasih! Pesanan telah kamu konfirmasi selesai.');
        window.location='feedback.php?id=$pesanan_id';
    </script>";
    exit;
}

$display_name = $_SESSION['nama'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pesanan - Toko Indah</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="bg-pink-50 min-h-screen flex flex-col font-poppins">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">

    <!-- Logo -->
    <a href="index.php" class="text-xl font-bold text-pink-600">
      Toko Indah
    </a>

    <!-- Menu -->
    <div class="flex items-center gap-3 text-sm flex-wrap justify-end">

      <a href="index.php" class="text-pink-600 hover:text-pink-800">
        Home
      </a>

      <a href="produk.php" class="text-pink-600 hover:text-pink-800">
        Produk
      </a>

      <a href="keranjang.php"
         class="flex items-center gap-1 text-pink-600 hover:text-pink-800">
        <i class='bx bx-cart text-xl'></i>
        <span>Keranjang</span>
      </a>

      <a href="riwayat.php"
         class="text-pink-600 font-semibold border-b-2 border-pink-600">
        Riwayat
      </a>

      <?php if ($display_name): ?>
        <span class="text-pink-600 font-medium whitespace-nowrap">
          Halo, <?= htmlspecialchars($display_name) ?>
        </span>

        <a href="logout.php"
           class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
          Logout
        </a>
      <?php endif; ?>

    </div>
  </div>
</nav>

<!-- Konten Riwayat -->
<main class="flex-1 p-6">
  <h2 class="text-2xl font-bold text-pink-700 mb-6">Riwayat Pesanan Anda</h2>
  <div id="daftar-riwayat">
    <?php include 'get_riwayat.php'; ?>
  </div>
</main>

<!-- PUSHER REALTIME -->
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script>
Pusher.logToConsole = false;
const pusher = new Pusher('314c29646af2ff0fde75', { cluster: 'ap1', forceTLS: true });
const channel = pusher.subscribe('tokoindah-channel');

// === Spinner Loading ===
const spinner = document.createElement('div');
spinner.className = 'spinner-overlay';
spinner.style.display = 'none';
spinner.innerHTML = `
  <div class="spinner-border"></div>
  <p class="text-pink-600 font-semibold mt-2">Memuat data...</p>
`;
document.body.appendChild(spinner);

const style = document.createElement('style');
style.textContent = `
.spinner-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(255,255,255,0.8);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  z-index: 9999;
}
.spinner-border {
  border: 4px solid #f3f3f3;
  border-top: 4px solid #e91e63;
  border-radius: 50%;
  width: 50px;
  height: 50px;
  animation: spin 0.8s linear infinite;
}
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
`;
document.head.appendChild(style);

function showSpinner() { spinner.style.display = 'flex'; }
function hideSpinner() { spinner.style.display = 'none'; }

function reloadRiwayat() {
  const container = document.getElementById('daftar-riwayat');
  if (!container) return;
  showSpinner();
  fetch('get_riwayat.php')
    .then(res => res.text())
    .then(html => {
      container.innerHTML = html;
      hideSpinner();
    })
    .catch(() => hideSpinner());
}

// === Event realtime ===
channel.bind('status_update', data => {
  console.log("♻️ Update status diterima oleh user:", data);
  reloadRiwayat();
});

channel.bind_global((event, data) => {
  console.log("📡 Event global diterima:", event, data);
});
</script>

</body>
</html>
