-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2026 at 05:07 AM
-- Server version: 11.7.2-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hse`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_apd`
--

CREATE TABLE `data_apd` (
  `id` int(11) NOT NULL,
  `nama_apd` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_apd`
--

INSERT INTO `data_apd` (`id`, `nama_apd`) VALUES
(21, 'Sepatu Safety'),
(22, 'Sarung Tangan'),
(24, 'Helm Safety'),
(25, 'Kacamata'),
(26, 'Foot Strap');

-- --------------------------------------------------------

--
-- Table structure for table `driver`
--

CREATE TABLE `driver` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `nama_bank` varchar(50) DEFAULT NULL,
  `nomor_rekening` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver`
--

INSERT INTO `driver` (`id`, `nama`, `no_telepon`, `nama_bank`, `nomor_rekening`, `created_at`, `updated_at`) VALUES
(1, 'Ichwana', '082321180105', 'Mandiri', '1630004017680', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(2, 'Adi Sunardi', '082124088020', 'Mandiri', '1630006331139', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(3, 'Isna', '081908228530', 'Mandiri', '1630005643492', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(4, 'Saeful Bahri', '083824306630', 'Mandiri', '1630005093417', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(5, 'Ma\'ruf', '087881491931', 'Mandiri', '1630004085521', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(6, 'Milup', '081233708652', 'Mandiri', '1630004016567', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(7, 'M. Susanto', '081906264843', 'Mandiri', '1630004046333', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(8, 'Rokhman', '087830587830', 'Mandiri', '1630004206424', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(9, 'Dadan', '085891160146', 'Mandiri', '1630004014919', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(10, 'Rowiyan', '083856654251', 'Mandiri', '1630004089671', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(11, 'Romli', '085280010354', 'Mandiri', '1630004014893', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(12, 'Rudiyanto', '081646080256', 'Mandiri', '1630004046101', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(13, 'Iwan Setiawan', '087884016018', 'Mandiri', '1630004016484', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(14, 'Ade. Supriyadi', '087774445533', 'Mandiri', '1630000633233', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(15, 'Agung Rival', '087876544830', 'Mandiri', '1630005567592', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(16, 'Ari Purnomo', '082310314494', 'Mandiri', '1630005604718', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(17, 'Adi Subakti', '081289207972', 'Mandiri', '1630006582392', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(18, 'Samudi', '083827273072', 'Mandiri', '1760003756424', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(19, 'Yudha Kurniawan', '081944209982', 'Mandiri', '1630003200261', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(24, 'Ade Supriadi', '081212214417', 'Mandiri', '1630003794107', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(25, 'Haerul Badri', '089603936084', 'Mandiri', '1630004572098', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(26, 'Kurniawan', '081223757542', 'Mandiri', '1630003793604', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(27, 'Rizki Hermawan', '087811277649', 'Mandiri', '1630005570695', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(28, 'Ade Septian', '083812775669', 'Mandiri', '1630009818777', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(29, 'Samsul Bahri', '087813243254', 'Mandiri', '1630010149659', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(30, 'Amat Ali', '081399607879', 'Mandiri', '1630005917573', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(31, 'Mugni', '083821428793', 'Mandiri', '1140029120949', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(32, 'Sumadi', '083854612956', 'Mandiri', '1630011380048', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(33, 'Haerul Anwar', '087871440515', 'BNI', '1630010223876', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(34, 'Agus Arifandi', '087772226541', 'Mandiri', '1630014567013', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(35, 'Samsul Bahri', '085965821589', 'Mandiri', '0489193856', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(36, 'Solihin', '087849521748', 'Mandiri', '1630002018615', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(37, 'Achmad Achibulloh', '087876159967', 'Mandiri', '1630002006172', '2025-12-15 06:31:24', '2025-12-18 02:13:17'),
(38, 'Suneni', '085929856518', 'Mandiri', '1630002013798', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(39, 'Lamri', '081315444100', 'Mandiri', '1630002020868', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(40, 'Udi', '085218519504', 'Mandiri', '1630002018375', '2025-12-15 06:31:24', '2025-12-16 02:48:39'),
(41, 'Ahmad Taufikulloh', '087852877308', 'Mandiri', '1630002009234', '2025-12-15 06:31:24', '2025-12-18 02:13:17');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `created_at`) VALUES
(11, 40, '4c25e75897acca2524896392711da80585484d2c3eeb35a40347dac7ebf8f31af694652c0cbdfba481e2f09c3801bf57ae2a', '2024-09-28 09:12:16'),
(12, 139, '262562c101f6e3243140bee385a16aedfdcb3725b233c4feb22ccf05b8d2f48406e2cbcf18222117ee00a1c71c01047bc62d', '2025-07-07 22:32:23'),
(13, 223, 'a92869a44218ad2aff9afc64f8423bf3009fd77414fe1d89c913bccaa111cdac350e5754e37b0d7d2ac9b83898afb81b4115', '2025-12-30 06:25:05'),
(14, 223, 'd15efc47797bcbf368fe8b2420cafe3833319deb84143c4ad9c0e8b3e513f057e35839ed9fa28e4f37a93eb0d195000e7d64', '2025-12-30 06:34:24'),
(15, 223, '758d6652d1c8a812a19fca1b91ad2f367fb5f7a6585089aaca5f9ce37af3e0ea', '2025-12-30 06:47:53'),
(16, 223, '1434bc0f8b05483dc05589387cd005e9f782221baabfdb51826eae958f9eb522', '2025-12-30 06:52:17'),
(17, 224, 'ba6c4ffd1b052d6a3415bcec06aa34609a1bee3d6ecd980799502e2c28bf8d59', '2025-12-30 06:54:57'),
(18, 223, '4294cad9f6db431fff8758b67c63273857d06f2bd291b37c5d406304a9af7965', '2025-12-30 06:58:14'),
(19, 223, '0940ebc7c5d47dea829267188628a478b023fd55dbab59a13afe3ee3ec574856', '2025-12-30 07:09:05'),
(20, 223, '9a671bd57ccd57c7b878de588e127443c0604bae91d6cbc653bcc4c661829a06', '2025-12-30 07:09:23'),
(21, 223, '6df1a7b2fa5fcca621b35eaa9b4314d08c980b62a51c39ebe067f93f7da38932', '2026-01-02 01:07:26');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_apd`
--

CREATE TABLE `pengajuan_apd` (
  `id_pengajuan` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `departemen` varchar(100) NOT NULL,
  `jenis_permintaan` enum('baru','penggantian','penambahan') NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_apd`
--

INSERT INTO `pengajuan_apd` (`id_pengajuan`, `nama`, `jenis_kelamin`, `departemen`, `jenis_permintaan`, `keterangan`, `created_at`, `updated_at`) VALUES
(6, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', 'Untuk keperluan lapangan', '2026-01-30 04:20:29', '2026-01-30 10:20:29'),
(7, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', 'Foot Strap sebelumnya rusak', '2026-02-02 03:47:42', '2026-02-02 09:47:42'),
(8, 'VALENTINO TEAS MONELYKO MANTOLAS', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 03:50:01', '2026-02-02 09:50:01'),
(9, 'Gawang', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 03:52:05', '2026-02-02 09:52:05'),
(10, 'Gawang', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 03:53:15', '2026-02-02 09:53:15'),
(11, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 03:53:53', '2026-02-02 09:53:53'),
(12, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 03:56:51', '2026-02-02 09:56:51'),
(13, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 03:58:06', '2026-02-02 09:58:06'),
(14, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 03:58:45', '2026-02-02 09:58:45'),
(15, 'VALENTINO TEAS MONELYKO MANTOLAS', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 04:00:34', '2026-02-02 10:00:34'),
(16, 'VALENTINO TEAS MONELYKO MANTOLAS', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 04:02:47', '2026-02-02 10:02:47'),
(17, 'VALENTINO TEAS MONELYKO MANTOLAS', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 04:05:19', '2026-02-02 10:05:19'),
(18, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', 'Untuk keperluan di lapangan', '2026-02-02 04:06:34', '2026-02-02 10:06:34'),
(19, 'Gawang', 'Laki-laki', 'IT', 'baru', '-', '2026-02-02 04:54:20', '2026-02-02 10:54:20'),
(20, 'Elisa Christian Alfrido Mantolas', 'Laki-laki', 'IT', 'baru', '-', '2026-02-03 01:36:35', '2026-02-03 07:36:35');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_apd_detail`
--

CREATE TABLE `pengajuan_apd_detail` (
  `id_detail` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `nama_apd` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_apd_detail`
--

INSERT INTO `pengajuan_apd_detail` (`id_detail`, `id_pengajuan`, `nama_apd`, `jumlah`) VALUES
(1, 6, 'Foot Strap', 1),
(2, 6, 'Kacamata', 1),
(3, 6, 'Helm Safety', 1),
(4, 6, 'Sarung Tangan', 1),
(5, 7, 'Foot Strap', 1),
(6, 8, 'Kacamata', 1),
(7, 9, 'Foot Strap', 1),
(8, 10, 'Foot Strap', 1),
(9, 11, 'Foot Strap', 1),
(10, 12, 'Foot Strap', 1),
(11, 13, 'Foot Strap', 1),
(12, 14, 'Foot Strap', 1),
(13, 15, 'Foot Strap', 1),
(14, 16, 'Foot Strap', 1),
(15, 17, 'Foot Strap', 1),
(16, 18, 'Foot Strap', 4),
(17, 18, 'Kacamata', 1),
(18, 18, 'Helm Safety', 1),
(19, 18, 'Sarung Tangan', 5),
(20, 18, 'Sepatu Safety', 1),
(21, 19, 'Foot Strap', 1),
(22, 19, 'Kacamata', 2),
(23, 19, 'Helm Safety', 2),
(24, 20, 'Foot Strap', 1),
(25, 20, 'Kacamata', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('vendor','admin','GM','TL','super admin','viewer') NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` int(11) NOT NULL,
  `foto` text NOT NULL,
  `is_active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `username`, `email`, `role`, `password`, `created_at`, `foto`, `is_active`) VALUES
(1, 'Admin Ujo', 'adminujo', 'edomantolas@gmail.com', 'super admin', '$2y$10$8MCMi1uY4EBFM.hUUXJiYeOGk0oZ71ypCkPUUd5go56Gp/vrtvOES', 1726733871, 'foto.png', 1),
(223, 'Edo', 'edo', '11edomantolas@gmail.com', 'super admin', '$2y$10$3ahFV5xuNLGQ78507FNSaO5r7HmmyC7my7z2pWP2bUkFTgB0GGmUO', 1763689091, 'user.png', 1),
(224, 'Elisa Christian', 'Elisa Christian', 'edo@gmail.com', 'admin', '$2y$10$tLYqi4QaQ0iFg83WnLlyJO.GuhS747rnYXRLAdxgk0qSBcc2irIeC', 1766040671, 'user.png', 1),
(225, 'edomantolas', 'edom', 'mantolasedo@gmail.com', 'admin', '$2y$10$XXiSpZhP8Jk1rfMCHMSan.Y1awsq9OX.eXfU3hvdN5XWFzAGYy6w2', 1767081864, 'user.png', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_apd`
--
ALTER TABLE `data_apd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver`
--
ALTER TABLE `driver`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan_apd`
--
ALTER TABLE `pengajuan_apd`
  ADD PRIMARY KEY (`id_pengajuan`);

--
-- Indexes for table `pengajuan_apd_detail`
--
ALTER TABLE `pengajuan_apd_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pengajuan` (`id_pengajuan`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_apd`
--
ALTER TABLE `data_apd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `driver`
--
ALTER TABLE `driver`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `pengajuan_apd`
--
ALTER TABLE `pengajuan_apd`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pengajuan_apd_detail`
--
ALTER TABLE `pengajuan_apd_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengajuan_apd_detail`
--
ALTER TABLE `pengajuan_apd_detail`
  ADD CONSTRAINT `pengajuan_apd_detail_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan_apd` (`id_pengajuan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
