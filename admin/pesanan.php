<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Auto-update pesanan dikirim yang sudah dikonfirmasi selesai
$conn->query("UPDATE pesanan SET status='Selesai' WHERE status='Dikirim' AND konfirmasi_selesai=1");

// NOTE: blok GET aksi dihapus karena sekarang kita pakai AJAX melalui admin/ubah_status.php
// (Jika kamu ingin fallback link GET, biarkan; tetapi pastikan itu tidak melakukan redirect yang menggangu AJAX.)

// Filter status
$status_filter = $_GET['status'] ?? 'semua';
$where = ($status_filter === 'semua') ? '' : "WHERE p.status='$status_filter'";

// Hitung jumlah badge per status
$counts = [];
$status_keys = ['Diproses', 'Dikirim', 'Selesai', 'Batal'];
foreach ($status_keys as $s) {
    $q = $conn->query("SELECT COUNT(*) AS jml FROM pesanan WHERE status='$s'");
    $counts[$s] = $q ? $q->fetch_assoc()['jml'] : 0;
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="p-6 space-y-6 md:ml-64 transition-all">
  <h2 class="text-3xl font-bold text-pink-700 mb-6">📦 Kelola Pesanan</h2>

  <!-- Filter Tabs -->
  <div class="flex flex-wrap gap-2 mb-6">
    <?php
    $status_list = [
        'semua' => 'Semua',
        'Diproses' => "Diproses ({$counts['Diproses']})",
        'Dikirim' => "Dikirim ({$counts['Dikirim']})",
        'Selesai' => "Selesai ({$counts['Selesai']})",
        'Batal' => "Batal ({$counts['Batal']})"
    ];
    foreach ($status_list as $key => $label):
        $active = ($status_filter === $key) ? 'bg-pink-600 text-white' : 'bg-white text-pink-700 hover:bg-pink-100';
    ?>
        <a href="?status=<?= $key ?>" class="px-4 py-2 rounded-lg border border-pink-300 font-medium transition <?= $active ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>

  <!-- Container daftar pesanan -->
  <div id="daftar-pesanan">
    <?php include 'get_pesanan.php'; ?>
  </div>

  <!-- Modal Bukti Pembayaran -->
  <div id="imgModal" class="fixed inset-0 bg-black/70 flex items-center justify-center hidden z-50">
    <div class="relative">
      <img id="imgModalSrc" src="" alt="Bukti Pembayaran" class="max-h-[90vh] max-w-[90vw] rounded-lg shadow-2xl">
      <button onclick="closeImageModal()" class="absolute -top-3 -right-3 bg-white text-pink-600 font-bold rounded-full w-8 h-8 shadow hover:bg-pink-100 transition">×</button>
    </div>
  </div>
<script>
function showBukti(id) {
    fetch("lihat_bukti.php?id=" + id)
        .then(r => r.text())
        .then(src => {
            if (!src) {
                alert("Bukti pembayaran tidak ditemukan!");
                return;
            }

            document.getElementById("imgModalSrc").src = src;
            document.getElementById("imgModal").classList.remove("hidden");
        });
}

function closeImageModal() {
    document.getElementById("imgModal").classList.add("hidden");
}

document.addEventListener("change", function(e) {

    // Dropdown status pembayaran
    if (e.target.classList.contains("ubah-status-bayar")) {

        const pesanan_id = e.target.getAttribute("data-id");
        const status_baru = e.target.value;

        fetch("ubah_status_pembayaran.php", {
        method: "POST",
        headers: {
        "Content-Type": "application/x-www-form-urlencoded"
    },
        body: `id=${pesanan_id}&status=${status_baru}`
    })
    .then(res => res.json())
    .then(res => {
    if(res.success){
        console.log("Status pembayaran terupdate 👍");
        location.reload(); // <--- Auto refresh disini
    } else {
        alert("Gagal update status pembayaran!");
    }
        });

    }

});
</script>
</main>

<!-- ==== PUSHER DAN NOTIFIKASI REALTIME ==== -->
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script src="/ecommerce/admin/notifikasi.js?v=2"></script>

<?php include 'includes/footer.php'; ?>
