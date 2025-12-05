-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 03:35 PM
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
-- Database: `arsip_smk_kihajar_dewantara`
--

-- --------------------------------------------------------

--
-- Table structure for table `disposisi`
--

CREATE TABLE `disposisi` (
  `id_disposisi` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `tanggal_disposisi` timestamp NOT NULL DEFAULT current_timestamp(),
  `isi_disposisi` text NOT NULL,
  `disposisi_oleh` int(11) NOT NULL,
  `diteruskan_ke_user` int(11) DEFAULT NULL,
  `diteruskan_ke_role` varchar(50) DEFAULT NULL,
  `status_disposisi` enum('pending','selesai','ditindaklanjuti') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disposisi`
--

INSERT INTO `disposisi` (`id_disposisi`, `id_surat`, `tanggal_disposisi`, `isi_disposisi`, `disposisi_oleh`, `diteruskan_ke_user`, `diteruskan_ke_role`, `status_disposisi`, `created_at`) VALUES
(1, 1, '2025-06-24 12:05:56', 'disposisi', 7, NULL, 'guru', 'pending', '2025-06-24 12:05:56');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_surat`
--

CREATE TABLE `kategori_surat` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_surat`
--

INSERT INTO `kategori_surat` (`id_kategori`, `nama_kategori`) VALUES
(6, 'Akademik'),
(2, 'Edaran'),
(5, 'Kepegawaian'),
(4, 'Kesiswaan'),
(3, 'Keuangan'),
(7, 'Pengumuman'),
(1, 'Undangan');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `id_referensi` int(11) DEFAULT NULL,
  `tabel_referensi` varchar(50) DEFAULT NULL,
  `waktu_aktivitas` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `id_referensi`, `tabel_referensi`, `waktu_aktivitas`) VALUES
(1, 6, 'Menambah surat masuk: 001/SM/XI/2025', 1, 'surat', '2025-06-24 06:10:58'),
(2, 7, 'Membuat disposisi untuk surat ID: 1', 1, 'disposisi', '2025-06-24 12:05:56'),
(3, 6, 'Menambah surat masuk: 002/BK/XI/2025', 3, 'surat', '2025-06-24 12:09:31');

-- --------------------------------------------------------

--
-- Table structure for table `surat`
--

CREATE TABLE `surat` (
  `id_surat` int(11) NOT NULL,
  `jenis_surat` enum('masuk','keluar') NOT NULL,
  `nomor_surat` varchar(100) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `pengirim` varchar(150) DEFAULT NULL,
  `tujuan` varchar(150) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat`
--

INSERT INTO `surat` (`id_surat`, `jenis_surat`, `nomor_surat`, `tanggal_surat`, `perihal`, `pengirim`, `tujuan`, `file_path`, `id_kategori`, `keterangan`, `created_at`, `updated_at`, `created_by`) VALUES
(1, 'masuk', '001/SM/XI/2025', '2025-06-18', 'undangan rapat kordinasi', 'dinas pendidikan labuhan batu selatan', NULL, 'uploads/surat_masuk/surat_masuk_685a4172476b7.pdf', 1, 'Tindak lanjut dari rapat tanggal 10 Juni 2025, Untuk arsip dan pertimbangan direktur', '2025-06-24 06:10:58', '2025-06-24 06:10:58', 6),
(3, 'masuk', '002/BK/XI/2025', '2025-06-18', 'undangan kordinasi lingkungan', 'dinas lingkungan', NULL, 'uploads/surat_masuk/surat_masuk_685a957bd02bc.pdf', 1, 'mengundang pihak sekolah dan murid untuk lebih peduli lingkungan', '2025-06-24 12:09:31', '2025-06-24 12:09:31', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kepala_sekolah','guru','tu') NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `email`, `created_at`, `updated_at`) VALUES
(6, 'Administrator', 'admin', 'admin123', 'admin', NULL, '2025-06-19 09:26:32', '2025-06-19 09:26:32'),
(7, 'Kepala Sekolah', 'kepsek', 'kepsek123', 'kepala_sekolah', NULL, '2025-06-19 09:26:32', '2025-06-19 09:26:32'),
(8, 'Tata Usaha', 'tu', 'tu123', 'tu', NULL, '2025-06-19 09:26:32', '2025-06-19 09:26:32'),
(9, 'Guru Umum', 'guru', 'guru123', 'guru', NULL, '2025-06-19 09:26:32', '2025-06-19 09:26:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD PRIMARY KEY (`id_disposisi`),
  ADD KEY `id_surat` (`id_surat`),
  ADD KEY `disposisi_oleh` (`disposisi_oleh`),
  ADD KEY `diteruskan_ke_user` (`diteruskan_ke_user`);

--
-- Indexes for table `kategori_surat`
--
ALTER TABLE `kategori_surat`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id_surat`),
  ADD UNIQUE KEY `nomor_surat` (`nomor_surat`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `disposisi`
--
ALTER TABLE `disposisi`
  MODIFY `id_disposisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori_surat`
--
ALTER TABLE `kategori_surat`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `surat`
--
ALTER TABLE `surat`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `disposisi`
--
ALTER TABLE `disposisi`
  ADD CONSTRAINT `disposisi_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat` (`id_surat`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `disposisi_ibfk_2` FOREIGN KEY (`disposisi_oleh`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE,
  ADD CONSTRAINT `disposisi_ibfk_3` FOREIGN KEY (`diteruskan_ke_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `surat`
--
ALTER TABLE `surat`
  ADD CONSTRAINT `surat_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_surat` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `surat_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
