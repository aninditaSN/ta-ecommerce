<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// ambil id produk dari URL
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM produk WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$produk){
    die("Produk tidak ditemukan");
}

// helper gambar
function imgPath($imgField){
    if(!$imgField) return 'img/default.jpg';
    return strpos($imgField, '/') !== false ? $imgField : "img/$imgField";
}

// ambil total keranjang user dari database
$user_id = $_SESSION['id'] ?? null;
$cartCount = 0;
if ($user_id) {
    $stmt = $conn->prepare("SELECT COALESCE(SUM(qty),0) AS total FROM keranjang WHERE user_id=?");
    $stmt->bind_param("i",$user_id);
    $stmt->execute();
    $cartCount = intval($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Detail Produk - <?= htmlspecialchars($produk['nama']); ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50 min-h-screen flex flex-col font-poppins">

<!-- Navbar -->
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
         class="relative flex items-center gap-1 text-pink-600 hover:text-pink-800">
        <i class='bx bx-cart text-xl'></i>
        <span>Keranjang</span>
        <span id="cart-count"
              class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 rounded-full">
          <?= $cartCount ?>
        </span>
      </a>

      <a href="riwayat.php"
         class="flex items-center text-pink-600 hover:text-pink-800">
        Riwayat
      </a>

      <?php if (isset($_SESSION['id'])): ?>
        <span class="text-pink-600 font-medium whitespace-nowrap">
          Halo, <?= htmlspecialchars($_SESSION['nama']); ?>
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


<!-- Detail Produk -->
<main class="flex-1 max-w-4xl mx-auto px-4 mt-8">
  <div class="bg-white shadow-lg rounded-xl overflow-hidden">
    <img src="<?= htmlspecialchars(imgPath($produk['img'])); ?>" 
         alt="<?= htmlspecialchars($produk['nama']); ?>" 
         class="w-full h-64 object-cover" 
         onerror="this.onerror=null;this.src='img/default.jpg';">
    <div class="p-4">
      <h2 class="text-2xl font-bold text-pink-700"><?= htmlspecialchars($produk['nama']); ?></h2>
      <p class="text-gray-600 mt-2"><?= "Rp " . number_format($produk['harga'], 0, ',', '.'); ?></p>
      <p id="stok-text" class="mt-2 text-gray-700">Stok: <?= intval($produk['stok']); ?></p>
      <p class="mt-2 text-gray-700"><?= nl2br(htmlspecialchars($produk['deskripsi'])); ?></p>

      <!-- Rating & Komentar -->
      <div class="mt-6" id="feedback-section">
        <h3 class="text-lg font-semibold text-pink-700">Rating & Komentar</h3>
        <div class="flex items-center mt-2">
          <div class="text-yellow-500 text-2xl" id="rating-average">★★★★★</div>
          <div class="ml-2">
            <span class="text-gray-600" id="rating-value">(0.0)</span> 
            <span class="text-gray-500 ml-2" id="rating-count">(0 ulasan)</span>
          </div>
        </div>
        <div id="feedback-comments" class="mt-4 space-y-3"></div>
      </div>
    </div>
  </div>
</main>

<!-- Toast -->
<div id="toast" class="fixed bottom-5 right-5 bg-pink-600 text-white px-4 py-2 rounded-lg shadow-lg hidden z-50"></div>

<footer class="bg-pink-100 text-pink-800 p-6 mt-12 text-center">
  <p class="mb-2">Kontak: 082140867044</p>
  <p>Alamat: Jl. Mirah Raya, PPS</p>
  <p class="mt-2">&copy; 2025 Toko Indah.</p>
</footer>

<script>
const toast = document.getElementById('toast');
const isLoggedIn = <?= json_encode((bool)isset($_SESSION['id'])); ?>;

function showToast(msg){
  toast.textContent = msg;
  toast.classList.remove("hidden");
  setTimeout(()=> toast.classList.add("hidden"), 2000);
}

// ambil total keranjang dari server (update badge)
async function updateCartBadge(){
  try {
    const res = await fetch("total_keranjang.php", { credentials: 'include' });
    if (!res.ok) throw new Error('Failed to fetch cart total');
    const data = await res.json();
    document.getElementById("cart-count").textContent = data.total ?? 0;
  } catch(e){ console.error(e); }
}
updateCartBadge();

// tambah ke keranjang (qty default = 1)
async function addToCart(id){
  if (!isLoggedIn) {
    showToast("Silakan login terlebih dahulu.");
    setTimeout(()=> window.location.href="login.php",500);
    return;
  }

  const qty = 1;

  try {
    const res = await fetch("tambah_keranjang.php", {
      method: "POST",
      credentials: 'include',
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify({produk_id:id, qty})
    });
    if (!res.ok) {
      const txt = await res.text();
      throw new Error(txt || 'Network response was not ok');
    }
    const data = await res.json();
    if(data.success){
      showToast(data.message || 'Berhasil ditambahkan ke keranjang');
      document.getElementById("cart-count").textContent = data.cartCount ?? data.total ?? 0;
    } else {
      showToast(data.message || 'Gagal menambahkan ke keranjang');
    }
  } catch(e){
    console.error(e);
    showToast("Terjadi kesalahan server");
  }
}

// Feedback: rating & komentar (tampilkan saja)
const produkId = <?= $produk['id']; ?>;
const feedbackCommentsEl = document.getElementById('feedback-comments');
const ratingAverageEl = document.getElementById('rating-average');
const ratingCountEl = document.getElementById('rating-count');

function renderStars(avg) {
  const rounded = Math.round(avg * 2) / 2; // nearest 0.5
  const full = Math.floor(rounded);
  const half = rounded % 1 !== 0 ? 1 : 0;
  const empty = 5 - full - half;
  let stars = '★'.repeat(full);
  if (half) stars += '½';
  stars += '☆'.repeat(empty);
  return stars;
}

async function loadFeedback(){
  try{
    const res = await fetch(`feedback_data.php?produk_id=${produkId}`);
    if(!res.ok) throw new Error(`HTTP ${res.status}: ${res.statusText}`);
    const text = await res.text();
    console.log('feedback_data response:', text);
    const data = JSON.parse(text);

    const avg = parseFloat(data.avgRating ?? 0);
    const count = parseInt(data.ratingCount ?? 0);
    document.getElementById('rating-value').textContent = `(${avg.toFixed(1)})`;
    document.getElementById('rating-count').textContent = `(${count} ulasan)`;
    document.getElementById('rating-average').textContent = renderStars(avg);

    feedbackCommentsEl.innerHTML = '';
    if(!data.comments || data.comments.length === 0){
      feedbackCommentsEl.innerHTML = '<p class="text-gray-500 italic">Belum ada ulasan untuk produk ini.</p>';
      return;
    }

    data.comments.forEach(c=>{
      const div = document.createElement('div');
      div.className = 'bg-white p-3 rounded-lg shadow-sm border border-pink-100';
      const name = document.createElement('p');
      name.className = 'font-semibold text-pink-700';
      name.textContent = c.nama + ` (${c.tanggal})`;
      const ratingP = document.createElement('p');
      ratingP.className = 'text-yellow-500';
      ratingP.textContent = renderStars(parseFloat(c.rating ?? 0));
      const komentar = document.createElement('p');
      komentar.className = 'text-gray-700 mt-1';
      komentar.textContent = c.komentar;
      div.appendChild(name);
      div.appendChild(ratingP);
      div.appendChild(komentar);
      feedbackCommentsEl.appendChild(div);
    });

  }catch(e){
    console.error('Error loading feedback:', e);
    feedbackCommentsEl.innerHTML = '<p class="text-red-500">Gagal memuat ulasan. Periksa konsol (F12) untuk detail error.</p>';
  }
}

loadFeedback();
</script>
</body>
</html>
