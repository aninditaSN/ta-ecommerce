<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// dukung kedua nama session supaya fleksibel
$user_id = $_SESSION['id'] ?? $_SESSION['id_user'] ?? null;
$display_name = $_SESSION['nama'] ?? $_SESSION['username'] ?? '';

if (!$user_id) {
    header('Location: login.php');
    exit;
}

// helper: format rupiah
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// helper: resolve gambar
function resolve_image_path($img) {
  // fallback to a consistent default used across the site
  if (!$img) return 'img/default.png';

  // if already a path (contains /) or an absolute URL, return as-is
  if (strpos($img, '/') !== false || preg_match('#^https?://#i', $img)) {
    return $img;
  }

  // otherwise assume it's a filename stored in `produk.img` and prefix with the images folder
  return 'img/' . ltrim($img, '/');
}

// --- HANDLE POST ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'change') {
        $keranjang_id = intval($_POST['keranjang_id'] ?? 0);
        $delta = intval($_POST['delta'] ?? 0);
        if ($keranjang_id > 0 && $delta !== 0) {
            $stmt = $conn->prepare("
                SELECT k.qty, p.stok, p.nama 
                FROM keranjang k 
                JOIN produk p ON k.produk_id = p.id 
                WHERE k.id = ? AND k.user_id = ?
            ");
            $stmt->bind_param("ii", $keranjang_id, $user_id);
            $stmt->execute();
            $r = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($r) {
                $current_qty = intval($r['qty']);
                $new_qty = $current_qty + $delta;
                $stok = intval($r['stok']);

                if ($new_qty <= 0) {
                    $stmt = $conn->prepare("DELETE FROM keranjang WHERE id = ? AND user_id = ?");
                    $stmt->bind_param("ii", $keranjang_id, $user_id);
                    $stmt->execute();
                    $stmt->close();
                    $_SESSION['flash_success'] = 'Item dihapus dari keranjang.';
                } elseif ($new_qty > $stok) {
                    $_SESSION['flash_error'] = "Stok tidak mencukupi (tersedia: $stok).";
                } else {
                    $stmt = $conn->prepare("UPDATE keranjang SET qty = ?, tanggal = NOW() WHERE id = ? AND user_id = ?");
                    $stmt->bind_param("iii", $new_qty, $keranjang_id, $user_id);
                    $stmt->execute();
                    $stmt->close();
                    $_SESSION['flash_success'] = 'Jumlah keranjang diperbarui.';
                }
            }
        }
    } elseif ($action === 'delete') {
        $keranjang_id = intval($_POST['keranjang_id'] ?? 0);
        if ($keranjang_id > 0) {
            $stmt = $conn->prepare("DELETE FROM keranjang WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $keranjang_id, $user_id);
            $stmt->execute();
            $stmt->close();
            $_SESSION['flash_success'] = 'Item dihapus dari keranjang.';
        }
    } elseif ($action === 'clear') {
        $stmt = $conn->prepare("DELETE FROM keranjang WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['flash_success'] = 'Keranjang dikosongkan.';
    }

    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// --- Ambil data keranjang ---
$stmt = $conn->prepare("
    SELECT k.id AS keranjang_id, k.qty, k.tanggal, 
           p.id AS produk_id, p.nama, p.harga, p.stok, p.img
    FROM keranjang k
    JOIN produk p ON k.produk_id = p.id
    WHERE k.user_id = ?
    ORDER BY k.tanggal DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$items = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// hitung total qty
$stmt = $conn->prepare("SELECT COALESCE(SUM(qty),0) AS total FROM keranjang WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalRow = $stmt->get_result()->fetch_assoc();
$cartCount = intval($totalRow['total'] ?? 0);
$stmt->close();

// total harga
$totalHarga = 0;
foreach ($items as $it) $totalHarga += intval($it['qty']) * intval($it['harga']);

// flash messages
$flash_success = $_SESSION['flash_success'] ?? null;
$flash_error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Keranjang - Toko Indah</title>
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
         class="relative flex items-center gap-1 text-pink-600 font-semibold border-b-2 border-pink-600">
        <i class='bx bx-cart text-xl'></i>
        <span>Keranjang</span>
        <span
          class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 rounded-full">
          <?= $cartCount ?>
        </span>
      </a>

      <a href="riwayat.php"
         class="flex items-center text-pink-600 hover:text-pink-800">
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
      <?php else: ?>
        <a href="login.php"
           class="bg-pink-500 text-white px-3 py-2 rounded-lg hover:bg-pink-600">
          Login
        </a>
      <?php endif; ?>

    </div>
  </div>
</nav>

  <main class="flex-1 max-w-5xl mx-auto px-4 py-8">
    <?php if ($flash_success): ?>
      <div class="mb-4 p-3 bg-green-100 border border-green-300 text-green-800 rounded"><?= htmlspecialchars($flash_success) ?></div>
    <?php endif; ?>
    <?php if ($flash_error): ?>
      <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded"><?= htmlspecialchars($flash_error) ?></div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
      <div class="text-center text-gray-600 mt-10">
        <p class="mb-4">Keranjang masih kosong 😔</p>
        <a href="produk.php" class="inline-block px-6 py-3 bg-pink-500 text-white rounded-lg shadow hover:bg-pink-600">Belanja Sekarang</a>
      </div>
    <?php else: ?>
      <div class="space-y-4">
        <?php foreach ($items as $it): 
          $img = resolve_image_path($it['img']);
        ?>
          <div class="bg-white shadow-md rounded-xl p-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
              <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($it['nama']) ?>" class="w-20 h-20 object-cover rounded-lg">
              <div>
                <h3 class="text-lg font-semibold text-pink-700"><?= htmlspecialchars($it['nama']) ?></h3>
                <p class="text-gray-600"><?= format_rupiah($it['harga']) ?></p>
                <p class="text-sm text-gray-500">Stok: <?= intval($it['stok']) ?></p>

                <div class="mt-2 flex items-center space-x-2">
                  <form method="post" class="inline">
                    <input type="hidden" name="action" value="change">
                    <input type="hidden" name="keranjang_id" value="<?= intval($it['keranjang_id']) ?>">
                    <input type="hidden" name="delta" value="-1">
                    <button type="submit" class="px-2 py-1 bg-pink-300 rounded hover:bg-pink-400">-</button>
                  </form>

                  <span class="px-3 py-1 bg-gray-100 rounded"><?= intval($it['qty']) ?></span>

                  <form method="post" class="inline">
                    <input type="hidden" name="action" value="change">
                    <input type="hidden" name="keranjang_id" value="<?= intval($it['keranjang_id']) ?>">
                    <input type="hidden" name="delta" value="1">
                    <button type="submit" class="px-2 py-1 bg-pink-300 rounded hover:bg-pink-400">+</button>
                  </form>

                  <form method="post" class="inline ml-3">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="keranjang_id" value="<?= intval($it['keranjang_id']) ?>">
                    <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                  </form>
                </div>
              </div>
            </div>

            <div class="text-right">
              <p class="text-gray-700 font-medium"><?= format_rupiah(intval($it['harga']) * intval($it['qty'])) ?></p>
              <small class="text-gray-500"><?= date("d M Y H:i", strtotime($it['tanggal'])) ?></small>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="bg-pink-100 p-4 rounded-xl mt-6 flex justify-between items-center">
          <div>
            <h3 class="text-lg font-semibold text-pink-700">Total: <?= format_rupiah($totalHarga) ?></h3>
            <p class="text-sm text-gray-600 mt-1"><?= $cartCount ?> item<?= $cartCount>1 ? 's' : '' ?></p>
          </div>
          <div class="flex items-center space-x-3">
            <form method="post" onsubmit="return confirm('Kosongkan keranjang?');">
              <input type="hidden" name="action" value="clear">
              <button type="submit" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Kosongkan</button>
            </form>

            <a href="checkout.php" class="px-6 py-3 bg-pink-500 text-white rounded-lg shadow hover:bg-pink-600">Checkout</a>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <footer class="bg-pink-100 text-pink-800 p-6 text-center">
    <p class="mb-2">Kontak: 082140867044</p>
    <p>Alamat: Jl. Mirah Raya, PPS</p>
  </footer>
</body>
</html>
