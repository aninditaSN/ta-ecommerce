<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Ambil data produk
$produkList = [];
$sql = "SELECT id, nama, kategori, harga, stok, deskripsi, img FROM produk ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $produkList[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk - Toko Indah</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body class="bg-pink-50 min-h-screen flex flex-col">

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

      <a href="produk.php"
         class="text-pink-600 font-semibold border-b-2 border-pink-600">
        Produk
      </a>

      <a href="keranjang.php"
         class="relative flex items-center gap-1 text-pink-600 hover:text-pink-800">
        <i class='bx bx-cart text-xl'></i>
        <span>Keranjang</span>
        <span id="cart-count"
              class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 rounded-full">
          0
        </span>
      </a>

      <a href="riwayat.php"
         class="flex items-center text-pink-600 hover:text-pink-800">
        Riwayat
      </a>

      <?php if (isset($_SESSION['id'])): ?>
        <span class="text-pink-600 font-medium whitespace-nowrap">
          Halo, <?= htmlspecialchars($_SESSION['nama']) ?>
        </span>

        <a href="logout.php"
           class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">
          Logout
        </a>
      <?php else: ?>
        <a href="login.php"
           class="bg-pink-500 text-white px-3 py-2 rounded-lg hover:bg-pink-600">
          Login
        </a>
      <?php endif; ?>

    </div>
  </div>
</nav>


<!-- ================= KATEGORI ================= -->
<section class="max-w-6xl mx-auto px-4 mt-6">
  <h2 class="text-lg font-semibold text-pink-700 mb-3">Kategori</h2>

  <div class="flex flex-wrap gap-2">
    <?php
    $kategori = ['Semua','Kue Basah','Kue Kering','Minuman','Gorengan','Aneka Nasi'];
    foreach ($kategori as $k):
    ?>
      <button
        class="kategori-btn px-4 py-2 rounded-full text-sm
               <?= $k==='Semua'
                  ? 'bg-pink-500 text-white'
                  : 'bg-white text-pink-600 border border-pink-400' ?>"
        data-kategori="<?= $k ?>">
        <?= $k ?>
      </button>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================= SEARCH ================= -->
<section class="max-w-6xl mx-auto px-4 mt-4">
  <div class="relative">
    <input
      type="text"
      id="searchProduk"
      placeholder="Cari produk..."
      class="w-full px-4 py-2 rounded-lg border border-pink-300
             focus:outline-none focus:ring-2 focus:ring-pink-400"
    >
    <i class='bx bx-search absolute right-3 top-1/2 -translate-y-1/2
              text-pink-400 text-xl'></i>
  </div>
</section>

<!-- ================= PRODUK ================= -->
<main class="flex-1 max-w-6xl mx-auto px-4 mt-8
             grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"
      id="produk-list">
</main>

<!-- ================= TOAST ================= -->
<div id="toast"
     class="fixed bottom-5 right-5 bg-pink-600 text-white px-4 py-2 rounded-lg shadow hidden z-50">
</div>

<!-- ================= FOOTER ================= -->
<footer class="bg-pink-100 text-pink-800 p-6 mt-12 text-center">
  <p>Kontak: 082140867044</p>
  <p>Alamat: Jl. Mirah Raya, PPS</p>
  <p class="mt-2 text-sm">&copy; 2025 Toko Indah</p>
</footer>

<!-- ================= DATA JS ================= -->
<script>
  const produkData = <?= json_encode($produkList); ?>;
  const isLoggedIn = <?= json_encode(isset($_SESSION['id'])); ?>;
</script>

<script src="assets/js/produk.js" defer></script>

</body>
</html>
