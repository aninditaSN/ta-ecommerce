<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$query = "SELECT * FROM produk ORDER BY id DESC";
$result = $conn->query($query);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main class="p-6 space-y-6 md:ml-64 transition-all">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-pink-600">🧁 Data Produk</h2>
    <button id="btnTambah" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg font-semibold">
      + Tambah Produk
    </button>
  </div>

  <div class="overflow-x-auto bg-white p-4 rounded-lg shadow">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-pink-100 text-pink-700">
          <th class="p-3">Gambar</th>
          <th class="p-3">Nama</th>
          <th class="p-3">Kategori</th>
          <th class="p-3">Harga</th>
          <th class="p-3">Stok</th>
          <th class="p-3">Deskripsi</th>
          <th class="p-3 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr class="border-b hover:bg-pink-50">
          <td class="p-3">
            <?php if ($row['img']): ?>
              <img src="../img/<?= htmlspecialchars($row['img']) ?>?v=<?= time() ?>" class="w-16 h-16 rounded-lg object-cover">
            <?php else: ?>
              <span class="text-gray-400 italic">No image</span>
            <?php endif; ?>
          </td>
          <td class="p-3 font-semibold"><?= htmlspecialchars($row['nama']) ?></td>
          <td class="p-3"><?= htmlspecialchars($row['kategori']) ?></td>
          <td class="p-3">Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
          <td class="p-3"><?= $row['stok'] ?></td>
          <td class="p-3 text-sm text-gray-600"><?= substr($row['deskripsi'], 0, 40) ?>...</td>
          <td class="p-3 text-center">
            <button
              class="editBtn bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded"
              data-id="<?= $row['id'] ?>"
              data-nama="<?= htmlspecialchars($row['nama']) ?>"
              data-kategori="<?= htmlspecialchars($row['kategori']) ?>"
              data-harga="<?= $row['harga'] ?>"
              data-stok="<?= $row['stok'] ?>"
              data-deskripsi="<?= htmlspecialchars($row['deskripsi']) ?>"
              data-img="<?= htmlspecialchars($row['img']) ?>">
              Edit
            </button>
            <a href="produk_hapus.php?id=<?= $row['id'] ?>"
               onclick="return confirm('Yakin hapus produk ini?')"
               class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
              Hapus
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</main>

<!-- Modal Tambah -->
<div id="modalTambah" class="modal fixed inset-0 bg-black/50 flex justify-center items-center hidden z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-96">
    <h3 class="text-xl font-semibold text-pink-600 mb-4">Tambah Produk</h3>
    <form action="produk_tambah_proses.php" method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="text" name="nama" placeholder="Nama Produk" required class="w-full p-2 border rounded">
      <input type="text" name="kategori" placeholder="Kategori" required class="w-full p-2 border rounded">
      <input type="number" name="harga" placeholder="Harga" required class="w-full p-2 border rounded">
      <input type="number" name="stok" placeholder="Stok" required class="w-full p-2 border rounded">
      <textarea name="deskripsi" placeholder="Deskripsi" class="w-full p-2 border rounded"></textarea>
      <input type="file" name="img" accept="image/*" class="w-full p-2 border rounded">
      <div class="flex justify-end gap-2 mt-4">
        <button type="button" id="closeTambah" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</button>
        <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="modal fixed inset-0 bg-black/50 flex justify-center items-center hidden z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-96">
    <h3 class="text-xl font-semibold text-blue-600 mb-4">Edit Produk</h3>
    <form action="produk_edit_proses.php" method="POST" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="id" id="edit_id">
      <input type="text" name="nama" id="edit_nama" required class="w-full p-2 border rounded">
      <input type="text" name="kategori" id="edit_kategori" required class="w-full p-2 border rounded">
      <input type="number" name="harga" id="edit_harga" required class="w-full p-2 border rounded">
      <input type="number" name="stok" id="edit_stok" required class="w-full p-2 border rounded">
      <textarea name="deskripsi" id="edit_deskripsi" class="w-full p-2 border rounded"></textarea>
      <p class="text-sm text-gray-500">Gambar sebelumnya: <span id="edit_gambar_nama"></span></p>
      <input type="file" name="img" accept="image/*" class="w-full p-2 border rounded">
      <div class="flex justify-end gap-2 mt-4">
        <button type="button" id="closeEdit" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</button>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Perbarui</button>
      </div>
    </form>
  </div>
</div>

<script>
const modalTambah = document.getElementById('modalTambah');
const modalEdit = document.getElementById('modalEdit');

document.getElementById('btnTambah').onclick = () => modalTambah.classList.remove('hidden');
document.getElementById('closeTambah').onclick = () => modalTambah.classList.add('hidden');
document.getElementById('closeEdit').onclick = () => modalEdit.classList.add('hidden');

document.querySelectorAll('.editBtn').forEach(btn => {
  btn.addEventListener('click', () => {
    modalEdit.classList.remove('hidden');
    document.getElementById('edit_id').value = btn.dataset.id;
    document.getElementById('edit_nama').value = btn.dataset.nama;
    document.getElementById('edit_kategori').value = btn.dataset.kategori;
    document.getElementById('edit_harga').value = btn.dataset.harga;
    document.getElementById('edit_stok').value = btn.dataset.stok;
    document.getElementById('edit_deskripsi').value = btn.dataset.deskripsi;
    document.getElementById('edit_gambar_nama').textContent = btn.dataset.img || 'Tidak ada';
  });
});
</script>

<?php include 'includes/footer.php'; ?>
