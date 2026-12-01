-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 04:57 AM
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
-- Database: `pengaduan_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `created_at`) VALUES
(1, 3, 'reply.create', 'Balasan pelapor di pengaduan #1', '::1', '2026-12-01 01:07:14'),
(2, 2, 'reply.create', 'Balasan petugas di pengaduan #1', '::1', '2026-12-01 01:09:52'),
(3, 2, 'complaint.status', 'Pengaduan #1 → status Selesai', '::1', '2026-12-01 01:10:01'),
(4, 2, 'complaint.status', 'Pengaduan #1 → status Diproses', '::1', '2026-12-01 02:03:39'),
(5, 3, 'complaint.create', 'Pengaduan #2 nomor PGD-20261201-0002 dibuat', '::1', '2026-12-01 02:04:36'),
(6, 1, 'auth.login', 'Login berhasil sebagai admin', '::1', '2026-12-01 02:13:47'),
(7, 1, 'auth.login', 'Login berhasil sebagai admin', '::1', '2026-12-01 03:24:34'),
(8, 1, 'user.update', 'Edit user #4 (rangga)', '::1', '2026-12-01 03:28:50'),
(9, 1, 'auth.logout', 'Logout', '::1', '2026-12-01 03:28:58'),
(10, 2, 'auth.login', 'Login berhasil sebagai petugas', '::1', '2026-12-01 03:29:13'),
(11, 2, 'auth.logout', 'Logout', '::1', '2026-12-01 03:29:31'),
(12, 3, 'auth.login', 'Login berhasil sebagai pelapor', '::1', '2026-12-01 03:29:44'),
(13, 3, 'complaint.create', 'Pengaduan #3 nomor PGD-20261201-0003 dibuat', '::1', '2026-12-01 03:30:04'),
(14, 3, 'complaint.create', 'Pengaduan #4 nomor PGD-20261201-0004 dibuat', '::1', '2026-12-01 03:31:31'),
(15, 3, 'complaint.create', 'Pengaduan #5 nomor PGD-20261201-0005 dibuat', '::1', '2026-12-01 03:32:00'),
(16, 3, 'auth.logout', 'Logout', '::1', '2026-12-01 03:33:05'),
(17, 2, 'auth.login', 'Login berhasil sebagai petugas', '::1', '2026-12-01 03:33:25'),
(18, 2, 'auth.logout', 'Logout', '::1', '2026-12-01 03:34:08'),
(19, 1, 'auth.login', 'Login berhasil sebagai admin', '::1', '2026-12-01 03:34:34'),
(20, 1, 'auth.logout', 'Logout', '::1', '2026-12-01 03:35:30'),
(21, 3, 'auth.login', 'Login berhasil sebagai pelapor', '::1', '2026-12-01 03:35:43'),
(22, 3, 'reply.create', 'Balasan pelapor di pengaduan #5', '::1', '2026-12-01 03:40:07'),
(23, 3, 'auth.logout', 'Logout', '::1', '2026-12-01 03:49:01'),
(24, 4, 'auth.login', 'Login berhasil sebagai pelapor', '::1', '2026-12-01 03:49:08'),
(25, 4, 'auth.logout', 'Logout', '::1', '2026-12-01 03:49:22'),
(26, 3, 'auth.login', 'Login berhasil sebagai pelapor', '::1', '2026-12-01 03:49:34'),
(27, 3, 'auth.logout', 'Logout', '::1', '2026-12-01 03:49:51'),
(28, 2, 'auth.login', 'Login berhasil sebagai petugas', '::1', '2026-12-01 03:50:02');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`, `is_active`) VALUES
(1, 'Fasilitas Sekolah', 1),
(2, 'Kebersihan', 1),
(3, 'Pelayanan Administrasi', 1),
(4, 'Sarana dan Prasarana', 1),
(5, 'Lainnya', 1);

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(10) UNSIGNED NOT NULL,
  `nomor_pengaduan` varchar(30) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `nomor_pengaduan`, `user_id`, `category_id`, `judul`, `isi`, `tanggal`, `status`) VALUES
(1, 'PGD-20261201-0001', 3, 2, 'kamar mandi', 'kotor jelek', '2026-12-01 07:35:44', 'Diproses'),
(2, 'PGD-20261201-0002', 3, 1, 'kamar mandi', 'jelek', '2026-12-01 09:04:36', 'Baru'),
(3, 'PGD-20261201-0003', 3, 5, 'buly', 'meninggal', '2026-12-01 10:30:04', 'Baru'),
(4, 'PGD-20261201-0004', 3, 1, 'kamar mandi', 'J', '2026-12-01 10:31:31', 'Baru'),
(5, 'PGD-20261201-0005', 3, 1, 'kamar mandi', 'J', '2026-12-01 10:32:00', 'Baru');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_attachments`
--

CREATE TABLE `complaint_attachments` (
  `id` int(10) UNSIGNED NOT NULL,
  `complaint_id` int(10) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL,
  `uploaded_by` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint_attachments`
--

INSERT INTO `complaint_attachments` (`id`, `complaint_id`, `file_name`, `original_name`, `mime_type`, `file_size`, `uploaded_by`, `created_at`) VALUES
(1, 3, 'c6e464f6414f66a5ef30d840d77c7c83.jpg', 'images (5).jpg', 'image/jpeg', 9942, 3, '2026-12-01 03:30:04'),
(2, 4, '1ef0231a36e05eaa7fd447d2dca88dd5.png', 'tugas.png', 'image/png', 127501, 3, '2026-12-01 03:31:31'),
(3, 5, '9178298964d16ac838ad6ef4cc87a7bb.png', 'tugas.png', 'image/png', 127501, 3, '2026-12-01 03:32:00');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_history`
--

CREATE TABLE `complaint_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `complaint_id` int(10) UNSIGNED NOT NULL,
  `old_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `changed_by` int(10) UNSIGNED NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint_history`
--

INSERT INTO `complaint_history` (`id`, `complaint_id`, `old_status`, `new_status`, `changed_by`, `note`, `created_at`) VALUES
(1, 1, NULL, 'Baru', 3, 'Pengaduan dibuat (backfill)', '2026-12-01 00:59:28'),
(2, 1, 'Diproses', 'Selesai', 2, NULL, '2026-12-01 01:10:01'),
(3, 1, 'Selesai', 'Diproses', 2, NULL, '2026-12-01 02:03:39'),
(4, 2, NULL, 'Baru', 3, 'Pengaduan dibuat', '2026-12-01 02:04:36'),
(5, 3, NULL, 'Baru', 3, 'Pengaduan dibuat', '2026-12-01 03:30:04'),
(6, 4, NULL, 'Baru', 3, 'Pengaduan dibuat', '2026-12-01 03:31:31'),
(7, 5, NULL, 'Baru', 3, 'Pengaduan dibuat', '2026-12-01 03:32:00');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_replies`
--

CREATE TABLE `complaint_replies` (
  `id` int(10) UNSIGNED NOT NULL,
  `complaint_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_internal` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint_replies`
--

INSERT INTO `complaint_replies` (`id`, `complaint_id`, `user_id`, `message`, `is_internal`, `created_at`) VALUES
(1, 1, 3, 'njay', 0, '2026-12-01 01:07:14'),
(2, 1, 2, 'bjir', 0, '2026-12-01 01:09:52'),
(3, 5, 3, 'bjir', 0, '2026-12-01 03:40:07');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `complaint_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `complaint_id`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 2, 1, 'Balasan baru dari pelapor', 'Pelapor membalas pengaduan PGD-20261201-0001 (kamar mandi).', '/TUGAS_PAK_IBNU/pengaduan-sekolah/petugas/detail.php?id=1', 1, '2026-12-01 01:07:14'),
(2, 3, 1, 'Balasan baru dari petugas', 'Petugas membalas pengaduan PGD-20261201-0001 (kamar mandi).', '/TUGAS_PAK_IBNU/pengaduan-sekolah/pelapor/detail.php?id=1', 1, '2026-12-01 01:09:52'),
(3, 3, 1, 'Status pengaduan diperbarui', 'Pengaduan PGD-20261201-0001 (kamar mandi) berubah menjadi Selesai.', '/TUGAS_PAK_IBNU/pengaduan-sekolah/pelapor/detail.php?id=1', 1, '2026-12-01 01:10:01'),
(4, 3, 1, 'Status pengaduan diperbarui', 'Pengaduan PGD-20261201-0001 (kamar mandi) berubah menjadi Diproses.', '/pengaduan-sekolah/pelapor/detail.php?id=1', 1, '2026-12-01 02:03:39'),
(5, 2, NULL, 'Pengaduan baru masuk', 'Pengaduan PGD-20261201-0002 (kamar mandi) telah dikirim.', '2', 1, '2026-12-01 02:04:36'),
(6, 2, 3, 'Pengaduan baru masuk', 'Pengaduan PGD-20261201-0003 (buly) telah dikirim.', '/TUGAS_PAK_IBNU/pengaduan-sekolah/petugas/detail.php?id=3', 1, '2026-12-01 03:30:04'),
(7, 2, 4, 'Pengaduan baru masuk', 'Pengaduan PGD-20261201-0004 (kamar mandi) telah dikirim.', '/TUGAS_PAK_IBNU/pengaduan-sekolah/petugas/detail.php?id=4', 1, '2026-12-01 03:31:31'),
(8, 2, 5, 'Pengaduan baru masuk', 'Pengaduan PGD-20261201-0005 (kamar mandi) telah dikirim.', '/TUGAS_PAK_IBNU/pengaduan-sekolah/petugas/detail.php?id=5', 1, '2026-12-01 03:32:00'),
(9, 2, 5, 'Balasan baru dari pelapor', 'Pelapor membalas pengaduan PGD-20261201-0005 (kamar mandi).', '/pengaduan-sekolah/petugas/detail.php?id=5', 1, '2026-12-01 03:40:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pelapor','petugas','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Administrator', 'admin', '$2y$10$EIoJq89x7shgc9s.4lyM3.2s2rM4jXQyq3NJy6A0EVCQWl8uE2ohO', 'admin'),
(2, 'Petugas Sekolah', 'petugas', '$2y$10$EIoJq89x7shgc9s.4lyM3.2s2rM4jXQyq3NJy6A0EVCQWl8uE2ohO', 'petugas'),
(3, 'Siswa Contoh', 'pelapor', '$2y$10$EIoJq89x7shgc9s.4lyM3.2s2rM4jXQyq3NJy6A0EVCQWl8uE2ohO', 'pelapor'),
(4, 'rangga', 'rangga', '$2y$10$eBKb4P2fcb2GtzYymyAETuHOC2ar5/4obzLEjAQuqQ9itO8ywIeq6', 'pelapor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_log_user` (`user_id`),
  ADD KEY `idx_log_created` (`created_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nomor_pengaduan` (`nomor_pengaduan`),
  ADD KEY `fk_complaints_user` (`user_id`),
  ADD KEY `fk_complaints_category` (`category_id`);

--
-- Indexes for table `complaint_attachments`
--
ALTER TABLE `complaint_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_att_complaint` (`complaint_id`),
  ADD KEY `fk_att_user` (`uploaded_by`);

--
-- Indexes for table `complaint_history`
--
ALTER TABLE `complaint_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hist_complaint` (`complaint_id`),
  ADD KEY `fk_hist_user` (`changed_by`);

--
-- Indexes for table `complaint_replies`
--
ALTER TABLE `complaint_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_rep_complaint` (`complaint_id`),
  ADD KEY `fk_rep_user` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notif_complaint` (`complaint_id`),
  ADD KEY `idx_notif_user_read` (`user_id`,`is_read`);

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
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `complaint_attachments`
--
ALTER TABLE `complaint_attachments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `complaint_history`
--
ALTER TABLE `complaint_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `complaint_replies`
--
ALTER TABLE `complaint_replies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `fk_complaints_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_complaints_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `complaint_attachments`
--
ALTER TABLE `complaint_attachments`
  ADD CONSTRAINT `fk_att_complaint` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_att_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `complaint_history`
--
ALTER TABLE `complaint_history`
  ADD CONSTRAINT `fk_hist_complaint` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hist_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `complaint_replies`
--
ALTER TABLE `complaint_replies`
  ADD CONSTRAINT `fk_rep_complaint` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rep_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_complaint` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
