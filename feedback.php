<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$display_name = $_SESSION['nama'] ?? '';
$pesanan_id = intval($_GET['id'] ?? 0);

if ($pesanan_id <= 0) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}

// Ambil detail pesanan
$stmt = $conn->prepare("SELECT total, status, tanggal as created_at FROM pesanan WHERE id=? AND user_id=?");
if (!$stmt) {
    die("Error prepare statement: " . $conn->error);
}
$stmt->bind_param("ii", $pesanan_id, $user_id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pesanan) {
    die("Pesanan tidak ditemukan atau tidak memiliki akses.");
}

// Ambil semua produk dari pesanan
$stmt = $conn->prepare("
    SELECT pd.id as detail_id, p.id AS produk_id, p.nama, p.img, pd.qty, pd.harga 
    FROM pesanan_detail pd 
    JOIN produk p ON pd.produk_id = p.id 
    WHERE pd.pesanan_id = ?
    ORDER BY pd.id ASC
");
$stmt->bind_param("i", $pesanan_id);
$stmt->execute();
$result_produk = $stmt->get_result();
$produk_list = [];
while ($row = $result_produk->fetch_assoc()) {
    $produk_list[] = $row;
}
$stmt->close();

// Proses form feedback
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produk_id = intval($_POST['produk_id']);
    $rating = intval($_POST['rating']);
    $komentar = trim($_POST['komentar']);

    if ($produk_id > 0 && $rating > 0 && $komentar !== '') {
        // Cek apakah user sudah memberi feedback untuk produk ini di pesanan ini
        $cek = $conn->prepare("SELECT id FROM feedback WHERE user_id=? AND pesanan_id=? AND produk_id=?");
        $cek->bind_param("iii", $user_id, $pesanan_id, $produk_id);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows == 0) {
            $cek->close();

            // Simpan feedback baru
            $stmt = $conn->prepare("
                INSERT INTO feedback (user_id, pesanan_id, produk_id, rating, komentar, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $stmt->bind_param("iiiis", $user_id, $pesanan_id, $produk_id, $rating, $komentar);
            $stmt->execute();
            $stmt->close();

            echo "<script>
                alert('Terima kasih atas ulasan Anda!');
                location.reload();
            </script>";
            exit;
        } else {
            echo "<script>alert('Anda sudah memberi ulasan untuk produk ini pada pesanan ini.');</script>";
        }
    } else {
        echo "<script>alert('Lengkapi semua data sebelum mengirim ulasan.');</script>";
    }
}

// Helper gambar
function imgPath($imgField){
    if(!$imgField) return 'img/default.jpg';
    return strpos($imgField, '/') !== false ? $imgField : "img/$imgField";
}

// Cek apakah user sudah memberi feedback untuk produk tertentu
function hasFeedback($conn, $user_id, $pesanan_id, $produk_id) {
    $stmt = $conn->prepare("SELECT id FROM feedback WHERE user_id=? AND pesanan_id=? AND produk_id=?");
    $stmt->bind_param("iii", $user_id, $pesanan_id, $produk_id);
    $stmt->execute();
    $stmt->store_result();
    $result = $stmt->num_rows > 0;
    $stmt->close();
    return $result;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beri Ulasan - Toko Indah</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body class="bg-pink-50 min-h-screen flex flex-col font-poppins">

<!-- Navbar -->
<nav class="bg-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
  <h1 class="text-2xl font-bold text-pink-600"><a href="index.php">Toko Indah</a></h1>
  <div class="flex items-center space-x-6">
    <a href="index.php" class="text-pink-600 hover:text-pink-800">Home</a>
    <a href="produk.php" class="text-pink-600 hover:text-pink-800">Produk</a>
    <a href="keranjang.php" class="text-pink-600 hover:text-pink-800">Keranjang</a>
    <a href="riwayat.php" class="text-pink-600 hover:text-pink-800">Riwayat</a>
    <span class="text-pink-600">Halo, <?= htmlspecialchars($display_name) ?></span>
  </div>
</nav>

<!-- Konten Feedback -->
<main class="flex-1 p-6">
  <div class="max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold text-pink-700 mb-2">Beri Ulasan Produk</h2>
    <p class="text-gray-600 mb-6">Pesanan #<?= $pesanan_id ?> | Total: Rp <?= number_format($pesanan['total'], 0, ',', '.') ?> | Tanggal: <?= date('d M Y', strtotime($pesanan['created_at'])) ?></p>

    <!-- Daftar Produk dalam Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
      <?php foreach ($produk_list as $produk): 
            $has_feedback = hasFeedback($conn, $user_id, $pesanan_id, $produk['produk_id']);
      ?>
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
          <!-- Gambar Produk -->
          <img src="<?= htmlspecialchars(imgPath($produk['img'])); ?>" 
               alt="<?= htmlspecialchars($produk['nama']); ?>" 
               class="w-full h-40 object-cover"
               onerror="this.onerror=null;this.src='img/default.jpg';">

          <!-- Info Produk -->
          <div class="p-4">
            <h3 class="text-lg font-semibold text-pink-700 mb-1"><?= htmlspecialchars($produk['nama']); ?></h3>
            <p class="text-gray-600 text-sm mb-1">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
            <p class="text-gray-500 text-sm mb-3">Qty: <strong><?= $produk['qty'] ?></strong></p>

            <!-- Status Feedback -->
            <?php if ($has_feedback): ?>
              <div class="p-2 bg-green-100 text-green-700 rounded text-sm font-semibold text-center">
                ✓ Sudah memberikan ulasan
              </div>
            <?php else: ?>
              <!-- Form Feedback -->
              <form method="POST" class="space-y-3">
                <input type="hidden" name="pesanan_id" value="<?= $pesanan_id ?>">
                <input type="hidden" name="produk_id" value="<?= $produk['produk_id'] ?>">

                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1">Rating</label>
                  <select name="rating" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-pink-400 text-sm" required>
                    <option value="">-- Pilih --</option>
                    <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
                    <option value="4">⭐⭐⭐⭐ Baik</option>
                    <option value="3">⭐⭐⭐ Cukup</option>
                    <option value="2">⭐⭐ Kurang</option>
                    <option value="1">⭐ Buruk</option>
                  </select>
                </div>

                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1">Komentar</label>
                  <textarea name="komentar" rows="2" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-pink-400 text-sm resize-none" placeholder="Tulis komentar..." required></textarea>
                </div>

                <button type="submit" class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 rounded-lg transition">
                  Kirim Ulasan
                </button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Tombol Kembali -->
    <div>
      <a href="riwayat.php" class="inline-block px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition">
        ← Kembali ke Riwayat
      </a>
    </div>
  </div>
</main>

<footer class="bg-pink-100 text-pink-800 p-6 mt-12 text-center">
  <p class="mb-2">Kontak: 082140867044</p>
  <p>Alamat: Jl. Mirah Raya, PPS</p>
  <p class="mt-2">&copy; 2025 Toko Indah.</p>
</footer>

</body>
</html>
