-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 30, 2026 at 03:40 AM
-- Server version: 13.0.2-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistem_pencatatan_pelanggaran_prestasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `nis` int(11) NOT NULL,
  `nama_siswa` varchar(64) NOT NULL,
  `jenis_kelamin` enum('laki-laki','perempuan') NOT NULL,
  `alamat` text NOT NULL,
  `nik_ortu` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `total_poin_pelanggaran` int(11) NOT NULL,
  `total_poin_prestasi` int(11) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT current_timestamp(),
  `updated_at` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `nama_siswa`, `jenis_kelamin`, `alamat`, `nik_ortu`, `id_kelas`, `total_poin_pelanggaran`, `total_poin_prestasi`, `created_at`, `updated_at`) VALUES
(20240001, 'Andi Pratama', 'laki-laki', 'Jl. Mawar No. 1, Bandung', 320101001, 1, 10, 30, 1754000001, 1754000001),
(20240002, 'Bambang Surya', 'laki-laki', 'Jl. Mawar No. 2, Bandung', 320101002, 2, 25, 0, 1754000002, 1754000002),
(20240003, 'Citra Ayu', 'perempuan', 'Jl. Melati No. 3, Bandung', 320101003, 3, 0, 50, 1754000003, 1754000003),
(20240004, 'Dimas Aditya', 'laki-laki', 'Jl. Melati No. 4, Bandung', 320101004, 4, 15, 20, 1754000004, 1754000004),
(20240005, 'Elsa Permata', 'perempuan', 'Jl. Anggrek No. 5, Bandung', 320101005, 5, 5, 40, 1754000005, 1754000005),
(20240006, 'Fajar Nugroho', 'laki-laki', 'Jl. Anggrek No. 6, Bandung', 320101006, 6, 40, 0, 1754000006, 1754000006),
(20240007, 'Gina Amelia', 'perempuan', 'Jl. Kenanga No. 7, Bandung', 320101007, 7, 0, 25, 1754000007, 1754000007),
(20240008, 'Hadi Wijaya', 'laki-laki', 'Jl. Kenanga No. 8, Bandung', 320101008, 8, 30, 0, 1754000008, 1754000008),
(20240009, 'Intan Maharani', 'perempuan', 'Jl. Dahlia No. 9, Bandung', 320101009, 9, 0, 45, 1754000009, 1754000009),
(20240010, 'Joko Susilo', 'laki-laki', 'Jl. Dahlia No. 10, Bandung', 320101010, 10, 20, 0, 1754000010, 1754000010),
(20240011, 'Karina Putri', 'perempuan', 'Jl. Mawar No. 11, Bandung', 320101001, 11, 0, 30, 1754000011, 1754000011),
(20240012, 'Lukman Hakim', 'laki-laki', 'Jl. Mawar No. 12, Bandung', 320101002, 12, 35, 0, 1754000012, 1754000012),
(20240013, 'Mita Sari', 'perempuan', 'Jl. Melati No. 13, Bandung', 320101003, 1, 10, 20, 1754000013, 1754000013),
(20240014, 'Naufal Hidayat', 'laki-laki', 'Jl. Melati No. 14, Bandung', 320101004, 2, 25, 0, 1754000014, 1754000014),
(20240015, 'Olivia Tang', 'perempuan', 'Jl. Anggrek No. 15, Bandung', 320101005, 3, 0, 50, 1754000015, 1754000015),
(20240016, 'Putra Mahendra', 'laki-laki', 'Jl. Anggrek No. 16, Bandung', 320101006, 4, 15, 0, 1754000016, 1754000016),
(20240017, 'Qonita Aulia', 'perempuan', 'Jl. Kenanga No. 17, Bandung', 320101007, 5, 5, 35, 1754000017, 1754000017),
(20240018, 'Raka Prakoso', 'laki-laki', 'Jl. Kenanga No. 18, Bandung', 320101008, 6, 45, 0, 1754000018, 1754000018),
(20240019, 'Salma Zahra', 'perempuan', 'Jl. Dahlia No. 19, Bandung', 320101009, 7, 0, 40, 1754000019, 1754000019),
(20240020, 'Tommy Sanjaya', 'laki-laki', 'Jl. Dahlia No. 20, Bandung', 320101010, 8, 20, 0, 1754000020, 1754000020);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`),
  ADD KEY `fk_siswa_ortu` (`nik_ortu`),
  ADD KEY `fk_siswa_kelas` (`id_kelas`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_siswa_ortu` FOREIGN KEY (`nik_ortu`) REFERENCES `orang_tua` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
