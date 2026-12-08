-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 07:01 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pengaduan_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`) VALUES
(1, 'Kebersihan'),
(2, 'Sarana dan Prasarana'),
(3, 'Pelayanan Sekolah'),
(4, 'keamanan');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `nomor_pengaduan` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Baru','Diproses','Selesai') DEFAULT 'Baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `nomor_pengaduan`, `user_id`, `category_id`, `judul`, `isi`, `tanggal`, `status`) VALUES
(1, 'LPS-261208-267A', 4, 2, 'AC Ruang 05 Rusak', 'AC Ruang 05 bocor, airnya netes dari bawah ac ke meja siswa', '2026-12-08 12:38:00', 'Diproses'),
(2, 'LPS-261208-504F', 3, 1, 'Toilet Siswa Putra Bau', 'Toilet Siswa Putra Bau', '2026-12-08 12:40:06', 'Baru'),
(3, 'LPS-261208-2618', 5, 1, 'Toilet sekolah kurang bersih', 'Toilet sekolah kurang bersih', '2026-12-08 12:44:30', 'Baru'),
(4, 'LPS-261208-C669', 6, 2, 'Proyektor kelas tidak berfungsi', 'Proyektor di ruang kelas XI RPL 2 tidak dapat menampilkan gambar sehingga kegiatan presentasi terganggu.', '2026-12-08 12:46:43', 'Diproses'),
(5, 'LPS-261208-599A', 7, 2, 'Kursi kelas rusak', 'Terdapat beberapa kursi siswa yang rusak dan kurang nyaman digunakan saat pembelajaran.', '2026-12-08 12:47:59', 'Baru'),
(6, 'LPS-261208-7C06', 8, 3, 'Pelayanan administrasi lambat', 'Proses pengurusan surat keterangan siswa membutuhkan waktu cukup lama dan belum ada informasi mengenai perkembangannya.', '2026-12-08 12:48:54', 'Selesai'),
(7, 'LPS-261208-6E23', 3, 1, 'lantai kotor', 'ada minuman tumbah di lantai', '2026-12-08 12:54:26', 'Diproses');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Pelapor','Petugas','Admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Administrator', 'admin', '$2y$12$rY96LKBzuOROgUJP3gY3.uEXykcOPLXPOkaVPAzcJ84OAEiOUqjeq', 'Admin'),
(2, 'Petugas Sekolah', 'petugas1', '$2y$12$smbRQj67TG9CNTUPjkZX2uh3joj4W/pYGjCd08SWGFqlpl5rLhVl6', 'Petugas'),
(3, 'Siswa Pelapor', 'pelapor1', '$2y$12$eTOoAeBVmZ0uJE2du5EYNeDQvp7c.BPvXUfR0uxI499uK6KDGMFwm', 'Pelapor'),
(4, 'Budi Utomo', 'budiutomo', '$2y$10$ODKrwxJRsjEdJZud0cRKFeZfJd85rlz14hwhuVjB7MtBluT600MiG', 'Pelapor'),
(5, 'Andi Pratama', 'andipratama', '$2y$10$Gb1eQNoAxQi8J8czpx9q7OUl5xVAzbmCMZMDo4YtIXyIFrBoCJV3O', 'Pelapor'),
(6, 'Siti Aulia', 'sitiaulia', '$2y$10$CSMKNXAi4kCtD5ZRSk2kROW2dRRFzUlPXzWcB8E5uXxj.KhGJ.Jqe', 'Pelapor'),
(7, 'Rizky Ramadhan', 'rizkyramadhan', '$2y$10$FDwaKW1kKqg7Vv7dWLFfMOMLG6dPhS9cqvEBbjspyFpfc8ovGcrFm', 'Pelapor'),
(8, 'Nadia Putri', 'nadiaputri', '$2y$10$ZOyyOMj0yAu4b9wipGOKLOgfzvUskybGNX0ZdICLYlXIKUdhuxi4e', 'Pelapor');

--
-- Indexes for dumped tables
--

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
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
