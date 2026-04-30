<?php
require_once 'config.php';

// Jika sudah login, redirect sesuai role
if (isset($_SESSION['id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit;
    } else {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ecommerce Toko Indah - Login</title>

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Icons -->
<link href='https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="min-h-screen bg-gradient-to-br from-pink-100 to-pink-200 flex items-center justify-center p-4">

<!-- Toast Notification -->
<?php if (isset($_SESSION['notif'])): ?>
<div class="fixed top-5 right-5 bg-white shadow-lg rounded-xl px-4 py-3 flex items-center gap-2 
<?= $_SESSION['notif']['type'] === 'success' ? 'border-l-4 border-green-500' : 'border-l-4 border-red-500' ?>">
    <i class='bx <?= $_SESSION['notif']['type'] === 'success' ? 'bx-check-circle text-green-500' : 'bx-x-circle text-red-500' ?> text-xl'></i>
    <span class="text-sm"><?= htmlspecialchars($_SESSION['notif']['msg']); ?></span>
</div>
<script>
setTimeout(() => {
    document.querySelectorAll('.fixed').forEach(el => el.remove());
}, 3500);
</script>
<?php unset($_SESSION['notif']); endif; ?>

<div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-6">

    <h1 class="text-2xl font-bold text-center text-pink-600 mb-6">
        Ecommerce Toko Indah
    </h1>

    <!-- Switch Button -->
    <div class="flex bg-pink-100 rounded-full p-1 mb-6">
        <button id="btnLogin" class="w-1/2 py-2 rounded-full bg-pink-500 text-white font-semibold">
            Login
        </button>
        <button id="btnRegister" class="w-1/2 py-2 rounded-full text-pink-600 font-semibold">
            Register
        </button>
    </div>

    <!-- LOGIN FORM -->
    <form action="api/masuk.php" method="POST" class="login-form space-y-4">

        <?php if(isset($_GET['error'])): ?>
        <div class="bg-red-100 text-red-600 text-sm p-3 rounded-xl">
            <?php
            if($_GET['error'] == 'wrong_password') echo "Password salah!";
            elseif($_GET['error'] == 'user_not_found') echo "Username tidak ditemukan!";
            else echo "Terjadi kesalahan!";
            ?>
        </div>
        <?php endif; ?>

        <div>
            <input type="text" name="username" placeholder="Username" required
                class="w-full px-4 py-3 rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-400">
        </div>

        <div class="relative">
            <input type="password" name="password" placeholder="Password" required
                class="password-input w-full px-4 py-3 rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-400">
            <i class='bx bx-hide toggle-password absolute right-4 top-3 text-xl cursor-pointer'></i>
        </div>

        <button type="submit"
            class="w-full py-3 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-xl">
            Login
        </button>

        <div class="text-center pt-4">
            <p class="text-sm text-gray-500 mb-2">Login with Google</p>
            <a href="api/google-login.php"
               class="inline-flex items-center justify-center w-12 h-12 rounded-full border hover:bg-gray-100">
                <i class="fa-brands fa-google text-lg"></i>
            </a>
        </div>
    </form>

    <!-- REGISTER FORM -->
    <form action="api/daftar.php" method="POST" class="register-form space-y-4 hidden">

        <input type="text" name="username" placeholder="Username" required
            class="w-full px-4 py-3 rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-400">

        <input type="email" name="email" placeholder="Email" required
            class="w-full px-4 py-3 rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-400">

        <input type="text" name="no_hp" placeholder="No HP" required
            class="w-full px-4 py-3 rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-400">

        <input type="text" name="alamat" placeholder="Alamat" required
            class="w-full px-4 py-3 rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-400">

        <div class="relative">
            <input type="password" name="password" placeholder="Password" required
                class="password-input w-full px-4 py-3 rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-400">
            <i class='bx bx-hide toggle-password absolute right-4 top-3 text-xl cursor-pointer'></i>
        </div>

        <button type="submit"
            class="w-full py-3 bg-pink-500 hover:bg-pink-600 text-white font-semibold rounded-xl">
            Register
        </button>

        <div class="text-center pt-4">
            <p class="text-sm text-gray-500 mb-2">Register with Google</p>
            <a href="api/google-login.php"
               class="inline-flex items-center justify-center w-12 h-12 rounded-full border hover:bg-gray-100">
                <i class="fa-brands fa-google text-lg"></i>
            </a>
        </div>
    </form>

</div>

<!-- SCRIPT -->
<script>
const btnLogin = document.getElementById('btnLogin');
const btnRegister = document.getElementById('btnRegister');
const loginForm = document.querySelector('.login-form');
const registerForm = document.querySelector('.register-form');

btnLogin.onclick = () => {
    btnLogin.classList.add('bg-pink-500','text-white');
    btnRegister.classList.remove('bg-pink-500','text-white');
    btnRegister.classList.add('text-pink-600');
    loginForm.classList.remove('hidden');
    registerForm.classList.add('hidden');
};

btnRegister.onclick = () => {
    btnRegister.classList.add('bg-pink-500','text-white');
    btnLogin.classList.remove('bg-pink-500','text-white');
    btnLogin.classList.add('text-pink-600');
    registerForm.classList.remove('hidden');
    loginForm.classList.add('hidden');
};

// Toggle password
document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.onclick = () => {
        const input = icon.previousElementSibling;
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('bx-show');
        icon.classList.toggle('bx-hide');
    };
});
</script>

</body>
</html>
