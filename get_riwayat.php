<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['id'])) exit('Belum login.');

$user_id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM pesanan WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pesanan_result = $stmt->get_result();
$stmt->close();

if ($pesanan_result->num_rows > 0):
  while ($pesanan = $pesanan_result->fetch_assoc()):

    // ===== HITUNG ONGKIR & TOTAL =====
    $ongkir = ($pesanan['metode_pengambilan'] === 'diantar') ? 5000 : 0;
    $total_keseluruhan = (int)$pesanan['total'];
    $total_produk = $total_keseluruhan - $ongkir;
?>
  <div class="bg-white shadow-lg rounded-xl p-6 mb-4">

    <div class="flex justify-between items-center mb-3">
      <h3 class="font-semibold text-lg text-pink-700">
        Pesanan #<?= $pesanan['id'] ?>
      </h3>
      <span class="px-3 py-1 rounded-full text-white text-sm 
        <?= $pesanan['status'] === 'Diproses' ? 'bg-yellow-500' :
           ($pesanan['status'] === 'Dikirim' ? 'bg-blue-500' :
           ($pesanan['status'] === 'Selesai' ? 'bg-green-500' : 'bg-gray-400')) ?>">
        <?= htmlspecialchars($pesanan['status']) ?>
      </span>
    </div>

    <p class="text-gray-700 mb-1">
      <strong>Tanggal:</strong>
      <?= date('d M Y H:i', strtotime($pesanan['tanggal'])) ?>
    </p>

    <p class="text-gray-700 mb-1">
      <strong>Pembayaran:</strong>
      <?= ucfirst($pesanan['metode_pembayaran']) ?>
    </p>

    <p class="text-gray-700 mb-1">
      <strong>Metode Pengambilan:</strong>
      <?= ucfirst($pesanan['metode_pengambilan']) ?>
    </p>

    <?php if ($pesanan['metode_pengambilan'] === 'diantar'): ?>
      <p class="text-gray-700 mb-2">
        <strong>Alamat Pengiriman:</strong><br>
        <?= nl2br(htmlspecialchars($pesanan['alamat'])) ?>
      </p>
    <?php endif; ?>

    <hr class="my-3">

    <p class="text-gray-700 mb-1">
      <strong>Total Produk:</strong>
      Rp <?= number_format($total_produk, 0, ',', '.') ?>
    </p>

    <p class="text-gray-700 mb-1">
      <strong>Ongkir:</strong>
      Rp <?= number_format($ongkir, 0, ',', '.') ?>
    </p>

    <p class="text-pink-700 font-semibold mb-3">
      <strong>Total Keseluruhan:</strong>
      Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?>
    </p>

    <?php
    $stmt_detail = $conn->prepare("
      SELECT p.nama, d.qty, d.harga 
      FROM pesanan_detail d 
      JOIN produk p ON d.produk_id = p.id 
      WHERE d.pesanan_id = ?
    ");
    $stmt_detail->bind_param("i", $pesanan['id']);
    $stmt_detail->execute();
    $detail_result = $stmt_detail->get_result();
    ?>

    <table class="w-full border-t border-gray-200 mt-4 text-left">
      <thead>
        <tr class="text-gray-600">
          <th class="py-2">Produk</th>
          <th>Qty</th>
          <th>Harga</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($detail = $detail_result->fetch_assoc()): ?>
          <tr>
            <td class="py-2"><?= htmlspecialchars($detail['nama']) ?></td>
            <td><?= $detail['qty'] ?></td>
            <td>Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php $stmt_detail->close(); ?>

    <div class="mt-5 flex gap-3">
      <?php if ($pesanan['status'] === 'Dikirim' && !$pesanan['konfirmasi_selesai']): ?>
        <form method="POST" action="" class="flex-1">
          <input type="hidden" name="pesanan_id" value="<?= $pesanan['id'] ?>">
          <button type="submit" name="selesai"
            class="w-full bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg">
            Pesanan Diterima
          </button>
        </form>

      <?php elseif ($pesanan['status'] === 'Dikirim' && $pesanan['konfirmasi_selesai']): ?>
        <p class="text-green-600 font-semibold mt-2">
          Menunggu konfirmasi admin...
        </p>

      <?php elseif ($pesanan['status'] === 'Selesai'): ?>
        <a href="feedback.php?id=<?= $pesanan['id'] ?>"
           class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded text-sm font-semibold">
          Beri Ulasan
        </a>
        <p class="text-green-600 font-semibold mt-2">
          Pesanan telah selesai!
        </p>
      <?php endif; ?>
    </div>

  </div>
<?php
  endwhile;
else:
  echo "<p class='text-gray-600'>Belum ada pesanan yang dibuat.</p>";
endif;
?>
