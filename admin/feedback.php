<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$feedback = $conn->query("
    SELECT 
        f.*, 
        u.username, 
        p.nama AS nama_produk,
        p.img AS img_produk
    FROM feedback f
    INNER JOIN users u ON f.user_id = u.id
    INNER JOIN produk p ON f.produk_id = p.id
    ORDER BY f.created_at DESC
");
?>

<main class="p-6 space-y-6 md:ml-64 transition-all">

  <div class="mb-6">
    <h2 class="text-3xl font-bold text-pink-600">💬 Feedback Konsumen</h2>
    <p class="text-gray-500 mt-1">Ulasan dan penilaian produk dari konsumen</p>
  </div>

  <div class="overflow-x-auto bg-white p-4 rounded-lg shadow">
    <table class="w-full text-sm border-collapse">
      <thead>
        <tr class="bg-pink-100 text-pink-700">
          <th class="p-3 text-left">Konsumen</th>
          <th class="p-3 text-left">Produk</th>
          <th class="p-3 text-center">Rating</th>
          <th class="p-3 text-left">Komentar</th>
          <th class="p-3 text-center">Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($feedback && $feedback->num_rows > 0): ?>
          <?php while($row = $feedback->fetch_assoc()): ?>
            <tr class="border-b hover:bg-pink-50">
              
              <!-- Konsumen -->
              <td class="p-3 font-semibold">
                <?= htmlspecialchars($row['username']) ?>
              </td>

              <!-- Produk -->
              <td class="p-3 flex items-center gap-3">
                <?php if ($row['img_produk']): ?>
                  <img 
                    src="../img/<?= htmlspecialchars($row['img_produk']) ?>" 
                    class="w-10 h-10 rounded-lg object-cover"
                  >
                <?php endif; ?>
                <span class="font-medium">
                  <?= htmlspecialchars($row['nama_produk']) ?>
                </span>
              </td>

              <!-- Rating -->
              <td class="p-3 text-center">
                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full font-semibold">
                  ⭐ <?= $row['rating'] ?>/5
                </span>
              </td>

              <!-- Komentar -->
              <td class="p-3 text-gray-700">
                <?= htmlspecialchars($row['komentar']) ?>
              </td>

              <!-- Tanggal -->
              <td class="p-3 text-center text-gray-500 text-xs">
                <?= date('d-m-Y H:i', strtotime($row['created_at'])) ?>
              </td>

            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center py-6 text-gray-500">
              Belum ada feedback dari konsumen.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<?php require_once 'includes/footer.php'; ?>
