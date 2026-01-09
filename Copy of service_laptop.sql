-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2025 at 08:39 AM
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
-- Database: `service_laptop`
--

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kontak` varchar(50) NOT NULL,
  `merk_laptop` varchar(100) NOT NULL,
  `tgl_masuk` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `kontak`, `merk_laptop`, `tgl_masuk`) VALUES
(15, 'Drajad', '081332120561', 'MSI GF-63', '2025-01-23'),
(34, 'Lukman(SMK 2)', '-', 'PC asus', '2024-01-17'),
(35, 'Suharso', '081331346233', 'PC', '2024-01-19'),
(36, 'MI Karangrejo', '08', 'PC', '2024-02-01'),
(37, 'Pak widodo', '-', 'Proyektor Epson', '2024-02-06'),
(38, 'Mika mart', '-', 'PC Simbadda', '2024-02-15'),
(39, 'Puspa Husada', '-', 'PC', '2024-02-27'),
(40, 'P. Hartono', '-', 'PC', '2024-03-01'),
(41, 'P inu', '-', 'LCD proyektor Benq dan LCD proyektor Epson', '2024-02-17'),
(42, 'SDN Purworejo 3 (B. Nani)', '-', 'cpu simbadda', '2024-01-16'),
(43, 'Adit', '-', 'PC', '2024-02-28'),
(44, 'Siswo mahpuji', '-', 'PC Asus', '2024-06-03'),
(45, 'P. Yono', '-', 'PC Lenovo', '2024-05-18'),
(46, 'Bu Nita', '-', 'PC Power Up', '2024-08-05'),
(47, 'P.Feri', '-', 'PC', '2024-08-29'),
(48, 'SMP NIDA (Bu shihaful/Bu sita', '085649321846', 'PC all in one Aio', '2024-02-11'),
(49, 'P. Deri', '-', 'PC Tron', '2024-08-13'),
(50, 'Bu sita SMP MIDA', '085649321846', 'PC VO ACER', '2024-08-22'),
(51, 'Bu ida', '085755792799', 'PC Ecase', '2024-08-27'),
(52, 'bu siti', '085649191222', 'PC', '2024-08-29'),
(53, 'mas yuda', '082338963450', 'monitor lg', '2024-09-02'),
(54, 'smpn 2 talun', '-', 'PC inforce', '2024-09-06'),
(55, 'TK ALHIDAYAH XI BENDOGERIT', '-', 'PC (01)', '2024-10-04'),
(56, 'TK ALHIDAYAH XI BENDOGERIT', '-', 'PC (01),PC (02), PC (03)', '2024-10-04'),
(57, 'TK ALHIDAYAH XI', '-', 'monitor LG', '2024-10-04'),
(58, 'pak ramalan', '-', 'cpu', '2024-10-10'),
(59, 'pak gunawan', '08123354172', 'PC', '2024-11-02'),
(60, 'mbak neny', '-', 'PC powermax', '2024-11-07'),
(61, 'Pak Gunawan', '-', 'PC', '2024-11-13'),
(62, 'P. Gersom', '-', 'cpu', '2024-01-24'),
(63, 'Fajar', '-', 'PC buldoser thannos t22', '2024-11-25'),
(64, 'smpn 2 talun', '-', 'PC + monitor', '2024-11-28'),
(65, 'bu hartantik', '-', 'PC', '2024-12-06'),
(66, 'pak miko', '-', 'PC', '2024-12-13'),
(67, 'Fauzi', '-', 'PC', '2024-12-20'),
(68, 'Bu naning', '-', 'Laptop acer', '2025-01-09'),
(69, 'Bu naning', '085856949943', 'Laptop acer', '2025-01-09'),
(70, 'Dimas anggara', '081330384964', 'laptop lenovo ideapad', '2025-01-10'),
(71, 'bunda slwi', '-', 'laptop HP', '2025-01-11'),
(72, 'bunda slwi', '-', 'laptop toshiba', '2025-01-11'),
(73, 'pak yavi', '082128705528', 'Laptop Asus x441N dan laptop HP', '2025-01-11'),
(74, 'Ifan SMA 3', '-', 'Laptop HP', '2025-01-15'),
(75, 'pak yavi', '082128705528', 'Laptop Asus x441N', '2025-01-11'),
(76, 'Pak Bram', '082336477777', 'Laptop Toshiba', '2025-01-16'),
(77, 'pak', '-', 'laptop acer aspire', '2025-01-16'),
(78, 'Pak Yavi', '-', 'laptop acer aspire', '2025-01-16'),
(79, 'Pak bay', '-', 'Laptop Asus', '2025-01-17'),
(80, 'Mas hako', '-', 'Laptop Dell inspiron', '2025-01-16'),
(81, 'mas imanda', '-', 'laptop HP hitam', '2025-01-20'),
(82, 'pak yusro', '-', 'Laptop acer Aspire', '2025-01-20'),
(83, 'mas imanda', '-', 'Laptop HP', '2025-02-28'),
(84, 'angger', '-', 'Laptop lenovo', '2024-12-12'),
(85, 'bu ratna sma 3', '-', 'laptop Acer', '2024-12-12'),
(86, 'bu septi', '085784164906', 'Laptop Asus', '2024-12-13'),
(87, 'pak fathur', '-', 'laptop lenovo', '2024-12-14'),
(88, 'uma', '085173334996', 'Laptop acer  Aspire', '2024-12-14'),
(89, 'Tito', '081547180724', 'Acer swif', '2024-12-15'),
(90, 'satria', '-', 'Laptop lenovo', '2024-12-17'),
(91, 'kosnindas', '-', 'Laptop HP', '2024-12-18'),
(92, 'pak kus', '-', 'laptop acer', '2024-12-19'),
(93, 'pak fauzi', '085645283534', 'laptop hp', '2024-12-20'),
(94, 'bu ana', '-', 'laptop hp', '2024-12-20'),
(95, 'kamila', '085730054896', 'laptop acer', '2024-12-23'),
(96, 'Tika', '085745301378', 'laptop lenovo', '2024-12-30'),
(97, 'nurul', '-', 'laptop lenovo', '2024-12-30'),
(98, 'Fauzi', '-', 'Laptop HP', '2024-12-30'),
(99, 'putri', '-', 'Laptop notebook Dell hitam core i5', '2025-01-03'),
(100, 'rara', '-', 'Laptop advan', '2025-01-07'),
(101, 'pak Alex', '-', 'Laptop acer aspire', '2025-01-08'),
(102, 'bu pista', '081315481104', 'laptop acer', '2025-01-09'),
(103, 'yofa', '-', 'laptop toshiba c800', '2025-01-27'),
(104, 'Bu ayu', '-', 'Laptop Asus', '2025-01-31'),
(105, 'Akbar', '188', 'PC', '2025-02-02'),
(106, 'Akbar', '-', 'cpu Asus', '2025-02-11'),
(107, 'Drajad', '-', 'Lenovo legion', '2025-02-18'),
(108, 'Akbar', '-', 'Laptop Lenovo', '2025-02-18'),
(109, 'Drajad', '-', 'PC', '2025-02-22'),
(110, 'Pandu', '08123456789', 'Asus ROG Purba', '2025-03-17'),
(111, 'Yuuki', '35730527376', 'Lenovo legion Y530', '2025-03-17'),
(112, 'Akbar', '08123456789', 'Lenovo legion Y530', '2025-03-17'),
(113, 'Akbar', '087654345321', 'Lenovo legion Y530', '2025-03-17'),
(114, 'adam', '911', 'Lenovo legion', '2025-04-09'),
(115, 'Mas mifta', '08123456789', 'Lenovo legion', '2025-04-24'),
(116, 'drajad', '8676878878786', 'Lenovo legion', '2025-04-29'),
(117, 'Adam', '081245361715', 'Lenovo Legion', '2025-05-05'),
(118, 'Haris', '081545166676', 'Laptop asus e 431', '2025-05-06'),
(119, 'Bu Filda', '081234325432', 'Asus Notebook', '2025-05-16');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_perbaikan`
--

CREATE TABLE `riwayat_perbaikan` (
  `id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `kelengkapan` text DEFAULT NULL,
  `tgl_masuk` date NOT NULL,
  `tgl_keluar` date DEFAULT NULL,
  `status` enum('Selesai','Diproses','Menunggu Sparepart','SL') NOT NULL DEFAULT 'Diproses',
  `kasus` text NOT NULL,
  `analisis_kasus` text DEFAULT NULL,
  `biaya` decimal(10,2) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_perbaikan`
--

INSERT INTO `riwayat_perbaikan` (`id`, `pelanggan_id`, `kelengkapan`, `tgl_masuk`, `tgl_keluar`, `status`, `kasus`, `analisis_kasus`, `biaya`, `deleted_at`) VALUES
(32, 35, 'PC', '2024-01-19', '2025-05-06', 'Selesai', 'Fan nyala tapi tidak tampil dilayar', '', 210000.00, NULL),
(33, 36, 'PC', '2024-02-01', '2025-05-06', 'Selesai', 'mati', 'ganti mainboard', 935000.00, NULL),
(35, 38, '-', '2024-02-15', '2024-02-16', 'Selesai', 'tidak bisa booting', NULL, 0.00, NULL),
(36, 39, 'PC', '2024-02-27', '2024-02-29', 'Selesai', 'ganti motherboard', NULL, 425000.00, NULL),
(37, 40, 'PC', '2024-03-01', NULL, 'Selesai', 'error', NULL, 40000.00, NULL),
(38, 41, '-', '2024-02-17', '2024-03-03', 'Selesai', '-', NULL, 720000.00, NULL),
(39, 42, '-', '2024-01-16', NULL, 'Selesai', 'install windows 10', NULL, 75000.00, NULL),
(40, 42, '-', '2024-02-16', NULL, 'Selesai', 'Install Windows 10', NULL, 75000.00, NULL),
(41, 43, '-', '2024-02-28', NULL, 'Selesai', 'Tidak nyala', NULL, 0.00, NULL),
(42, 44, '-', '2024-06-03', NULL, 'Selesai', 'lemot', 'Ganti SSD 512 GB', 0.00, NULL),
(43, 45, '-', '2024-05-18', NULL, 'Selesai', 'mati', NULL, 0.00, NULL),
(44, 46, '-', '2024-08-05', '2024-08-02', 'Selesai', 'tidak bisa nyala', NULL, 0.00, NULL),
(45, 47, '-', '2024-08-29', NULL, 'Selesai', 'tulisan Reboot', 'Ganti SSD 128 dan service + install', 350000.00, NULL),
(46, 48, '-', '2024-02-11', '2024-09-29', 'Selesai', 'cek', 'Ganti alat', 250000.00, NULL),
(47, 49, '-', '2024-08-13', NULL, 'Selesai', 'HDD tidak terbaca', NULL, 725000.00, NULL),
(48, 50, '-', '2024-08-22', NULL, 'Selesai', 'monitor ngeblank hitam', NULL, 0.00, NULL),
(49, 51, '-', '2024-08-27', '2024-08-27', 'Selesai', 'No Display, Gambar Ngeblok', 'service maintenance + ganti pasta', 75000.00, NULL),
(50, 52, '-', '2024-08-29', '2024-08-31', 'Selesai', 'Install Windows', NULL, 0.00, NULL),
(51, 53, 'kabel power + kabel hdmi', '2024-09-02', NULL, 'Selesai', 'monitor berkedip-kedip', NULL, 175000.00, NULL),
(52, 54, '-', '2024-09-06', NULL, 'Selesai', 'cek', NULL, 75000.00, NULL),
(55, 56, 'Monitor LG', '2024-10-04', '2024-10-07', 'Selesai', 'CEK', NULL, 0.00, NULL),
(56, 57, 'mouse + keyboard +kabel power', '2024-10-04', NULL, 'Selesai', 'CEK', NULL, 0.00, NULL),
(57, 58, '-', '2024-10-10', '2024-10-14', 'Selesai', 'cek (bersihkan dan install)', 'bong maintenance dan install ulang', 100000.00, NULL),
(58, 59, '-', '2024-11-02', '2024-11-14', 'Selesai', 'Gampang mati', 'Ganti motherboard', 0.00, NULL),
(59, 60, '-', '2024-11-07', '2024-11-08', 'Selesai', 'keyboard tidak bisa digunakan', NULL, 0.00, NULL),
(60, 61, '-', '2024-11-13', '2025-01-04', 'Selesai', 'install windows', 'Ganti motherboard + SSD', 885000.00, NULL),
(61, 62, '-', '2024-01-24', NULL, 'Selesai', 'mati', NULL, 0.00, NULL),
(62, 63, '-', '2024-11-25', NULL, 'Selesai', 'cek', NULL, 75000.00, NULL),
(63, 64, 'kabel power pc', '2024-11-28', '2024-12-03', 'Selesai', 'mati', NULL, 0.00, NULL),
(64, 65, '-', '2024-12-06', '2024-12-09', 'Selesai', 'lemot + tidak mendeteksi flashdisk', 'Ganti motherboard', 600000.00, NULL),
(65, 66, '-', '2024-12-13', '2024-12-23', 'Selesai', 'tambah HDD', 'Service + tambah HDD', 465000.00, NULL),
(66, 67, '-', '2024-12-20', '2025-01-02', 'Selesai', 'install ulang windows', 'Ganti Ram DDR3 8 GB', 0.00, NULL),
(68, 69, 'tas + cas', '2025-01-09', '2025-02-20', 'Selesai', 'Ganti SSD 256 GB', NULL, 0.00, NULL),
(69, 70, 'cas', '2025-01-10', NULL, 'Selesai', 'tempat laptop pecah', 'Service engsel', 175000.00, NULL),
(70, 71, 'cas', '2025-01-11', '2025-01-16', 'Selesai', 'cek', 'Ganti keyboard', 300000.00, NULL),
(71, 72, 'cas dan tas', '2025-01-11', '2025-01-13', 'Selesai', 'cek', 'Service keyboard', 100000.00, NULL),
(73, 74, '-', '2025-01-15', '2025-01-20', 'Selesai', 'Tidak masuk windows 10', 'Ganti fan dan Istall windows', 325000.00, NULL),
(74, 75, 'cas', '2025-01-11', '2025-01-13', 'Selesai', 'Ganti keyboard', 'Ganti keyboard', 250000.00, NULL),
(75, 76, 'cas', '2025-01-16', '2025-01-18', 'Selesai', 'keyboard tidak bisa ditekan + smadav', 'Ganti keyboard', 250000.00, NULL),
(77, 78, 'cas', '2025-01-16', '2025-01-16', 'Selesai', 'dicas tidak bisa ngisi + mati sendiri', 'Ganti cas', 225000.00, NULL),
(78, 79, 'tas + cas', '2025-01-17', '2025-01-20', 'Selesai', 'Ganti keyboard', NULL, 250000.00, NULL),
(79, 80, 'cas', '2025-01-16', '2025-01-20', 'Selesai', 'keyboard rusak', 'Bongkar ganti pasta+ servis bongkar mesin', 150000.00, NULL),
(80, 81, 'cas', '2025-01-20', '2025-01-24', 'Selesai', 'layar tidak display tapi dicas masuk', 'Ganti motherboard', 900000.00, NULL),
(81, 82, 'cas', '2025-01-20', '2025-01-24', 'Selesai', 'Ganti baterai dan install windows', 'Ganti keyboard + Ganti baterai ori', 595000.00, NULL),
(83, 84, 'cas', '2024-12-12', '2024-12-16', 'Selesai', 'cek', NULL, 625000.00, NULL),
(84, 85, 'cas + tas', '2024-12-12', '2024-12-13', 'Selesai', 'install ulang windows', NULL, 75000.00, NULL),
(85, 86, 'cas', '2024-12-13', '2024-12-16', 'Selesai', 'Install ulang windows + aplikasi kamtasia', NULL, 75000.00, NULL),
(86, 87, 'tas', '2024-12-14', '2024-12-16', 'Selesai', 'Ganti LCD', NULL, 600000.00, NULL),
(87, 88, 'cas', '2024-12-14', '2024-12-16', 'Selesai', 'service kabel LCD', NULL, 150000.00, NULL),
(88, 89, '-', '2024-12-15', '2024-12-16', 'Selesai', 'install windows', NULL, 75000.00, NULL),
(89, 90, 'tas', '2024-12-17', '2025-01-07', 'Selesai', 'keyboard angka 7 error', NULL, 250000.00, NULL),
(90, 91, '-', '2024-12-18', '0000-00-00', 'Selesai', 'tidak bisa diklik', '', 0.00, NULL),
(91, 92, 'cas+tas', '2024-12-19', NULL, 'Diproses', 'keyboardnya nyangkut', NULL, 0.00, NULL),
(92, 93, 'cas', '2024-12-20', NULL, 'Diproses', 'cek', NULL, 0.00, NULL),
(93, 94, 'cas', '2024-12-20', '2024-12-30', 'Selesai', 'service jalur keyboard', NULL, 250000.00, NULL),
(94, 90, '-', '2024-12-23', '2025-01-07', 'Selesai', 'ganti keyboard', NULL, 250000.00, NULL),
(95, 94, 'cas', '2024-12-25', '2024-12-30', 'Selesai', 'ganti keyboard', NULL, 250000.00, NULL),
(96, 95, 'cas', '2024-12-23', '2024-12-30', 'Selesai', 'Ganti SSD 256 GB', NULL, 855000.00, NULL),
(97, 96, 'cas', '2024-12-30', '2025-01-02', 'Selesai', 'cek LCD keyboard', NULL, 590000.00, NULL),
(98, 97, 'tas', '2024-12-30', '2024-12-31', 'Selesai', 'Ganti keyboard', '', 250000.00, NULL),
(99, 98, '-', '2024-12-30', '2025-01-01', 'Selesai', 'Ganti kipas + baterai', '-', 825000.00, NULL),
(100, 98, '-', '2024-12-30', '2025-01-01', 'Selesai', 'Ganti SSD + service', '-', 625000.00, NULL),
(101, 99, 'cas + tas', '2025-01-03', '2025-01-04', 'Selesai', 'Aktifasi microsoft', NULL, 625000.00, NULL),
(103, 101, 'cas + tas', '2025-01-08', '2025-01-08', 'Selesai', 'cek', NULL, 75000.00, NULL),
(104, 102, 'cas', '2025-01-09', '2025-01-10', 'Selesai', 'cursor tidak aktif', NULL, 50000.00, NULL),
(105, 103, 'cas', '2025-01-27', NULL, 'Diproses', 'baterai tidak mau mengisi + update chrome', 'Ganti baterai', 0.00, NULL),
(107, 83, 'cas', '2025-01-28', '2025-01-31', 'Diproses', 'layar berkedip', 'service kabel flexi lcd', 0.00, NULL),
(108, 104, 'tas + cas', '2025-01-31', NULL, 'Diproses', 'Install windows + cek keyboard', NULL, 0.00, NULL),
(118, 100, '-', '2025-01-07', NULL, 'Diproses', 'Baterai Turun derastis', NULL, 0.00, NULL),
(128, 117, 'Tas+Charger', '2025-05-05', '2025-05-06', 'Diproses', 'Batre Rusak', '', 0.00, NULL),
(129, 118, 'charger saja', '2025-05-06', NULL, 'Diproses', 'Cas tidak masuk', NULL, 0.00, NULL),
(131, 119, 'Tas, charger, dan mouse', '2025-05-16', '2025-05-16', 'Selesai', 'Layar Rusak', 'Kabel layar putus', 500000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin'),
(2, 'petugas', 'petugas'),
(4, 'admin 2', 'Admin123'),
(9, 'admin 3', 'Admin1234'),
(10, 'admin 4', 'Admin123'),
(11, 'drajad', '$2y$10$ZM9nlcIrcMa7ozuzFLTlqu45AoTVOjPSeR/cUpztsijceTNJAduhq'),
(12, 'yuda', '$2y$10$HSNkPcodbCY1DnkP9Ac9B.TPYnWUGLsJFCN0XNXLbzJoMqVJ0WVWa'),
(13, 'akbar', '$2y$10$6L7GECL77VWnSDl77WvAK./zwcj4AsjhxOnknIktkDNBzonKpdRcS'),
(15, 'adam', '$2y$10$oDXLiLV3Aabip45iGyk2ZOjN/1pAvGPN7CJAab1E5qlqTjbZwwqte'),
(16, 'admin2', '$2y$10$Ky/1iIKgV7gFdgNLcpS3iebHkC6paIgYe511FPB/H2HDpJqkHO3f2'),
(17, 'sigit', '$2y$10$D6r41PQEljyt4Tp5vAiBDOlrYeevLN6vOO9agMnQApHB3vrSHNkkS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `riwayat_perbaikan`
--
ALTER TABLE `riwayat_perbaikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pelanggan` (`pelanggan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `riwayat_perbaikan`
--
ALTER TABLE `riwayat_perbaikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `riwayat_perbaikan`
--
ALTER TABLE `riwayat_perbaikan`
  ADD CONSTRAINT `fk_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `riwayat_perbaikan_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
