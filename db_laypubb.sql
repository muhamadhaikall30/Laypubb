-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 13, 2024 at 03:35 PM
-- Server version: 10.1.36-MariaDB
-- PHP Version: 7.2.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_laypubb`
--

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_akta`
--

CREATE TABLE `pendaftaran_akta` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nama_ayah` varchar(255) NOT NULL,
  `nama_ibu` varchar(255) NOT NULL,
  `tanggal_pendaftaran` date NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pendaftaran_akta`
--

INSERT INTO `pendaftaran_akta` (`id`, `user_id`, `nama`, `nik`, `tempat_lahir`, `tanggal_lahir`, `nama_ayah`, `nama_ibu`, `tanggal_pendaftaran`, `status`) VALUES
(1, 2, 'coki', '28383888', 'Sukabumi', '2000-02-10', 'uu', 'ii', '2024-06-29', 'Pending'),
(2, 3, 'Agan', '12345', 'Sukabumi', '2002-03-11', 'ujsq', 'asjs', '2024-06-29', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_kk`
--

CREATE TABLE `pendaftaran_kk` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `no_kk` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_pendaftaran` date NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pendaftaran_kk`
--

INSERT INTO `pendaftaran_kk` (`id`, `user_id`, `nama`, `nik`, `no_kk`, `alamat`, `tanggal_pendaftaran`, `status`) VALUES
(1, 2, 'coki', '39293923', '32432434', 'SUkanumi', '2024-06-29', 'Disetujui'),
(2, 3, 'Agan', '53534554', '23232424342', 'Sukabumi', '2024-07-03', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_ktp`
--

CREATE TABLE `pendaftaran_ktp` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `agama` varchar(50) NOT NULL,
  `tanggal_pendaftaran` date NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pendaftaran_ktp`
--

INSERT INTO `pendaftaran_ktp` (`id`, `user_id`, `nama`, `nik`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `tanggal_pendaftaran`, `status`) VALUES
(5, 2, 'coki', '1920219', 'sukabumi', '2003-10-30', 'Laki-laki', 'Islam', '2024-06-29', 'Pending'),
(6, 3, 'Agan', '2332332', 'sdsdsdsdsdsds', '2000-02-03', 'Laki-laki', 'Islam', '2024-06-29', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_surat_pindah`
--

CREATE TABLE `pendaftaran_surat_pindah` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `alamat_lama` text NOT NULL,
  `alamat_baru` text NOT NULL,
  `alasan_pindah` text NOT NULL,
  `tanggal_pindah` date NOT NULL,
  `tanggal_pendaftaran` date NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pendaftaran_surat_pindah`
--

INSERT INTO `pendaftaran_surat_pindah` (`id`, `user_id`, `nama`, `nik`, `alamat_lama`, `alamat_baru`, `alasan_pindah`, `tanggal_pindah`, `tanggal_pendaftaran`, `status`) VALUES
(1, 2, 'coki', '39293923', 'Sukabumi', 'Cianjur', 'Gawe', '2024-06-29', '2024-06-29', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`) VALUES
(1, 'admin', '123', 'meme@gmi.com', 'admin'),
(2, 'coki', '123', 'jdjdjdjdj@umif.com', 'user'),
(3, 'agan', '123', 'agan@gmail.com', 'user'),
(4, 'agung', '1234', 'agung@gmail.com', 'user'),
(5, 'adminkec', 'adminkec', 'admin@umi.com', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pendaftaran_akta`
--
ALTER TABLE `pendaftaran_akta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pendaftaran_kk`
--
ALTER TABLE `pendaftaran_kk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `no_kk` (`no_kk`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pendaftaran_ktp`
--
ALTER TABLE `pendaftaran_ktp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pendaftaran_surat_pindah`
--
ALTER TABLE `pendaftaran_surat_pindah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pendaftaran_akta`
--
ALTER TABLE `pendaftaran_akta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pendaftaran_kk`
--
ALTER TABLE `pendaftaran_kk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pendaftaran_ktp`
--
ALTER TABLE `pendaftaran_ktp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pendaftaran_surat_pindah`
--
ALTER TABLE `pendaftaran_surat_pindah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pendaftaran_akta`
--
ALTER TABLE `pendaftaran_akta`
  ADD CONSTRAINT `pendaftaran_akta_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendaftaran_kk`
--
ALTER TABLE `pendaftaran_kk`
  ADD CONSTRAINT `pendaftaran_kk_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendaftaran_ktp`
--
ALTER TABLE `pendaftaran_ktp`
  ADD CONSTRAINT `pendaftaran_ktp_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pendaftaran_surat_pindah`
--
ALTER TABLE `pendaftaran_surat_pindah`
  ADD CONSTRAINT `pendaftaran_surat_pindah_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
