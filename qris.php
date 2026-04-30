<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Cek login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$display_name = $_SESSION['nama'] ?? '';

// Ambil pesanan_id dari URL
$pesanan_id = intval($_GET['id'] ?? 0);
if ($pesanan_id <= 0) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}

// Ambil data pesanan (pastikan milik user yang login)
$stmt = $conn->prepare("SELECT * FROM pesanan WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $pesanan_id, $user_id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pesanan) {
    echo "<script>alert('Pesanan tidak ditemukan atau bukan milik Anda!'); window.location='riwayat.php';</script>";
    exit;
}

// Format total
$total = number_format($pesanan['total'], 0, ',', '.');

// Ambil data pembayaran
$stmt_check = $conn->prepare("SELECT id, bukti, status FROM pembayaran WHERE pesanan_id = ?");
$stmt_check->bind_param("i", $pesanan_id);
$stmt_check->execute();
$pembayaran = $stmt_check->get_result()->fetch_assoc();
$stmt_check->close();

$existing_bukti = $pembayaran['bukti'] ?? null;
$status_pembayaran = $pembayaran['status'] ?? 'Belum Bayar';

// Upload bukti pembayaran
if (isset($_POST['upload'])) {
    if (!empty($_FILES['bukti']['name']) && $_FILES['bukti']['error'] === 0) {
        $targetDir = "uploads/bukti/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($_FILES["bukti"]["name"]));
        $targetFile = $targetDir . $fileName;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($imageFileType, $allowed)) {
            echo "<script>alert('Hanya format JPG, JPEG, atau PNG yang diperbolehkan!'); history.back();</script>";
            exit;
        }
        if ($_FILES["bukti"]["size"] > $maxSize) {
            echo "<script>alert('Ukuran file maksimal 2 MB!'); history.back();</script>";
            exit;
        }

        if (move_uploaded_file($_FILES["bukti"]["tmp_name"], $targetFile)) {
            // Pastikan entri pembayaran ada
            if (!$pembayaran) {
                $stmt_insert = $conn->prepare("INSERT INTO pembayaran (pesanan_id, metode, total, status, bukti) VALUES (?, 'qris', ?, 'Menunggu Konfirmasi', ?)");
                $stmt_insert->bind_param("ids", $pesanan_id, $pesanan['total'], $fileName);
                $stmt_insert->execute();
                $stmt_insert->close();
            } else {
                // Update pembayaran yang sudah ada
                $stmt_update = $conn->prepare("UPDATE pembayaran SET status='Menunggu Konfirmasi', bukti=?, tanggal_pembayaran=NOW() WHERE pesanan_id=?");
                $stmt_update->bind_param("si", $fileName, $pesanan_id);
                $stmt_update->execute();
                $stmt_update->close();
            }

            // Update status pesanan
            $stmt2 = $conn->prepare("UPDATE pesanan SET status='Diproses' WHERE id=?");
            $stmt2->bind_param("i", $pesanan_id);
            $stmt2->execute();
            $stmt2->close();

            // Tambah notifikasi
            $pesan_notif = "Bukti pembayaran QRIS untuk pesanan #" . $pesanan_id . " telah diunggah dan menunggu verifikasi.";
            $stmt3 = $conn->prepare("INSERT INTO notifikasi (user_id, pesan, status) VALUES (?, ?, 'baru')");
            $stmt3->bind_param("is", $user_id, $pesan_notif);
            $stmt3->execute();
            $stmt3->close();

            echo "<script>
                alert('Terima kasih! Bukti pembayaran berhasil diunggah dan sedang diverifikasi admin.');
                window.location='riwayat.php';
            </script>";
            exit;
        } else {
            echo "<script>alert('Gagal mengunggah bukti pembayaran. Coba lagi!');</script>";
        }
    } else {
        echo "<script>alert('Silakan pilih file bukti pembayaran terlebih dahulu!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran QRIS - Toko Indah</title>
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
    <a href="keranjang.php" class="text-pink-600 hover:text-pink-800 flex items-center">
      <i class='bx bx-cart text-2xl'></i><span class="ml-1">Keranjang</span>
    </a>
    <a href="riwayat.php" class="text-pink-600 hover:text-pink-800">Riwayat</a>

    <?php if ($display_name): ?>
      <span class="text-pink-600">Halo, <?= htmlspecialchars($display_name) ?></span>
      <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg flex items-center space-x-1">
        <i class='bx bx-log-out'></i><span>Logout</span>
      </a>
    <?php else: ?>
      <a href="login.php" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg flex items-center space-x-1">
        <i class='bx bx-log-in'></i><span>Login</span>
      </a>
    <?php endif; ?>
  </div>
</nav>

<!-- Konten Utama -->
<main class="flex-1 flex flex-col justify-center items-center text-center p-6">
  <div class="bg-white shadow-lg rounded-xl p-6 max-w-md w-full">
    <h2 class="text-2xl font-bold text-pink-700 mb-4">Pembayaran QRIS</h2>
    <p class="text-gray-700 mb-3">Silakan scan kode QR berikut untuk menyelesaikan pembayaran Anda.</p>
    <img src="img/qris_gopay.jpeg" alt="QRIS GoPay" class="w-64 mx-auto rounded-lg shadow-md mb-4">
    <p class="text-lg font-semibold text-pink-700">Total Bayar:</p>
    <p class="text-2xl font-bold text-pink-600 mb-6">Rp <?= $total ?></p>

    <?php if ($existing_bukti): ?>
      <p class="text-green-600 mb-4 font-medium">Anda sudah mengunggah bukti pembayaran.</p>
      <img src="uploads/bukti/<?= htmlspecialchars($existing_bukti) ?>" alt="Bukti Pembayaran" class="w-64 mx-auto rounded-lg shadow mb-4">
      <p class="text-gray-600 italic">Status: <?= htmlspecialchars($status_pembayaran) ?></p>
    <?php else: ?>
      <form method="POST" enctype="multipart/form-data" class="text-left">
        <label class="block text-gray-700 font-medium mb-2">Unggah Bukti Pembayaran:</label>
        <input type="file" name="bukti" accept="image/*" required class="w-full border p-2 rounded-lg mb-4">
        <button type="submit" name="upload" class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold px-6 py-3 rounded-lg shadow">
          Kirim Bukti Pembayaran
        </button>
      </form>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
