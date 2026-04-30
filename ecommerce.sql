-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 05:50 AM
-- Server version: 10.4.18-MariaDB
-- PHP Version: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `pesanan_id`, `produk_id`, `rating`, `komentar`, `created_at`) VALUES
(1, 2, 1, 1, 5, 'enak kenyal manis', '2025-12-17 10:22:18'),
(2, 2, 2, 2, 5, 'enak manis', '2025-12-17 11:27:08'),
(3, 2, 2, 3, 5, 'mantap', '2025-12-17 11:27:19'),
(4, 2, 2, 4, 5, 'enak', '2025-12-17 11:27:28'),
(5, 2, 4, 1, 5, 'enak', '2025-12-17 14:12:36'),
(6, 2, 5, 2, 5, 'enak', '2026-01-21 07:51:49');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `status` enum('baru','dibaca') DEFAULT 'baru',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `user_id`, `pesan`, `status`, `dibuat_pada`) VALUES
(1, 2, 'Pesanan baru #1 dengan total Rp 20.000', 'baru', '2025-12-17 10:18:25'),
(2, 2, 'Pesanan #1 telah dikonfirmasi selesai oleh konsumen.', 'baru', '2025-12-17 10:21:57'),
(3, 2, 'Pesanan baru #2 dengan total Rp 16.000', 'baru', '2025-12-17 11:25:14'),
(4, 2, 'Pesanan #2 telah dikonfirmasi selesai oleh konsumen.', 'baru', '2025-12-17 11:26:50'),
(5, 2, 'Pesanan baru #3 dengan total Rp 26.000', 'baru', '2025-12-17 12:08:03'),
(6, 2, 'Pesanan baru #4 dengan total Rp 2.000', 'baru', '2025-12-17 14:12:06'),
(7, 2, 'Pesanan #4 telah dikonfirmasi selesai oleh konsumen.', 'baru', '2025-12-17 14:12:22'),
(8, 2, 'Pesanan baru #5 dengan total Rp 3.000', 'baru', '2025-12-18 12:19:00'),
(9, 2, 'Pesanan baru #6 dengan total Rp 5.000', 'baru', '2025-12-18 14:01:21'),
(10, 2, 'Pesanan #6 telah dikonfirmasi selesai oleh konsumen.', 'baru', '2025-12-18 14:07:56'),
(11, 2, 'Pesanan baru #7 dengan total Rp 8.000', 'baru', '2025-12-28 14:11:40'),
(12, 2, 'Pesanan #5 telah dikonfirmasi selesai oleh konsumen.', 'baru', '2026-01-21 07:51:39'),
(13, 2, 'Pesanan baru #8 dengan total Rp 26.000', 'baru', '2026-01-21 08:17:00'),
(14, 2, 'Bukti pembayaran QRIS untuk pesanan #8 telah diunggah dan menunggu verifikasi.', 'baru', '2026-01-21 08:17:10'),
(15, 2, 'Pesanan #8 telah dikonfirmasi selesai oleh konsumen.', 'baru', '2026-01-21 08:19:53'),
(16, 2, 'Pesanan baru #9 dengan total Rp 11.000', 'baru', '2026-01-21 08:28:04'),
(17, 2, 'Bukti pembayaran QRIS untuk pesanan #9 telah diunggah dan menunggu verifikasi.', 'baru', '2026-01-21 08:28:15'),
(18, 2, 'Pesanan #3 telah dikonfirmasi selesai oleh konsumen.', 'baru', '2026-01-21 09:18:15'),
(19, 2, 'Pesanan baru #10 dengan total Rp 5.000', 'baru', '2026-01-21 09:20:01'),
(20, 2, 'Pesanan baru #11 dengan total Rp 10.000', 'baru', '2026-01-21 09:20:41'),
(21, 2, 'Bukti pembayaran QRIS untuk pesanan #11 telah diunggah dan menunggu verifikasi.', 'baru', '2026-01-21 09:20:59'),
(22, 1, 'Pesanan baru #12 dengan total Rp 2.000', 'baru', '2026-01-21 09:58:16'),
(23, 2, 'Pesanan baru #14 dengan total Rp 3.000', 'baru', '2026-01-26 03:35:13'),
(24, 2, 'Pesanan baru #15 dengan total Rp 8.000', 'baru', '2026-01-26 03:35:59');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `metode` enum('cash','qris') NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` enum('Belum Bayar','Menunggu Konfirmasi','Lunas','Batal') DEFAULT 'Belum Bayar',
  `bukti` varchar(255) DEFAULT NULL,
  `tanggal_pembayaran` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `pesanan_id`, `metode`, `total`, `status`, `bukti`, `tanggal_pembayaran`) VALUES
(1, 1, 'cash', '20000.00', 'Lunas', NULL, '2025-12-17 10:18:25'),
(2, 2, 'cash', '16000.00', 'Lunas', NULL, '2025-12-17 11:25:14'),
(3, 3, 'cash', '26000.00', 'Lunas', NULL, '2025-12-17 12:08:03'),
(4, 4, 'cash', '2000.00', 'Lunas', NULL, '2025-12-17 14:12:06'),
(5, 5, 'cash', '3000.00', 'Menunggu Konfirmasi', NULL, '2025-12-18 12:19:00'),
(6, 6, 'cash', '5000.00', 'Belum Bayar', NULL, '2025-12-18 14:01:21'),
(7, 7, 'cash', '8000.00', 'Belum Bayar', NULL, '2025-12-28 14:11:40'),
(8, 8, 'qris', '26000.00', 'Lunas', '1768983430_ChatGPTImageDec10202502_37_58AM.png', '2026-01-21 08:17:10'),
(9, 9, 'qris', '11000.00', 'Menunggu Konfirmasi', '1768984095_ChatGPTImageDec10202502_37_58AM.png', '2026-01-21 08:28:15'),
(10, 10, 'cash', '5000.00', 'Belum Bayar', NULL, '2026-01-21 09:20:01'),
(11, 11, 'qris', '10000.00', 'Menunggu Konfirmasi', '1768987259_ChatGPTImageDec10202502_37_58AM.png', '2026-01-21 09:20:59'),
(12, 12, 'cash', '2000.00', 'Belum Bayar', NULL, '2026-01-21 09:58:16'),
(13, 14, 'cash', '3000.00', 'Belum Bayar', NULL, '2026-01-26 03:35:13'),
(14, 15, 'qris', '8000.00', 'Menunggu Konfirmasi', NULL, '2026-01-26 03:35:59');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `alamat` text DEFAULT NULL,
  `metode_pembayaran` enum('cash','qris') DEFAULT 'cash',
  `metode_pengambilan` enum('diantar','ambil') DEFAULT 'ambil',
  `status` enum('Diproses','Dikirim','Selesai','Batal') DEFAULT 'Diproses',
  `konfirmasi_selesai` tinyint(1) DEFAULT 0,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `user_id`, `total`, `alamat`, `metode_pembayaran`, `metode_pengambilan`, `status`, `konfirmasi_selesai`, `tanggal`) VALUES
(1, 2, '20000.00', '', 'cash', 'ambil', 'Selesai', 1, '2025-12-17 10:18:25'),
(2, 2, '16000.00', '', 'cash', 'ambil', 'Selesai', 1, '2025-12-17 11:25:14'),
(3, 2, '26000.00', '', 'cash', 'ambil', 'Selesai', 1, '2025-12-17 12:08:03'),
(4, 2, '2000.00', '', 'cash', 'ambil', 'Selesai', 1, '2025-12-17 14:12:06'),
(5, 2, '3000.00', '', 'cash', 'ambil', 'Selesai', 1, '2025-12-18 12:19:00'),
(6, 2, '5000.00', '', 'cash', 'ambil', 'Selesai', 1, '2025-12-18 14:01:21'),
(7, 2, '8000.00', '', 'cash', 'ambil', 'Diproses', 0, '2025-12-28 14:11:40'),
(8, 2, '26000.00', 'jl.mirah v no 6. pps', 'qris', 'diantar', 'Selesai', 1, '2026-01-21 08:17:00'),
(9, 2, '11000.00', 'jl. alun alun no 08. pps', 'qris', 'diantar', 'Diproses', 0, '2026-01-21 08:28:04'),
(10, 2, '5000.00', '', 'cash', 'ambil', 'Diproses', 0, '2026-01-21 09:20:01'),
(11, 2, '10000.00', 'dinari no 06', 'qris', 'diantar', 'Diproses', 0, '2026-01-21 09:20:41'),
(12, 1, '2000.00', '', 'cash', 'ambil', 'Diproses', 0, '2026-01-21 09:58:16'),
(14, 2, '3000.00', '', 'cash', 'ambil', 'Diproses', 0, '2026-01-26 03:35:13'),
(15, 2, '8000.00', 'pps', 'qris', 'diantar', 'Diproses', 0, '2026-01-26 03:35:59');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_detail`
--

CREATE TABLE `pesanan_detail` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `harga` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pesanan_detail`
--

INSERT INTO `pesanan_detail` (`id`, `pesanan_id`, `produk_id`, `qty`, `harga`) VALUES
(1, 1, 1, 10, '2000.00'),
(2, 2, 2, 2, '3000.00'),
(3, 2, 3, 2, '2000.00'),
(4, 2, 4, 2, '3000.00'),
(5, 3, 1, 1, '2000.00'),
(6, 3, 2, 1, '3000.00'),
(7, 3, 3, 1, '2000.00'),
(8, 3, 4, 2, '3000.00'),
(9, 3, 5, 2, '3000.00'),
(10, 3, 6, 2, '3500.00'),
(11, 4, 1, 1, '2000.00'),
(12, 5, 2, 1, '3000.00'),
(13, 6, 3, 1, '2000.00'),
(14, 6, 4, 1, '3000.00'),
(15, 7, 1, 4, '2000.00'),
(16, 8, 2, 1, '3000.00'),
(17, 8, 3, 3, '2000.00'),
(18, 8, 4, 4, '3000.00'),
(19, 9, 2, 2, '3000.00'),
(20, 10, 2, 1, '3000.00'),
(21, 10, 3, 1, '2000.00'),
(22, 11, 3, 1, '2000.00'),
(23, 11, 4, 1, '3000.00'),
(24, 12, 1, 1, '2000.00'),
(25, 14, 2, 1, '3000.00'),
(26, 15, 2, 1, '3000.00');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `harga`, `stok`, `deskripsi`, `img`) VALUES
(1, 'Kue Lapis', 'Kue Basah', 2000, 0, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'lapis.png'),
(2, 'Klepon', 'Kue Basah', 3000, 387, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'kleponn.png'),
(3, 'Onde Onde', 'Kue Basah', 2000, 377, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'onde.png'),
(4, 'Cenil', 'Kue Basah', 3000, 380, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'cenil.png'),
(5, 'Bikang', 'Kue Basah', 3000, 398, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'bikang.png'),
(6, 'Risol Sayur', 'Kue Basah', 3500, 398, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'risolsayur.png'),
(7, 'Risol Mayo', 'Kue Basah', 3500, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'risolmayo.png'),
(8, 'Nagasari', 'Kue Basah', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'nagasari.png'),
(9, 'Serabi', 'Kue Basah', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'serabi.png'),
(10, 'Apem', 'Kue Basah', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'apem.png'),
(11, 'Getuk Lindri', 'Kue Basah', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'gethuk.png'),
(12, 'Putu Ayu', 'Kue Basah', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'putu.png'),
(13, 'Wajik Ketan', 'Kue Basah', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'wajik.png'),
(14, 'Lemper Ayam', 'Kue Basah', 2500, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'lemper.png'),
(15, 'Arem Arem', 'Kue Basah', 2500, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'arem.png'),
(16, 'Talam', 'Kue Basah', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'talam.png'),
(17, 'Pukis', 'Kue Basah', 1500, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'pukis.png'),
(18, 'Pastel Sayur', 'Kue Basah', 3500, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'pastel.png'),
(19, 'Kue Lumpur Kentang', 'Kue Basah', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'kuelumpurkentang.png'),
(20, 'Bolu Kukus', 'Kue Basah', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'bolu.png'),
(21, 'Lupis', 'Kue Basah', 4000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'lupis.png'),
(22, 'Roti Cumcum', 'Kue Basah', 4000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'cumcum.png'),
(23, 'Lemet', 'Kue Basah', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'lemet.png'),
(24, 'Kembang Goyang', 'Kue Kering', 20000, 400, '1 pack✨.', 'kembang.png'),
(25, 'Cucur', 'Kue Basah', 1500, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'cucur.png'),
(26, 'Enting Enting Kacang', 'Kue Kering', 10000, 400, '1 pack✨.', 'enting.png'),
(27, 'Semprit', 'Kue Kering', 15000, 400, '250 gram✨.', 'semprit.png'),
(28, 'Kuping Gajah', 'Kue Kering', 15000, 400, '250 gram✨.', 'kuping.png'),
(29, 'Sagon', 'Kue Kering', 13500, 400, '250 gram✨.', 'sagun.png'),
(30, 'Kacang Telur', 'Kue Kering', 13000, 400, '250 gram✨.', 'kacang.png'),
(31, 'Rempeyek', 'Kue Kering', 10000, 400, '1 pack✨.', 'peyek.png'),
(32, 'Semprong', 'Kue Kering', 15000, 400, '1 pack✨.', 'semprong.png'),
(33, 'Beras Kencur', 'Minuman', 8000, 400, 'Jika beli lebih dari 5 botol akan ada bonus produk✨.', 'beraskencur.png'),
(34, 'Kunir Asem', 'Minuman', 8000, 400, 'Jika beli lebih dari 5 botol akan ada bonus produk.', 'kunir.png'),
(35, 'Sinom', 'Minuman', 8000, 400, 'Jika beli lebih dari 5 botol akan ada bonus produk✨.', 'sinom.png'),
(36, 'Temulawak', 'Minuman', 8000, 400, 'Jika beli lebih dari 5 botol akan ada bonus produk✨.', 'temulawak.png'),
(37, 'Susu Kedelai', 'Minuman', 6000, 400, 'Jika beli lebih dari 5 botol akan ada bonus produk✨.', 'kedelai.png'),
(38, 'Ote Ote', 'Gorengan', 1000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'oteote.png'),
(39, 'Dadar Jagung', 'Gorengan', 1000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'dadarjagung.png'),
(40, 'Tahu Isi', 'Gorengan', 1000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'tahuisi.png'),
(41, 'Tempe Goreng/Mendoan', 'Gorengan', 1000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'tempegoreng.png'),
(42, 'Pisang Goreng', 'Gorengan', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'pisanggoreng.png'),
(43, 'Pisang Molen', 'Gorengan', 1000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'pisangmolen.png'),
(44, 'Perkedel', 'Gorengan', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'perkedel.png'),
(45, 'Tahu Walik', 'Gorengan', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'tahuwalik.png'),
(46, 'Martabak Mie', 'Gorengan', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'martabakmie.png'),
(47, 'Donat Gula', 'Gorengan', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'donatgula.png'),
(48, 'Donat Coklat', 'Gorengan', 3000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'donatcoklat.png'),
(49, 'Nasi Kuning', 'Aneka Nasi', 8000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'nasikuning.png'),
(50, 'Nasi Krawu', 'Aneka Nasi', 10000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'nasikrawu.png'),
(51, 'Nasi Campur', 'Aneka Nasi', 10000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'nasicampur.png'),
(52, 'Nasi Rendang', 'Aneka Nasi', 10000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'nasirendang.png'),
(53, 'Dadar Gulung', 'Kue Basah', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'dadargulung.png'),
(54, 'Kue Lumpur Lapindo', 'Kue Basah', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', 'kuelumpurlapindo.png'),
(56, 'Pudding', 'Kue Basah', 2000, 400, 'Jika beli lebih dari 1 lusin akan ada bonus produk✨.', '1765874351_pudding.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `role` enum('admin','konsumen') DEFAULT 'konsumen'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `no_hp`, `alamat`, `role`) VALUES
(1, 'admin', 'admintoko@gmail.com', '$2y$10$ZMVgicrzak8sxiF3xOF57OcyqT4xZM4NWoWhJwLuIWQK4raFxjvgS', '081330749831', 'Jl.Emerald no 12. PPS', 'admin'),
(2, '21-080_ Anindita', 'aninditaseptian04@gmail.com', NULL, '0821408675', 'jl mirah v no 6 pps', 'konsumen'),
(3, 'septian', 'septian@gmail.com', '$2y$10$7.1DBRa1evBX13nJsvqA1eTJML/DOoSdDv9opZOeRnNLp8GoZzT56', '0821408675', 'Jawa Timur', 'konsumen'),
(7, 'candra wibowo', 'candra.w1510@gmail.com', NULL, '088235516854', 'Dsn Patran Ds Mangunan Kec Kabuh Jombang', 'konsumen');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_produk` (`user_id`,`produk_id`),
  ADD KEY `fk_keranjang_produk` (`produk_id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pembayaran_pesanan` (`pesanan_id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pesanan_user` (`user_id`);

--
-- Indexes for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_pesanan` (`pesanan_id`),
  ADD KEY `fk_detail_produk` (`produk_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_3` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `fk_keranjang_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_keranjang_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
