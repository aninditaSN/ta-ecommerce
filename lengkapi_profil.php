<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id'];

$stmt = $conn->prepare("SELECT username, email, no_hp, alamat FROM users WHERE id=?");
$stmt->bind_param("i", $id_user);
$stmt->execute();

$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

// Jika user tidak ada di DB
if (!$user) {
    $_SESSION['notif'] = [
        'type' => 'error',
        'msg'  => 'Akun Anda tidak ditemukan. Silakan login ulang.'
    ];
    header("Location: login.php");
    exit;
}

// Ambil notifikasi dari session jika ada
$notif = $_SESSION['notif'] ?? null;
unset($_SESSION['notif']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lengkapi Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center p-4">

<?php if ($notif): ?>
<div id="toast" class="fixed top-5 right-5 z-50
    <?= $notif['type'] === 'success' ? 'bg-green-600' : 'bg-red-600'; ?>
    text-white px-5 py-3 rounded-lg shadow-md animate-fade-in">
    <?= htmlspecialchars($notif['msg']); ?>
</div>

<script>
    setTimeout(() => {
        let t = document.getElementById('toast');
        if(t) t.remove();
    }, 3000);
</script>
<?php endif; ?>

<div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-lg mx-4 border-2 border-pink-300">
    <h2 class="text-3xl font-bold text-pink-700 mb-2">Lengkapi Profil</h2>
    <p class="text-pink-500 mb-6">Silakan lengkapi data diri Anda sebelum melanjutkan.</p>

    <form action="proses_lengkapi_profil.php" method="POST" class="space-y-5">

        <div>
            <label class="block mb-1 text-pink-700 font-medium">Nama</label>
            <input type="text" value="<?= htmlspecialchars($user['username']); ?>" disabled
                   class="w-full border rounded-lg px-4 py-2 bg-pink-50 cursor-not-allowed">
        </div>

        <div>
            <label class="block mb-1 text-pink-700 font-medium">Email</label>
            <input type="email" value="<?= htmlspecialchars($user['email']); ?>" disabled
                   class="w-full border rounded-lg px-4 py-2 bg-pink-50 cursor-not-allowed">
        </div>

        <div>
            <label class="block mb-1 text-pink-700 font-medium">No. HP</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($user['no_hp']); ?>"
                   class="w-full border rounded-lg px-4 py-2 focus:border-pink-500 focus:ring-pink-500">
        </div>

        <div>
            <label class="block mb-1 text-pink-700 font-medium">Alamat Lengkap</label>
            <textarea name="alamat" rows="4"
                      class="w-full border rounded-lg px-4 py-2 focus:border-pink-500 focus:ring-pink-500"><?= htmlspecialchars($user['alamat']); ?></textarea>
        </div>

        <button class="w-full bg-pink-600 text-white py-3 rounded-lg font-semibold hover:bg-pink-700 transition">
            Simpan & Lanjutkan
        </button>

    </form>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
}
.animate-fade-in {
    animation: fade-in .3s ease-out;
}
</style>

</body>
</html>
