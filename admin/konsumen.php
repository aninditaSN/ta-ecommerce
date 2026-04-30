<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Cek login admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle hapus konsumen
if (isset($_GET['hapus'])) {
    $hapus_id = intval($_GET['hapus']);
    $conn->query("DELETE FROM users WHERE id = $hapus_id AND role = 'konsumen'");
    header("Location: konsumen.php");
    exit;
}

// Pencarian konsumen
$search = $_GET['search'] ?? '';
$sql = "SELECT id, username, email, no_hp, alamat 
        FROM users 
        WHERE role='konsumen'
        AND (username LIKE '%$search%' OR email LIKE '%$search%')
        ORDER BY id DESC";
$result = $conn->query($sql);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<main class="p-6 space-y-6 md:ml-64 transition-all">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-pink-600">👩‍💼 Data Konsumen</h2>
        <form method="GET" class="flex gap-2">
            <input
                type="text"
                name="search"
                placeholder="Cari konsumen..."
                value="<?= htmlspecialchars($search) ?>"
                class="p-2 border rounded focus:ring-pink-400 focus:border-pink-400"
            >
            <button
                type="submit"
                class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded font-semibold">
                Cari
            </button>
        </form>
    </div>

    <!-- Tabel -->
    <div class="overflow-x-auto bg-white p-4 rounded-lg shadow">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-pink-100 text-pink-700">
                    <th class="p-3 text-center">No</th>
                    <th class="p-3 text-left">Username</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">No HP</th>
                    <th class="p-3 text-left">Alamat</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    $no = 1;
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr class="border-b hover:bg-pink-50">
                            <td class="p-3 text-center"><?= $no++ ?></td>
                            <td class="p-3 font-medium"><?= htmlspecialchars($row['username']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['no_hp'] ?? '-') ?></td>
                            <td class="p-3"><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
                            <td class="p-3 text-center">
                                <button
                                    class="detailBtn bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded"
                                    data-username="<?= htmlspecialchars($row['username']) ?>"
                                    data-email="<?= htmlspecialchars($row['email']) ?>"
                                    data-nohp="<?= htmlspecialchars($row['no_hp']) ?>"
                                    data-alamat="<?= htmlspecialchars($row['alamat']) ?>">
                                    Detail
                                </button>
                                <a
                                    href="?hapus=<?= $row['id'] ?>"
                                    onclick="return confirm('Yakin ingin menghapus konsumen ini?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded ml-2">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center py-4 text-gray-500'>Tidak ada konsumen.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</main>

<!-- Modal Detail -->
<div id="modalDetail" class="modal fixed inset-0 bg-black/50 justify-center items-center hidden">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h3 class="text-xl font-semibold text-pink-600 mb-4">Detail Konsumen</h3>
        <div id="detailContent" class="space-y-2 text-gray-700"></div>
        <div class="text-right mt-4">
            <button id="closeModal" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Tutup</button>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('modalDetail');
const detailBtns = document.querySelectorAll('.detailBtn');
const closeModal = document.getElementById('closeModal');
const detailContent = document.getElementById('detailContent');

detailBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        detailContent.innerHTML = `
            <p><strong>👤 Username:</strong> ${btn.dataset.username}</p>
            <p><strong>📧 Email:</strong> ${btn.dataset.email}</p>
            <p><strong>📱 No HP:</strong> ${btn.dataset.nohp || '-'}</p>
            <p><strong>🏠 Alamat:</strong> ${btn.dataset.alamat || '-'}</p>
        `;
        modal.classList.remove('hidden');
    });
});

closeModal.onclick = () => modal.classList.add('hidden');
</script>

<?php include 'includes/footer.php'; ?>
