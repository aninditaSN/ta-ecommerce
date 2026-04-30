<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$status_filter = $_GET['status'] ?? 'semua';
$where = ($status_filter === 'semua') ? '' : "WHERE p.status='$status_filter'";

$sql = "SELECT p.*, u.username 
        FROM pesanan p 
        JOIN users u ON p.user_id = u.id 
        $where 
        ORDER BY p.tanggal DESC";
$pesanan = $conn->query($sql);

if ($pesanan && $pesanan->num_rows > 0):
    while ($p = $pesanan->fetch_assoc()):

        // ===== HITUNG ONGKIR & TOTAL =====
        $ongkir = ($p['metode_pengambilan'] === 'diantar') ? 5000 : 0;
        $total_keseluruhan = (int)$p['total'];
        $total_produk = $total_keseluruhan - $ongkir;

        // Ambil data pembayaran
        $pay = $conn->query("
            SELECT * FROM pembayaran 
            WHERE pesanan_id = {$p['id']} 
            LIMIT 1
        ");
        $pembayaran = $pay && $pay->num_rows > 0 ? $pay->fetch_assoc() : null;
        $status_bayar = $pembayaran['status'] ?? 'Belum Bayar';
?>
    <div class="bg-white shadow-lg rounded-xl p-6 border border-pink-200 hover:shadow-2xl transition mb-4">

        <!-- Header -->
        <div class="flex items-center justify-between mb-2">
            <h4 class="text-lg font-bold text-pink-700">Pesanan #<?= $p['id'] ?></h4>
            <span class="px-3 py-1 rounded-full text-sm font-semibold
                <?= $p['status']==='Diproses'?'bg-yellow-100 text-yellow-700':
                   ($p['status']==='Dikirim'?'bg-blue-100 text-blue-700':
                   ($p['status']==='Selesai'?'bg-green-100 text-green-700':'bg-red-100 text-red-700')) ?>">
                <?= ucfirst($p['status']) ?>
            </span>
        </div>

        <!-- Informasi Konsumen -->
        <p><strong>Konsumen:</strong> <?= htmlspecialchars($p['username']) ?></p>
        <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($p['tanggal'])) ?></p>

        <p>
            <strong>Pembayaran:</strong>
            <?= ucfirst($p['metode_pembayaran']) ?>
            • <?= ucfirst($p['metode_pengambilan']) ?>
        </p>

        <?php if ($p['metode_pengambilan'] === 'diantar'): ?>
            <p class="mt-1">
                <strong>Alamat:</strong><br>
                <?= nl2br(htmlspecialchars($p['alamat'])) ?>
            </p>
        <?php endif; ?>

        <hr class="my-3">

        <!-- RINCIAN TOTAL -->
        <p><strong>Total Produk:</strong> Rp<?= number_format($total_produk, 0, ',', '.') ?></p>
        <p><strong>Ongkir:</strong> Rp<?= number_format($ongkir, 0, ',', '.') ?></p>
        <p class="text-pink-700 font-semibold">
            <strong>Total Keseluruhan:</strong> Rp<?= number_format($total_keseluruhan, 0, ',', '.') ?>
        </p>

        <!-- Status Pembayaran -->
        <div class="mt-3">
            <label class="text-sm font-medium text-gray-700">Status Pembayaran:</label>
            <select 
                class="ubah-status-bayar border rounded-lg px-2 py-1 mt-1"
                data-id="<?= $p['id'] ?>"
            >
                <option value="Belum Bayar" <?= $status_bayar=='Belum Bayar'?'selected':'' ?>>Belum Bayar</option>
                <option value="Menunggu Konfirmasi" <?= $status_bayar=='Menunggu Konfirmasi'?'selected':'' ?>>Menunggu Konfirmasi</option>
                <option value="Lunas" <?= $status_bayar=='Lunas'?'selected':'' ?>>Lunas</option>
                <option value="Batal" <?= $status_bayar=='Batal'?'selected':'' ?>>Batal</option>
            </select>
        </div>

        <?php if ($p['metode_pembayaran'] === 'qris'): ?>
            <button 
                class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded-lg mt-2"
                onclick="showBukti(<?= $p['id'] ?>)">
                📷 Lihat Bukti
            </button>
        <?php endif; ?>

        <!-- Detail Produk -->
        <div class="mt-3 pl-3 border-l-4 border-pink-300">
            <?php
            $items = $conn->query("
                SELECT pr.nama, pd.qty 
                FROM pesanan_detail pd 
                JOIN produk pr ON pd.produk_id = pr.id 
                WHERE pd.pesanan_id = {$p['id']}
            ");
            if ($items && $items->num_rows > 0) {
                echo "<ul class='list-disc ml-4 text-gray-700'>";
                while ($i = $items->fetch_assoc()) {
                    echo "<li>".htmlspecialchars($i['nama'])." <span class='text-sm text-gray-500'>(x{$i['qty']})</span></li>";
                }
                echo "</ul>";
            } else {
                echo "<p class='text-gray-500 italic'>Tidak ada detail produk.</p>";
            }
            ?>
        </div>

        <!-- Aksi Status -->
        <div class="mt-4 flex gap-2 flex-wrap">
            <?php if ($p['status'] === 'Diproses'): ?>
                <button class="btn-ubah-status bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg"
                        data-id="<?= $p['id'] ?>" data-aksi="kirim">🚚 Kirim</button>
                <button class="btn-ubah-status bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg"
                        data-id="<?= $p['id'] ?>" data-aksi="batal">❌ Batal</button>

            <?php elseif ($p['status'] === 'Dikirim'): ?>
                <span class="text-blue-700 font-semibold">🚚 Menunggu konfirmasi konsumen...</span>

            <?php elseif ($p['status'] === 'Selesai'): ?>
                <span class="text-green-700 font-semibold">✔️ Pesanan selesai</span>

            <?php elseif ($p['status'] === 'Batal'): ?>
                <span class="text-red-600 font-semibold">❌ Dibatalkan</span>
            <?php endif; ?>
        </div>

    </div>
<?php
    endwhile;
else:
    echo "<p class='text-gray-500 italic text-center'>Tidak ada pesanan.</p>";
endif;
?>
