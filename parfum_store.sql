-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 05:59 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `parfum_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_artikel`
--

CREATE TABLE `blog_artikel` (
  `artikel_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(500) DEFAULT NULL,
  `pengguna_id` int(11) DEFAULT NULL,
  `status` enum('draft','publikasi') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `detail_id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `varian_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`detail_id`, `pesanan_id`, `varian_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 2, 1, 60000.00, 60000.00),
(3, 3, 1, 1, 35000.00, 35000.00),
(4, 4, 4, 1, 230000.00, 230000.00),
(5, 5, 4, 1, 230000.00, 230000.00),
(6, 6, 51, 1, 95000.00, 95000.00),
(7, 8, 43, 1, 65000.00, 65000.00),
(8, 9, 9, 1, 35000.00, 35000.00),
(9, 10, 42, 1, 35000.00, 35000.00),
(10, 11, 42, 1, 35000.00, 35000.00),
(11, 12, 55, 1, 65000.00, 65000.00),
(12, 13, 11, 1, 155000.00, 155000.00),
(13, 14, 46, 1, 45000.00, 45000.00),
(14, 15, 10, 1, 60000.00, 60000.00),
(15, 16, 8, 1, 270000.00, 270000.00),
(16, 17, 42, 1, 35000.00, 35000.00),
(17, 18, 42, 1, 35000.00, 35000.00),
(18, 19, 62, 1, 200000.00, 200000.00),
(19, 20, 63, 1, 30000.00, 30000.00),
(20, 21, 13, 1, 80000.00, 80000.00);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `kategori_id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `jenis` enum('brand','gender','kemasan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`kategori_id`, `nama_kategori`, `jenis`) VALUES
(1, 'Mykonos', 'brand'),
(2, 'Velixir', 'brand'),
(10, 'Pria', 'gender'),
(11, 'Wanita', 'gender'),
(12, 'Original', 'kemasan'),
(13, 'Decant', 'kemasan'),
(14, 'HMNS', 'brand');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `pelanggan_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `google_id` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `kode_pos` varchar(20) DEFAULT NULL,
  `biteship_area_id` varchar(100) DEFAULT NULL,
  `biteship_area_name` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`pelanggan_id`, `nama`, `email`, `google_id`, `password`, `no_telepon`, `foto`, `alamat`, `kota`, `kode_pos`, `biteship_area_id`, `biteship_area_name`, `status`, `created_at`) VALUES
(1, 'Rina Kartika', 'rina.kartika@email.com', NULL, '$2y$10$Eu8m908aw7Sd0esNnmZr9.q3HfayzOhs1Q6pYhx0oDnV2zC6yvQo.', '081234567890', NULL, 'Jl. Melati No. 12, Menteng, Jakarta Pusat 10310', NULL, NULL, NULL, NULL, 'aktif', '2026-09-20 13:23:58'),
(2, 'Budi Prasetyo', 'budi.prasetyo@email.com', NULL, '$2y$10$Eu8m908aw7Sd0esNnmZr9.q3HfayzOhs1Q6pYhx0oDnV2zC6yvQo.', '085678901234', NULL, 'Jl. Kenanga Raya No. 45, Bandung 40115', NULL, NULL, NULL, NULL, 'aktif', '2026-09-20 13:23:58'),
(3, 'Siti Nurhaliza', 'siti.nurhaliza@email.com', NULL, '$2y$10$Eu8m908aw7Sd0esNnmZr9.q3HfayzOhs1Q6pYhx0oDnV2zC6yvQo.', '087890123456', NULL, 'Jl. Diponegoro No. 78, Surabaya 60241', NULL, NULL, NULL, NULL, 'aktif', '2026-09-20 13:23:58'),
(4, 'Friz', 'friz@gmail.com', NULL, '$2y$10$8GJfYNBlzMwUiVMcXN2oyezjKDEr83jMn25h9w/50nQcVTYcL5NFS', '085173648284', 'assets/images/profil/profil_4_1791388358.jpg', '', NULL, NULL, NULL, NULL, 'aktif', '2026-09-24 00:19:24'),
(5, 'Faiz Damarul Nizam', 'faizdamarulnizam709@gmail.com', '100044243428148191966', NULL, '', 'assets/images/profil/profil_5_1791468733.jpg', 'kp pulo jahe RT 009 RW 005 no 251', NULL, NULL, NULL, NULL, 'aktif', '2026-10-07 16:29:40'),
(6, 'Faiz Damarul Nizam', 'faizgantengbanget79@gmail.com', '115069076696893321057', NULL, '089977665374', 'assets/images/profil/profil_6_1791468733.jpg', 'kp pulo jahe rt 009 rw 005 no 251', 'Jakarta Timur', '13930', 'IDNP6IDNC149IDND846IDZ13930', 'Cakung, Jakarta Timur, DKI Jakarta', 'aktif', '2026-10-08 13:39:58'),
(7, 'William Xanders Dermawan', 'williamxandersdermawan23@gmail.com', '111297671964024691198', NULL, '085758470465', 'assets/images/profil/profil_7_1791542762.jpg', 'Jalan Jambu RT1/06 NO 120', 'Depok', '13930', 'IDNP9IDNC111IDND262IDZ16426', 'Beji, Depok, Jawa Barat. 16426', 'aktif', '2026-10-09 10:46:02'),
(8, 'William Xanders Dermawan', 'nothinseiowo23@gmail.com', '100887336473184242953', NULL, NULL, 'assets/images/profil/profil_8_1791937639.jpg', NULL, NULL, NULL, NULL, NULL, 'aktif', '2026-10-14 00:27:19');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `pembayaran_id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `metode` enum('qris','transfer','e_wallet','cod') NOT NULL,
  `midtrans_order_id` varchar(100) DEFAULT NULL,
  `qr_string` text DEFAULT NULL,
  `status_bayar` enum('pending','berhasil','gagal','kedaluwarsa') NOT NULL DEFAULT 'pending',
  `tanggal_bayar` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`pembayaran_id`, `pesanan_id`, `metode`, `midtrans_order_id`, `qr_string`, `status_bayar`, `tanggal_bayar`, `expired_at`) VALUES
(1, 1, 'transfer', NULL, NULL, 'kedaluwarsa', NULL, NULL),
(2, 3, 'qris', 'ORDER-3-1790590260', 'https://api.sandbox.midtrans.com/v2/qris/9c83687f-b661-44ff-83f0-1329101f802f/qr-code', 'berhasil', '2026-09-28 17:11:36', '2026-09-28 17:26:02'),
(3, 4, 'qris', 'ORDER-4-1790600681', 'https://api.sandbox.midtrans.com/v2/qris/1edc957e-6cc8-4163-9eec-35f1bb1dd86f/qr-code', 'berhasil', '2026-09-28 20:04:59', '2026-09-28 20:19:42'),
(4, 5, 'qris', 'ORDER-5-1791366744', 'https://api.sandbox.midtrans.com/v2/qris/e0da5edb-9675-49eb-a76a-496d850f7a40/qr-code', 'berhasil', '2026-10-07 16:52:48', '2026-10-07 17:07:27'),
(5, 6, 'qris', 'ORDER-6-1791469523', 'https://api.sandbox.midtrans.com/v2/qris/7789c2aa-ec78-48ea-82e2-ca90da5e496b/qr-code', 'berhasil', '2026-10-08 21:25:42', '2026-10-08 21:40:22'),
(7, 8, 'qris', 'ORDER-8-1791536009', 'https://api.sandbox.midtrans.com/v2/qris/956f340f-3203-4768-84cd-65bd39872d63/qr-code', 'gagal', NULL, '2026-10-09 16:08:30'),
(8, 9, 'qris', 'ORDER-9-1791536057', 'https://api.sandbox.midtrans.com/v2/qris/68a54565-cb7f-4a58-96ff-7edec6b5cbea/qr-code', 'gagal', NULL, '2026-10-09 16:09:18'),
(9, 10, 'qris', 'ORDER-10-1791542808', 'https://api.sandbox.midtrans.com/v2/qris/3fb6da53-a8b4-4985-9faa-b2661a88f942/qr-code', 'berhasil', '2026-10-09 17:47:02', '2026-10-09 18:08:01'),
(10, 11, 'qris', 'ORDER-11-1791547143', 'https://api.sandbox.midtrans.com/v2/qris/f6a4488e-92b7-4f1a-a526-d3af50e8c1e8/qr-code', 'berhasil', '2026-10-09 18:59:32', '2026-10-09 19:20:16'),
(11, 12, 'qris', 'ORDER-12-1791939976', 'https://api.sandbox.midtrans.com/v2/qris/5827e526-71ef-43e5-abcc-bd45c5086b28/qr-code', 'berhasil', '2026-10-14 08:06:39', '2026-10-14 08:27:32'),
(12, 13, 'qris', 'ORDER-13-1792018019', 'https://api.sandbox.midtrans.com/v2/qris/068cdd28-c267-46cb-a326-f4242f1656af/qr-code', 'berhasil', '2026-10-15 05:47:15', '2026-10-15 06:08:16'),
(13, 14, 'qris', 'ORDER-14-1792026169', 'https://api.sandbox.midtrans.com/v2/qris/a1ed15ef-8417-485e-9468-8a55038961bd/qr-code', 'berhasil', '2026-10-15 08:03:11', '2026-10-15 08:24:05'),
(14, 15, 'qris', 'ORDER-15-1795245035', 'https://api.sandbox.midtrans.com/v2/qris/ef22394c-51d8-4e5c-bcf6-b5c3b90e63f8/qr-code', 'berhasil', '2026-11-21 14:10:57', '2026-11-21 14:32:06'),
(15, 16, 'qris', 'ORDER-16-1795355211', 'https://api.sandbox.midtrans.com/v2/qris/2b040295-cd44-427d-aa10-c38c6d2647c6/qr-code', 'berhasil', '2026-11-22 20:47:05', '2026-11-22 21:08:23'),
(16, 17, 'qris', 'ORDER-17-1795998284', 'https://api.sandbox.midtrans.com/v2/qris/0dab0767-be8a-4313-8169-4f9ff96631f6/qr-code', 'berhasil', '2026-11-30 07:25:32', '2026-11-30 07:46:19'),
(17, 18, 'qris', 'ORDER-18-1795999698', 'https://api.sandbox.midtrans.com/v2/qris/e0c67376-e8b9-44d5-8f58-58f2c1c9276e/qr-code', 'berhasil', '2026-11-30 07:48:40', '2026-11-30 08:09:52'),
(18, 19, 'qris', 'ORDER-19-1796089863', 'https://api.sandbox.midtrans.com/v2/qris/0e9b2444-ae24-4dbd-9e33-9ea3f555760e/qr-code', 'berhasil', '2026-12-01 08:51:24', '2026-12-01 09:12:38'),
(19, 20, 'qris', 'ORDER-20-1796178560', 'https://api.sandbox.midtrans.com/v2/qris/5f548fa3-e686-44b2-a201-5af5ba1cc2d4/qr-code', 'berhasil', '2026-12-02 09:29:46', '2026-12-02 09:50:55'),
(20, 21, 'qris', 'ORDER-21-1796178954', 'https://api.sandbox.midtrans.com/v2/qris/3254e515-c242-4c6a-8a05-ac8c07058128/qr-code', 'berhasil', '2026-12-02 09:39:58', '2026-12-02 09:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_website`
--

CREATE TABLE `pengaturan_website` (
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaturan_website`
--

INSERT INTO `pengaturan_website` (`key`, `value`) VALUES
('alamat', 'Jl. Tambak No. 123, Jakarta'),
('biteship_origin_address', 'kp Pulo jahe RT 009 RW 005 no 251'),
('biteship_origin_area_id', 'IDNP6IDNC149IDND846IDZ13930'),
('biteship_origin_name', 'DB STR'),
('biteship_origin_phone', '085758470465'),
('biteship_origin_postal_code', '13930'),
('email', 'dbparfum@gmail.com'),
('favicon_url', 'assets/images/site/favicon_1791545339.jpg'),
('instagram', '@dbstoreparfum'),
('logo_url', 'assets/images/site/logo_1791545339.jpg'),
('site_name', 'DB Parfume Store'),
('telepon', '+62 857-5847-0465'),
('whatsapp', '+6285758470465');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian_penukaran`
--

CREATE TABLE `pengembalian_penukaran` (
  `pengembalian_id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `foto_bukti` varchar(255) DEFAULT NULL,
  `status` enum('diajukan','diproses','disetujui','ditolak','selesai') NOT NULL DEFAULT 'diajukan',
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengembalian_penukaran`
--

INSERT INTO `pengembalian_penukaran` (`pengembalian_id`, `pesanan_id`, `alasan`, `foto_bukti`, `status`, `catatan_admin`, `created_at`) VALUES
(1, 6, 'barang kw', '/uploads/pengembalian/sample_bukti.png', 'disetujui', 'Barang disetujui untuk ditukar. Silakan kirimkan produk ke alamat toko kami dengan packing aman.', '2026-10-09 06:47:24'),
(2, 10, 'MOK PECAH MOK', '/uploads/pengembalian/retur_10_1791542871_5c6da05c.png', 'selesai', '', '2026-10-09 10:47:51'),
(3, 11, 'Barang Pecah', '/uploads/pengembalian/retur_11_1791548267_5afa9243.jpg', 'selesai', '', '2026-10-09 12:17:47'),
(4, 12, 'Aroma tidak sesuai', '/uploads/pengembalian/retur_12_1791940231_6c05b1bf.jpg', 'disetujui', '', '2026-10-14 01:10:31'),
(5, 13, 'parfumnya tidak sesuai dengan aroma', '/uploads/pengembalian/retur_13_1792026469_0f8c384c.jpeg', 'selesai', '', '2026-10-15 01:07:49'),
(6, 18, 'tidak sesuai', '/uploads/pengembalian/retur_18_1795999961_b7ba4b33.jpeg', 'selesai', '', '2026-11-30 00:52:41'),
(7, 16, 'botol becah', '/uploads/pengembalian/retur_16_1796090202_12592072.jpg', 'selesai', '', '2026-12-01 01:56:42'),
(9, 21, 'barang pecah', '/uploads/pengembalian/retur_21_1796180110_1fac8eb6.jpeg', 'selesai', '', '2026-12-02 02:55:10');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `pengguna_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin_produk','admin_pesanan') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`pengguna_id`, `nama`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Super Administrator', 'admin', '$2y$10$HzeGHwI6TNUvBOQReYUF9eG5IHotFMVMACX5Hk1Wv7MLCABKGJeSG', 'super_admin', '2026-09-20 13:23:58');

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman`
--

CREATE TABLE `pengiriman` (
  `pengiriman_id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `alamat_tujuan` text NOT NULL,
  `kurir` varchar(50) NOT NULL,
  `ongkir` decimal(10,2) NOT NULL,
  `status_kirim` enum('menunggu','dikemas','dikirim','diterima') NOT NULL DEFAULT 'menunggu',
  `no_resi` varchar(100) DEFAULT NULL,
  `biteship_order_id` varchar(100) DEFAULT NULL,
  `courier_code` varchar(50) DEFAULT NULL,
  `courier_service` varchar(50) DEFAULT NULL,
  `tracking_link` varchar(255) DEFAULT NULL,
  `destination_area_id` varchar(100) DEFAULT NULL,
  `destination_postal_code` varchar(20) DEFAULT NULL,
  `berat_total_gram` int(11) DEFAULT 0,
  `tracking_history` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengiriman`
--

INSERT INTO `pengiriman` (`pengiriman_id`, `pesanan_id`, `alamat_tujuan`, `kurir`, `ongkir`, `status_kirim`, `no_resi`, `biteship_order_id`, `courier_code`, `courier_service`, `tracking_link`, `destination_area_id`, `destination_postal_code`, `berat_total_gram`, `tracking_history`) VALUES
(1, 1, 'Budi Test\n08111\nJl Coba 1\nBandung 40115', 'SiCepat Reguler', 12000.00, 'menunggu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL),
(3, 3, 'Friz\n085173648284\nkp pl jahe\nJakarta Timur 30902', 'JNE Reguler', 15000.00, 'menunggu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL),
(4, 4, 'Friz\n085173648284\njl tambak\nJakarta Pusat 30902', 'JNE YES', 25000.00, 'diterima', '123342', NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL),
(5, 5, 'Friz\n085173648284\nkp Pulo jahe\nJakarta Timur 13930', 'JNE - Yakin Esok Sampai (YES)', 24000.00, 'dikirim', 'WYB-1791366917473', '6ac6170511bcd045c133f9a6', 'jne', 'yes', 'https://track.biteship.com/9eZyla7ORD4zJnSaXIMZvMaZ?environment=development', 'IDNP6IDNC149IDND846IDZ13930', '13930', 150, NULL),
(6, 6, 'Faiz Damarul Nizam\n089977665374\nkp pulo jahe rt 009 rw 005 no 251\nJakarta Timur 13930', 'JNE - Reguler (REG)', 12000.00, 'diterima', 'WYB-1791528404866', '6ac88dd465e1bc07994e63ba', 'jne', 'reg', 'https://track.biteship.com/xUvHLjCMgzijY4mokauDSUBW?environment=development', 'IDNP6IDNC149IDND846IDZ13930', '13930', 150, NULL),
(7, 8, 'Faiz Damarul Nizam\n089977665374\nkp pulo jahe rt 009 rw 005 no 251\nJakarta Timur 13930', 'JNE - Reguler (REG)', 12000.00, 'menunggu', NULL, NULL, 'jne', 'reg', NULL, 'IDNP6IDNC149IDND846IDZ13930', '13930', 150, NULL),
(8, 9, 'Faiz Damarul Nizam\n089977665374\nkp pulo jahe rt 009 rw 005 no 251\nJakarta Timur 13930', 'JNE - Reguler (REG)', 12000.00, 'menunggu', NULL, NULL, 'jne', 'reg', NULL, 'IDNP6IDNC149IDND846IDZ13930', '13930', 150, NULL),
(9, 10, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'JNE - Reguler (REG)', 12000.00, 'diterima', 'WYB-1791543211001', '6ac8c7ab5cb3806916282d6a', 'jne', 'reg', 'https://track.biteship.com/a1Cb5TfOA3vRWRnvljPwtJ0E?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(10, 11, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'JNE - Reguler (REG)', 12000.00, 'menunggu', 'WYB-1791547744038', '6ac8d9606737715b1642de91', 'jne', 'reg', 'https://track.biteship.com/kSqsG6T0blTrXRfs6PzJFxLN?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(11, 12, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'JNE - Reguler (REG)', 12000.00, 'diterima', 'WYB-1791940415819', '6aced73faf6462c2c53c3874', 'jne', 'reg', 'https://track.biteship.com/fIk6jjXyBHCqLDwD4IQbdvlJ?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(12, 13, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'JNE - Reguler (REG)', 12000.00, 'diterima', 'WYB-1792018528537', '6ad00860b46ba6507d4c8d09', 'jne', 'reg', 'https://track.biteship.com/dXt8BbrLfm4MwamSpIPOt51s?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(13, 14, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'JNE - Reguler (REG)', 12000.00, 'diterima', 'WYB-1792026628615', '6ad0280495f6b611fc481027', 'jne', 'reg', 'https://track.biteship.com/wdLZNMWhFHt3vWIItIZyF1dk?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(14, 15, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'SICEPAT - Besok Sampai Tujuan', 14000.00, 'diterima', 'WYB-1795245472763', '6b0145a0f8ab8c5b5e7e955d', 'sicepat', 'best', 'https://track.biteship.com/zpD8Z1J7vyFvm3tImN3EkXnI?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(15, 16, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'JNE - Reguler', 10000.00, 'diterima', 'WYB-1795355635660', '6b02f3f37a4ac252d903eb79', 'jne', 'reg', 'https://track.biteship.com/CEpujCbpmvN7h4vRrTisTnDY?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(16, 17, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 16426', 'JNE - JNE Trucking', 40000.00, 'menunggu', NULL, NULL, 'jne', 'jtr', NULL, 'IDNP9IDNC111IDND262IDZ16426', '16426', 150, NULL),
(17, 18, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 13930', 'JNE - Reguler', 10000.00, 'diterima', 'WYB-1796000182306', '6b0cc9b64858d062f8afb7e6', 'jne', 'reg', 'https://track.biteship.com/voHlxaqlhHWpwjPb4tD0n36c?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '13930', 150, NULL),
(18, 19, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 13930', 'JNE - Reguler', 10000.00, 'diterima', 'WYB-1796090370086', '6b0e2a02a7a0cf9b54819f4c', 'jne', 'reg', 'https://track.biteship.com/81isXEkherYoAe09v6yVEwKs?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '13930', 150, NULL),
(19, 20, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 13930', 'SICEPAT - Besok Sampai Tujuan', 14000.00, 'diterima', 'WYB-1796179071958', '6b0f847f372faf1b12d4250b', 'sicepat', 'best', 'https://track.biteship.com/2N4ggd4UHODYLLjGGVfzEdX8?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '13930', 150, NULL),
(20, 21, 'William Xanders Dermawan\n085758470465\nJalan Jambu RT1/06 NO 120\nDepok 13930', 'JNE - Reguler', 10000.00, 'diterima', 'WYB-1796179610355', '6b0f869a64e88466dba55b63', 'jne', 'reg', 'https://track.biteship.com/MiEKMhgN4d3yvw6rozHLjpXC?environment=development', 'IDNP9IDNC111IDND262IDZ16426', '13930', 150, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `pesanan_id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `promo_id` int(11) DEFAULT NULL,
  `tanggal_pesan` datetime NOT NULL,
  `status_pesanan` enum('menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `total_harga` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`pesanan_id`, `pelanggan_id`, `promo_id`, `tanggal_pesan`, `status_pesanan`, `total_harga`) VALUES
(1, 2, NULL, '2026-09-28 16:41:52', 'dibatalkan', 72000.00),
(3, 4, NULL, '2026-09-28 17:11:00', 'diproses', 50000.00),
(4, 4, NULL, '2026-09-28 20:04:41', 'selesai', 255000.00),
(5, 4, 2, '2026-10-07 16:52:24', 'dikirim', 204000.00),
(6, 6, 3, '2026-10-08 21:25:22', 'selesai', 21500.00),
(8, 6, NULL, '2026-10-09 15:53:29', 'dibatalkan', 77000.00),
(9, 6, NULL, '2026-10-09 15:54:17', 'dibatalkan', 47000.00),
(10, 7, NULL, '2026-10-09 17:46:48', 'selesai', 47000.00),
(11, 7, NULL, '2026-10-09 18:59:03', 'selesai', 47000.00),
(12, 7, NULL, '2026-10-14 08:06:16', 'selesai', 77000.00),
(13, 7, NULL, '2026-10-15 05:46:59', 'selesai', 167000.00),
(14, 7, NULL, '2026-10-15 08:02:49', 'selesai', 57000.00),
(15, 7, NULL, '2026-11-21 14:10:35', 'selesai', 74000.00),
(16, 7, NULL, '2026-11-22 20:46:51', 'selesai', 280000.00),
(17, 7, NULL, '2026-11-30 07:24:44', 'diproses', 75000.00),
(18, 7, 2, '2026-11-30 07:48:18', 'selesai', 10000.00),
(19, 7, 2, '2026-12-01 08:51:03', 'selesai', 160000.00),
(20, 7, 1, '2026-12-02 09:29:19', 'selesai', 38000.00),
(21, 7, NULL, '2026-12-02 09:35:54', 'selesai', 90000.00);

-- --------------------------------------------------------

--
-- Table structure for table `pesan_kontak`
--

CREATE TABLE `pesan_kontak` (
  `pesan_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(30) DEFAULT NULL,
  `subjek` varchar(200) DEFAULT NULL,
  `pesan` text NOT NULL,
  `status` enum('belum_dibaca','sudah_dibaca','dibalas') NOT NULL DEFAULT 'belum_dibaca',
  `balasan` text DEFAULT NULL,
  `dibalas_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesan_kontak`
--

INSERT INTO `pesan_kontak` (`pesan_id`, `nama`, `email`, `telepon`, `subjek`, `pesan`, `status`, `balasan`, `dibalas_at`, `created_at`) VALUES
(1, 'Test User', 'test@test.com', NULL, 'Test Subject', 'Ini pesan pengujian', 'dibalas', 'yhahaha hayuk', '2026-10-09 14:32:25', '2026-10-06 23:16:29'),
(2, 'Ahmad Faiz', 'faiz@example.com', '081234567890', 'Tanya Varian Decant 5ml', 'Halo DBStoreParfum, apakah varian Mykonos 5ml ready stock untuk semua aroma?', 'dibalas', 'Sudah dihubungi via WA. Varian 5ml ready stock semua kecuali Pink Beach.', '2026-10-09 14:28:38', '2026-10-09 14:26:28'),
(3, 'Friz', 'faizgantengbanget79@gmail.com', '+6285758470465', 'Restok', 'Plis wok restok morpheus enak beut', 'sudah_dibaca', NULL, NULL, '2026-10-09 14:33:38'),
(4, 'William Xanders Dermawan', 'williamxandersdermawan23@gmail.com', '+62 812-3456-7890', 'Apakah Parfumnya Ori', 'Ori kah?', 'dibalas', '', '2026-10-15 08:11:08', '2026-10-15 08:10:51'),
(5, 'William Xanders Dermawan', 'williamxandersdermawan23@gmail.com', '+62 812-3456-7890', 'Kapan Parfum penthouse restok', 'restok pls', 'dibalas', '', '2026-12-02 10:01:46', '2026-12-01 08:59:30');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `produk_id` int(11) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `pengguna_id` int(11) NOT NULL,
  `nama_parfum` varchar(150) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `deskripsi_aroma` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`produk_id`, `kategori_id`, `pengguna_id`, `nama_parfum`, `brand`, `deskripsi_aroma`, `gambar`, `status`, `created_at`) VALUES
(1, 1, 1, 'Mykonos inception', 'Mykonos', 'Top: Bergamot, Lemon  |  Middle: Lavender, Marine Accord  |  Base: White Musk, Ambergris, Cedarwood', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSHTEsSKqO13WIgxZuuiVZL96H7N5pWan4KUHjVAIyGOg&s=10', 'aktif', '2026-09-20 13:23:58'),
(2, 1, 1, 'Mykonos Monaco Royale', 'Mykonos', 'Top: Black Pepper, Pink Pepper  |  Middle: Oud, Saffron  |  Base: Amber, Leather, Vetiver', 'https://officialmykonos.com/cdn/shop/files/monaco_royale_50ml_sku_1.jpg?v=1778043196&width=1080', 'aktif', '2026-09-20 13:23:58'),
(3, 1, 1, 'Mykonos Penthouse', 'Mykonos', 'Top: Green Apple, Grapefruit  |  Middle: Olive Blossom, Jasmine  |  Base: Sandalwood, Tonka Bean, Moss', 'https://down-id.img.susercontent.com/file/id-11134207-822wq-ml8xtkw0z5s814', 'aktif', '2026-09-20 13:23:58'),
(4, 2, 1, 'Velixir Aphrodite', 'Velixir', 'Aroma bunga segar bermekaran melalui mawar yang bercahaya, peony yang lembut, dan leci yang cerah dengan sentuhan akhir yang bersahaja. Sangat cocok untuk malam romantis dan perayaan', 'https://velixirparfums.com/cdn/shop/files/catalog35ml-03.jpg?v=1775039710&width=1214', 'aktif', '2026-09-20 13:23:58'),
(5, 2, 1, 'Velixir Morpheus', 'Velixir', 'Aroma jahe yang kuat membuka wewangian ini sebelum kemudian mereda menjadi sentuhan akhir yang lembut dan bersih. Dibuat agar mudah dipadukan dengan berbagai kesempatan, terutama bagi mereka yang menyukai wewangian yang lebih kuat', 'https://velixirparfums.com/cdn/shop/files/catalog35ml-13.jpg?v=1773644095&width=1214', 'aktif', '2026-09-20 13:23:58'),
(6, 2, 1, 'Velixir Harmonia', 'Velixir', 'Aroma segar dan menenangkan dengan sentuhan bunga lembut yang berpadu menjadi kehangatan yang tenang. Pilihan sempurna untuk pemakaian sehari-hari', 'https://velixirparfums.com/cdn/shop/files/catalog35ml-43.jpg?v=1782976590&width=1214', 'aktif', '2026-09-20 13:23:58'),
(7, 2, 1, 'Velixir Icarus', 'Velixir', 'Perpaduan mempesona dari buah-buahan segar, aroma jeruk yang berkilauan, dan musk lembut yang terasa cerah dan anggun tanpa usaha. Sempurna untuk pemakaian sehari-hari, dari pagi yang menyegarkan hingga malam yang santai', 'https://velixirparfums.com/cdn/shop/files/catalog35ml-25.jpg?v=1773644554&width=1214', 'aktif', '2026-09-20 13:23:58'),
(12, 1, 1, 'Mykonos California Signature', 'Mykonos', 'Top Notes: Mandarin Orange, Lemon\r\nMiddle Notes: Lychee, Rosemary, Cardamom, Lavender, Geranium, Aquatic Notes\r\nBase Notes: Tonka Bean, Teak Wood, Vetiver\r\n\r\nCalifornia Signature menghadirkan kesegaran musim panas pesisir California. Kombinasi sitrus mandarin dan nuansa akuatik aromatik memberikan energi segar, percaya diri, dan memikat sepanjang hari.', 'http://localhost/parfum-store/public/assets/images/produk/mykonos-california-signature.jpg', 'aktif', '2026-10-08 13:20:02'),
(13, 1, 1, 'Mykonos Sorrento', 'Mykonos', 'Top Notes: Fizzy Grapefruit, Bergamot, Mandarin Orange, Magnolia, Ginger\r\nMiddle Notes: Neroli, Ginger, Powdery Notes, Water Notes, Jasmine\r\nBase Notes: Amber, Musk, Cedarwood, Patchouli, Orris Root\r\n\r\nSorrento mengabadikan pesona kemewahan Mediterania di pesisir Italia. Dibuka dengan kesegaran berkilau dari grapefruit dan jahe hangat, berpadu lembut dengan floral neroli serta kehangatan woody amber yang tahan lama.', 'http://localhost/parfum-store/public/assets/images/produk/mykonos-sorrento.jpg', 'aktif', '2026-10-08 13:20:02'),
(14, 1, 1, 'Mykonos Glitch', 'Mykonos', 'Top Notes: Sicilian Bergamot, Apple, Grapefruit, Charred Pineapple\r\nMiddle Notes: Lavender, Artemisia, Lily of the Valley, Pink Pepper, Vanilla, Dried Jasmine\r\nBase Notes: White Musk, Cedarwood, Moss, Amber, Patchouli, Smoky Notes\r\n\r\nKolaborasi eksklusif Mykonos dengan Setiawan Ade. Menghadirkan karakter energik nan futuristik dengan pembuka charred pineapple dan bergamot, bertransisi ke aroma rempah herbal modern, diakhiri dengan sentuhan smoky cedarwood yang sangat maskulin dan karismatik.', 'http://localhost/parfum-store/public/assets/images/produk/mykonos-glitch.jpg', 'aktif', '2026-10-08 13:20:02'),
(15, 1, 1, 'Mykonos On The Rocks', 'Mykonos', 'Top Notes: Bergamot, Apple, Myrrh\r\nMiddle Notes: Orange Flower, Guaiacwood, Praline\r\nBase Notes: Vanilla, Ambroxan, Praline, Moss\r\n\r\nOn The Rocks menyuguhkan aroma boozy, manis, dan berkelas selayaknya minuman eksklusif di lounge mewah. Paduan kesegaran apel bergamot dengan kelezatan praline dan ambroxan hangat menciptakan jejak aroma yang intens dan memikat perhatian.', 'http://localhost/parfum-store/public/assets/images/produk/mykonos-on-the-rocks.jpg', 'aktif', '2026-10-08 13:20:02'),
(16, 1, 1, 'Mykonos Reflection', 'Mykonos', 'Top Notes: Grapefruit, Ginger, Bergamot\r\nMiddle Notes: Marine Notes, Cardamom, Lily of the Valley\r\nBase Notes: Musk, Patchouli, Amber, Ambroxan\r\n\r\nReflection adalah mahakarya parfum segar berkelas tinggi. Sensasi citrus tajam berpadu dengan keanggunan aroma maritim dan hangatnya kapulaga, sebelum menetap pada basis ambroxan dan musk yang bersih, mewah, serta memiliki proyeksi memukau.', 'http://localhost/parfum-store/public/assets/images/produk/mykonos-reflection.jpg', 'aktif', '2026-10-08 13:20:02'),
(17, 1, 1, 'Mykonos Myego', 'Mykonos', 'karakter aroma fruity-aldehydic yang segar, clean, dan manis lembut, dengan perpaduan buah anggur muscat, sentuhan aldehydes dan pink pepper, serta base vanila, musk, dan', 'https://fragrance-gems.eu/cdn/shop/files/mykons-myego-extrait-de-parfum-50100-ml-1984351.jpg?v=1787479816', 'aktif', '2026-11-23 00:13:51'),
(18, 14, 1, 'HMNS Farhampton', 'HMNS', 'Scent Profile & Notes\r\n\r\n• Fragrance Family: Aromatic Fougère Fruity\r\n• Top Notes: Bergamot, ripe fruit\r\n• Middle Notes: Lavender, orange blossom\r\n• Base Notes: Labdanum, cedarwood, tonka bean', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRH9iy7_z-KVPMS7Q9pVFlNbSEMh7oHIc4Ih-XvgixCKQ&s=10', 'aktif', '2026-12-01 02:02:08');

-- --------------------------------------------------------

--
-- Table structure for table `produk_kategori`
--

CREATE TABLE `produk_kategori` (
  `produk_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk_kategori`
--

INSERT INTO `produk_kategori` (`produk_id`, `kategori_id`) VALUES
(1, 1),
(1, 10),
(1, 12),
(1, 13),
(2, 1),
(2, 10),
(2, 12),
(2, 13),
(3, 1),
(3, 10),
(3, 12),
(3, 13),
(4, 2),
(4, 11),
(4, 12),
(4, 13),
(5, 2),
(5, 10),
(5, 12),
(5, 13),
(6, 2),
(6, 11),
(6, 12),
(6, 13),
(7, 2),
(7, 10),
(7, 12),
(7, 13),
(12, 1),
(12, 10),
(12, 12),
(12, 13),
(13, 1),
(13, 10),
(13, 12),
(13, 13),
(14, 1),
(14, 10),
(14, 12),
(14, 13),
(15, 1),
(15, 10),
(15, 12),
(15, 13),
(16, 1),
(16, 10),
(16, 12),
(16, 13),
(17, 1),
(17, 10),
(17, 12),
(17, 13),
(18, 10),
(18, 12),
(18, 13),
(18, 14);

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `promo_id` int(11) NOT NULL,
  `kode_promo` varchar(30) NOT NULL,
  `jenis_diskon` enum('persen','nominal') NOT NULL,
  `nilai_diskon` decimal(10,2) NOT NULL,
  `tanggal_berakhir` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo`
--

INSERT INTO `promo` (`promo_id`, `kode_promo`, `jenis_diskon`, `nilai_diskon`, `tanggal_berakhir`) VALUES
(1, 'PARFUM20', 'persen', 20.00, '2027-03-31'),
(2, 'HEMAT50K', 'nominal', 50000.00, '2027-06-30'),
(3, 'GRANDOPENING', 'persen', 90.00, '2026-12-20'),
(4, 'DISKON20', 'persen', 20.00, '2026-10-21');

-- --------------------------------------------------------

--
-- Table structure for table `stok`
--

CREATE TABLE `stok` (
  `stok_id` int(11) NOT NULL,
  `varian_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0,
  `batas_minimum` int(11) NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok`
--

INSERT INTO `stok` (`stok_id`, `varian_id`, `jumlah`, `batas_minimum`) VALUES
(1, 1, 49, 5),
(2, 2, 40, 5),
(3, 3, 25, 3),
(4, 4, 13, 3),
(5, 5, 45, 5),
(6, 6, 35, 5),
(7, 7, 20, 3),
(8, 8, 11, 3),
(9, 9, 55, 5),
(10, 10, 41, 5),
(11, 11, 17, 3),
(12, 12, 30, 5),
(13, 13, 27, 5),
(14, 14, 15, 3),
(15, 15, 10, 3),
(16, 16, 38, 5),
(17, 17, 32, 5),
(18, 18, 20, 3),
(19, 19, 14, 3),
(20, 20, 48, 5),
(21, 21, 36, 5),
(22, 22, 22, 3),
(25, 25, 12, 3),
(26, 26, 8, 3),
(39, 39, 10, 5),
(40, 40, 10, 5),
(41, 41, 10, 5),
(42, 42, 46, 5),
(43, 43, 40, 5),
(44, 44, 30, 5),
(45, 45, 15, 5),
(46, 46, 49, 5),
(47, 47, 40, 5),
(48, 48, 30, 5),
(49, 49, 15, 5),
(50, 50, 50, 5),
(51, 51, 39, 5),
(52, 52, 30, 5),
(53, 53, 15, 5),
(54, 54, 50, 5),
(55, 55, 39, 5),
(56, 56, 30, 5),
(57, 57, 15, 5),
(58, 58, 50, 5),
(59, 59, 40, 5),
(60, 60, 30, 5),
(61, 61, 15, 5),
(62, 62, 4, 5),
(63, 63, 14, 5),
(64, 64, 15, 5);

-- --------------------------------------------------------

--
-- Table structure for table `testimoni`
--

CREATE TABLE `testimoni` (
  `testimoni_id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `isi_testimoni` text NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimoni`
--

INSERT INTO `testimoni` (`testimoni_id`, `pelanggan_id`, `produk_id`, `isi_testimoni`, `rating`, `created_at`) VALUES
(1, 1, 1, 'Santorini Blue wanginya fresh banget! Cocok buat daily, longevity-nya juga lumayan tahan 6-7 jam. Suka banget aroma marine-nya, berasa lagi di pantai.', 5, '2026-09-20 13:23:58'),
(2, 1, 4, 'Midnight Orchid ini dark and elegant. Buat dinner date pas banget, sillage-nya kuat tapi nggak bikin pusing. Packaging-nya juga mewah.', 5, '2026-09-20 13:23:58'),
(4, 2, 7, 'Oud Royale ini premium sih. Oud-nya nggak terlalu sharp, balance sama rose-nya. Harga emang agak mahal tapi worth every penny.', 5, '2026-09-20 13:23:58'),
(7, 4, 1, 'Wangy banget aseli no tipu-tipu, gaskeun CO gesh', 5, '2026-10-07 03:35:09'),
(8, 7, 12, 'PARFUMNYA ENAK BANGET WANGINYA, GAS CHECKOUTT', 5, '2026-10-09 12:11:50'),
(9, 7, 13, 'Wangi Sesuai dan parfumnya original', 5, '2026-10-15 01:06:59'),
(10, 7, 3, 'BAGUS BANGET TERUS WANGY NYO PARFUMNYA', 5, '2026-11-21 07:12:28'),
(15, 7, 18, 'barang sesuai', 5, '2026-12-02 02:54:34');

-- --------------------------------------------------------

--
-- Table structure for table `varian`
--

CREATE TABLE `varian` (
  `varian_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `ukuran_ml` int(11) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `berat_gram` int(11) NOT NULL DEFAULT 150
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `varian`
--

INSERT INTO `varian` (`varian_id`, `produk_id`, `ukuran_ml`, `harga`, `berat_gram`) VALUES
(1, 1, 5, 35000.00, 100),
(2, 1, 10, 60000.00, 100),
(3, 1, 30, 150000.00, 250),
(4, 1, 50, 230000.00, 250),
(5, 2, 5, 40000.00, 100),
(6, 2, 10, 70000.00, 100),
(7, 2, 30, 175000.00, 250),
(8, 2, 50, 270000.00, 250),
(9, 3, 5, 35000.00, 100),
(10, 3, 10, 60000.00, 100),
(11, 3, 30, 155000.00, 250),
(12, 4, 5, 45000.00, 100),
(13, 4, 10, 80000.00, 100),
(14, 4, 35, 547000.00, 250),
(15, 4, 100, 1030000.00, 250),
(16, 5, 5, 42000.00, 100),
(17, 5, 10, 75000.00, 100),
(18, 5, 35, 547000.00, 250),
(19, 5, 100, 1030000.00, 250),
(20, 6, 5, 40000.00, 100),
(21, 6, 10, 75000.00, 100),
(22, 6, 35, 547000.00, 250),
(25, 7, 35, 500000.00, 250),
(26, 7, 100, 950000.00, 250),
(39, 7, 5, 35000.00, 150),
(40, 7, 10, 62000.00, 150),
(41, 6, 100, 1030000.00, 150),
(42, 12, 5, 35000.00, 100),
(43, 12, 10, 65000.00, 100),
(44, 12, 15, 95000.00, 100),
(45, 12, 50, 255000.00, 250),
(46, 13, 5, 45000.00, 100),
(47, 13, 10, 85000.00, 100),
(48, 13, 15, 125000.00, 100),
(49, 13, 50, 350000.00, 250),
(50, 14, 5, 50000.00, 100),
(51, 14, 10, 95000.00, 100),
(52, 14, 15, 140000.00, 100),
(53, 14, 50, 400000.00, 250),
(54, 15, 5, 35000.00, 100),
(55, 15, 10, 65000.00, 100),
(56, 15, 15, 95000.00, 100),
(57, 15, 100, 400000.00, 350),
(58, 16, 5, 55000.00, 100),
(59, 16, 10, 105000.00, 100),
(60, 16, 15, 155000.00, 100),
(61, 16, 100, 700000.00, 350),
(62, 17, 50, 200000.00, 150),
(63, 18, 5, 30000.00, 150),
(64, 18, 50, 150000.00, 150);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `wishlist_id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`wishlist_id`, `pelanggan_id`, `produk_id`, `created_at`) VALUES
(4, 6, 14, '2026-10-08 15:02:57'),
(8, 7, 12, '2026-11-30 00:44:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_artikel`
--
ALTER TABLE `blog_artikel`
  ADD PRIMARY KEY (`artikel_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `varian_id` (`varian_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`kategori_id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`pelanggan_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`pembayaran_id`),
  ADD UNIQUE KEY `pesanan_id` (`pesanan_id`);

--
-- Indexes for table `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `pengembalian_penukaran`
--
ALTER TABLE `pengembalian_penukaran`
  ADD PRIMARY KEY (`pengembalian_id`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`pengguna_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD PRIMARY KEY (`pengiriman_id`),
  ADD UNIQUE KEY `pesanan_id` (`pesanan_id`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`pesanan_id`),
  ADD KEY `pelanggan_id` (`pelanggan_id`),
  ADD KEY `promo_id` (`promo_id`);

--
-- Indexes for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  ADD PRIMARY KEY (`pesan_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`produk_id`),
  ADD KEY `kategori_id` (`kategori_id`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- Indexes for table `produk_kategori`
--
ALTER TABLE `produk_kategori`
  ADD PRIMARY KEY (`produk_id`,`kategori_id`),
  ADD KEY `idx_pk_kategori_id` (`kategori_id`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`promo_id`),
  ADD UNIQUE KEY `kode_promo` (`kode_promo`);

--
-- Indexes for table `stok`
--
ALTER TABLE `stok`
  ADD PRIMARY KEY (`stok_id`),
  ADD UNIQUE KEY `varian_id` (`varian_id`);

--
-- Indexes for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`testimoni_id`),
  ADD KEY `pelanggan_id` (`pelanggan_id`),
  ADD KEY `testimoni_ibfk_2` (`produk_id`);

--
-- Indexes for table `varian`
--
ALTER TABLE `varian`
  ADD PRIMARY KEY (`varian_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD UNIQUE KEY `unik_wishlist` (`pelanggan_id`,`produk_id`),
  ADD KEY `wishlist_ibfk_2` (`produk_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_artikel`
--
ALTER TABLE `blog_artikel`
  MODIFY `artikel_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `kategori_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `pelanggan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `pembayaran_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pengembalian_penukaran`
--
ALTER TABLE `pengembalian_penukaran`
  MODIFY `pengembalian_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `pengguna_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pengiriman`
--
ALTER TABLE `pengiriman`
  MODIFY `pengiriman_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `pesanan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pesan_kontak`
--
ALTER TABLE `pesan_kontak`
  MODIFY `pesan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `produk_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `promo`
--
ALTER TABLE `promo`
  MODIFY `promo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stok`
--
ALTER TABLE `stok`
  MODIFY `stok_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `testimoni_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `varian`
--
ALTER TABLE `varian`
  MODIFY `varian_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog_artikel`
--
ALTER TABLE `blog_artikel`
  ADD CONSTRAINT `blog_artikel_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`pengguna_id`) ON DELETE SET NULL;

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`pesanan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`varian_id`) REFERENCES `varian` (`varian_id`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`pesanan_id`) ON DELETE CASCADE;

--
-- Constraints for table `pengembalian_penukaran`
--
ALTER TABLE `pengembalian_penukaran`
  ADD CONSTRAINT `pengembalian_penukaran_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`pesanan_id`);

--
-- Constraints for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD CONSTRAINT `pengiriman_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`pesanan_id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`),
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`promo_id`) REFERENCES `promo` (`promo_id`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`kategori_id`),
  ADD CONSTRAINT `produk_ibfk_2` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`pengguna_id`);

--
-- Constraints for table `produk_kategori`
--
ALTER TABLE `produk_kategori`
  ADD CONSTRAINT `fk_produk_kategori_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`kategori_id`),
  ADD CONSTRAINT `fk_produk_kategori_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`produk_id`) ON DELETE CASCADE;

--
-- Constraints for table `stok`
--
ALTER TABLE `stok`
  ADD CONSTRAINT `stok_ibfk_1` FOREIGN KEY (`varian_id`) REFERENCES `varian` (`varian_id`) ON DELETE CASCADE;

--
-- Constraints for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD CONSTRAINT `testimoni_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`),
  ADD CONSTRAINT `testimoni_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`produk_id`) ON DELETE CASCADE;

--
-- Constraints for table `varian`
--
ALTER TABLE `varian`
  ADD CONSTRAINT `varian_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`produk_id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`pelanggan_id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`produk_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
