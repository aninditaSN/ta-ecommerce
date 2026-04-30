<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ecommerce Toko Indah</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="bg-pink-50 min-h-screen flex flex-col font-poppins">

<!-- Navbar -->
<nav class="bg-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
    <h1 class="text-2xl font-bold text-pink-600">Toko Indah</h1>

    <div class="flex items-center space-x-6">
        <a href="riwayat.php" class="text-pink-600 hover:text-pink-800">Riwayat</a>

        <?php if (isset($_SESSION['id'])): ?>
            <span class="text-pink-600">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></span>
            <a href="logout.php" 
               class="flex items-center space-x-1 text-white bg-red-500 px-4 py-2 rounded-lg shadow-md hover:bg-red-600 transition">
                <i class='bx bx-log-out text-xl'></i>
                <span>Logout</span>
            </a>
        <?php else: ?>
            <a href="login.php" 
               class="flex items-center space-x-1 text-white bg-pink-500 px-4 py-2 rounded-lg shadow-md hover:bg-pink-600 transition">
                <i class='bx bx-log-in text-xl'></i>
                <span>Login</span>
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- Konten utama -->
<main class="flex-1">
    <!-- Carousel / Banner -->
    <div class="relative w-full 
                h-[220px] sm:h-[320px] md:h-[420px] lg:h-[500px]
                overflow-hidden rounded-xl mx-auto mt-8 max-w-6xl shadow-lg">

        <!-- Slide 1 -->
        <div class="absolute inset-0 transition-opacity duration-700 ease-in-out opacity-100" id="slide1">
            <img src="img/posterr.jpg"
                 class="w-full h-full object-contain md:object-cover rounded-xl"
                 alt="Banner 1">

            <div class="absolute bottom-4 left-4 md:bottom-8 md:left-8 
                        bg-pink-600 bg-opacity-70 p-3 md:p-4 
                        rounded-lg text-white max-w-[90%]">
                <h2 class="text-lg md:text-2xl font-bold">
                    Nikmati Kue Tradisional Lezat
                </h2>
                <p class="text-sm md:text-base">
                    Temukan kue favoritmu sekarang!
                </p>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none" id="slide2">
            <img src="img/poster2.jpg"
                 class="w-full h-full object-contain md:object-cover rounded-xl"
                 alt="Banner 2">

            <div class="absolute bottom-4 left-4 md:bottom-8 md:left-8 
                        bg-pink-600 bg-opacity-70 p-3 md:p-4 
                        rounded-lg text-white max-w-[90%]">
                <h2 class="text-lg md:text-2xl font-bold">
                    Promo Spesial Minggu Ini!
                </h2>
                <p class="text-sm md:text-base">
                    Dapatkan diskon menarik untuk setiap pembelian.
                </p>
            </div>
        </div>

        <!-- Navigasi Carousel -->
        <button id="prev"
            class="absolute top-1/2 left-4 -translate-y-1/2 
                   bg-pink-600 text-white p-2 rounded-full shadow 
                   hover:bg-pink-700 z-10">
            <i class='bx bx-chevron-left text-2xl'></i>
        </button>

        <button id="next"
            class="absolute top-1/2 right-4 -translate-y-1/2 
                   bg-pink-600 text-white p-2 rounded-full shadow 
                   hover:bg-pink-700 z-10">
            <i class='bx bx-chevron-right text-2xl'></i>
        </button>
    </div>

    <!-- Tombol Lihat Produk -->
    <div class="flex justify-center mt-8">
        <a href="produk.php"
           class="bg-pink-500 text-white px-6 py-3 rounded-lg 
                  shadow-lg hover:bg-pink-600 text-lg font-semibold">
            Lihat Produk
        </a>
    </div>
</main>


<!-- Footer -->
<footer class="bg-pink-100 text-pink-800 p-6 mt-12 text-center">
    <p class="mb-2">Kontak: 082140867044</p>
    <p>Alamat: Jl. Mirah Raya, PPS</p>
    <p class="mt-2">&copy; 2025 Toko Indah. All rights reserved.</p>
</footer>

<!-- Carousel Script -->
<script>
const slides = [document.getElementById('slide1'), document.getElementById('slide2')];
let current = 0;

function showSlide(index) {
    slides.forEach((slide, i) => {
        if (i === index) {
            slide.classList.remove('opacity-0', 'pointer-events-none');
            slide.classList.add('opacity-100');
        } else {
            slide.classList.remove('opacity-100');
            slide.classList.add('opacity-0', 'pointer-events-none');
        }
    });
}

document.getElementById('next').addEventListener('click', () => {
    current = (current + 1) % slides.length;
    showSlide(current);
});

document.getElementById('prev').addEventListener('click', () => {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
});

// Inisialisasi slide pertama
showSlide(0);
</script>

</body>
</html>
