-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 30, 2026 at 05:45 AM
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
-- Table structure for table `aturan_sanksi`
--

CREATE TABLE `aturan_sanksi` (
  `id_sanksi` int(11) NOT NULL,
  `tindakan_sanksi` varchar(128) NOT NULL,
  `batas_poin_min` int(11) NOT NULL,
  `batas_poin_max` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aturan_sanksi`
--

INSERT INTO `aturan_sanksi` (`id_sanksi`, `tindakan_sanksi`, `batas_poin_min`, `batas_poin_max`, `created_at`, `updated_at`) VALUES
(1, 'Teguran lisan', 0, 9, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(2, 'Teguran tertulis', 10, 19, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(3, 'Panggilan orang tua', 20, 29, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(4, 'Pembinaan oleh wali kelas', 30, 39, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(5, 'Pembinaan oleh guru BK', 40, 49, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(6, 'Skor pelanggaran dicatat', 50, 59, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(7, 'Panggilan orang tua dan guru BK', 60, 69, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(8, 'Sanksi sekolah', 70, 79, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(9, 'Skorsing sementara', 80, 89, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(10, 'Rekomendasi pindah sekolah', 90, 100, '2026-11-30 03:47:48', '2026-11-30 03:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `catat_pelanggaran`
--

CREATE TABLE `catat_pelanggaran` (
  `id_catat_pelanggaran` int(11) NOT NULL,
  `nis` int(11) NOT NULL,
  `id_pelanggaran` int(11) NOT NULL,
  `nip_pelapor` int(11) NOT NULL,
  `id_tahun_ajaran` int(11) NOT NULL,
  `kronologi` text NOT NULL,
  `url_bukti_foto` text NOT NULL,
  `tanggal_kejadian` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `catat_pelanggaran`
--

INSERT INTO `catat_pelanggaran` (`id_catat_pelanggaran`, `nis`, `id_pelanggaran`, `nip_pelapor`, `id_tahun_ajaran`, `kronologi`, `url_bukti_foto`, `tanggal_kejadian`, `created_at`, `updated_at`) VALUES
(1, 20240001, 1, 19800101, 11, 'Siswa terlambat masuk kelas sekitar 15 menit.', 'https://example.com/bukti/pelanggaran-01.jpg', '2026-08-02', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(2, 20240002, 2, 19800102, 11, 'Siswa tidak memakai seragam sekolah sesuai jadwal.', 'https://example.com/bukti/pelanggaran-02.jpg', '2026-08-03', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(3, 20240003, 3, 19800103, 11, 'Siswa tidak masuk kelas tanpa keterangan.', 'https://example.com/bukti/pelanggaran-03.jpg', '2026-08-04', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(4, 20240004, 4, 19800104, 11, 'Terjadi perkelahian antara dua siswa di lapangan.', 'https://example.com/bukti/pelanggaran-04.jpg', '2026-08-05', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(5, 20240005, 5, 19800105, 11, 'Siswa membawa catatan saat ulangan harian.', 'https://example.com/bukti/pelanggaran-05.jpg', '2026-08-06', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(6, 20240006, 6, 19800106, 11, 'Siswa terlihat merokok di belakang gedung sekolah.', 'https://example.com/bukti/pelanggaran-06.jpg', '2026-08-07', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(7, 20240007, 7, 19800107, 11, 'HP yang dibawa siswa berbunyi saat pelajaran berlangsung.', 'https://example.com/bukti/pelanggaran-07.jpg', '2026-08-08', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(8, 20240008, 8, 19800108, 11, 'Siswa merusak kursi di ruang kelas.', 'https://example.com/bukti/pelanggaran-08.jpg', '2026-08-09', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(9, 20240009, 9, 19800109, 11, 'Sampah ditemukan berserakan di area kelas.', 'https://example.com/bukti/pelanggaran-09.jpg', '2026-08-10', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(10, 20240010, 10, 19800110, 11, 'Siswa berbicara kasar kepada teman sekelas.', 'https://example.com/bukti/pelanggaran-10.jpg', '2026-08-11', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(11, 20240011, 11, 19800111, 11, 'Tugas rumah tidak dikumpulkan tanpa alasan.', 'https://example.com/bukti/pelanggaran-11.jpg', '2026-08-12', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(12, 20240012, 12, 19800112, 11, 'Siswa keluar kelas tanpa izin guru.', 'https://example.com/bukti/pelanggaran-12.jpg', '2026-08-13', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(13, 20240013, 13, 19800101, 11, 'Siswa mengganggu konsentrasi teman di kelas.', 'https://example.com/bukti/pelanggaran-13.jpg', '2026-08-14', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(14, 20240014, 14, 19800102, 11, 'Siswa mengunggah komentar negatif tentang sekolah.', 'https://example.com/bukti/pelanggaran-14.jpg', '2026-08-15', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(15, 20240015, 15, 19800103, 11, 'Pelanggaran kecil lainnya yang tercatat di kelas.', 'https://example.com/bukti/pelanggaran-15.jpg', '2026-08-16', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(16, 20240016, 1, 19800104, 11, 'Siswa terlambat masuk kelas dua kali dalam seminggu.', 'https://example.com/bukti/pelanggaran-16.jpg', '2026-08-17', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(17, 20240017, 2, 19800105, 11, 'Seragam siswa tidak sesuai dengan ketentuan sekolah.', 'https://example.com/bukti/pelanggaran-17.jpg', '2026-08-18', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(18, 20240018, 6, 19800106, 11, 'Siswa membawa rokok saat kegiatan sekolah.', 'https://example.com/bukti/pelanggaran-18.jpg', '2026-08-19', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19, 20240019, 11, 19800107, 11, 'Beberapa tugas tidak dikerjakan oleh siswa.', 'https://example.com/bukti/pelanggaran-19.jpg', '2026-08-20', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(20, 20240020, 8, 19800108, 11, 'Siswa merusak peralatan praktik di laboratorium.', 'https://example.com/bukti/pelanggaran-20.jpg', '2026-08-21', '2026-11-30 03:49:00', '2026-11-30 03:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `catat_prestasi`
--

CREATE TABLE `catat_prestasi` (
  `id_catat_prestasi` int(11) NOT NULL,
  `nis` int(11) NOT NULL,
  `id_prestasi` int(11) NOT NULL,
  `id_tahun_ajar` int(11) NOT NULL,
  `keterangan` text NOT NULL,
  `url_sertifikat` text NOT NULL,
  `tanggal_prestasi` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `catat_prestasi`
--

INSERT INTO `catat_prestasi` (`id_catat_prestasi`, `nis`, `id_prestasi`, `id_tahun_ajar`, `keterangan`, `url_sertifikat`, `tanggal_prestasi`, `created_at`, `updated_at`) VALUES
(1, 20240001, 3, 11, 'Juara pertama lomba basket antar sekolah.', 'https://example.com/sertifikat/prestasi-01.pdf', '2026-09-02', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(2, 20240002, 4, 11, 'Juara pertama lomba pidato tingkat kota.', 'https://example.com/sertifikat/prestasi-02.pdf', '2026-09-03', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(3, 20240003, 1, 11, 'Juara pertama olimpiade sains tingkat nasional.', 'https://example.com/sertifikat/prestasi-03.pdf', '2026-09-04', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(4, 20240004, 7, 11, 'Juara lomba menulis tingkat kota.', 'https://example.com/sertifikat/prestasi-04.pdf', '2026-09-05', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(5, 20240005, 5, 11, 'Juara ketiga lomba matematika nasional.', 'https://example.com/sertifikat/prestasi-05.pdf', '2026-09-06', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(6, 20240006, 8, 11, 'Juara kedua lomba tari tingkat kota.', 'https://example.com/sertifikat/prestasi-06.pdf', '2026-09-07', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(7, 20240007, 9, 11, 'Juara olimpiade akuntansi tingkat nasional.', 'https://example.com/sertifikat/prestasi-07.pdf', '2026-09-08', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(8, 20240008, 10, 11, 'Terpilih sebagai siswa teladan sekolah.', 'https://example.com/sertifikat/prestasi-08.pdf', '2026-09-09', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(9, 20240009, 6, 11, 'Finalis lomba robotik internasional.', 'https://example.com/sertifikat/prestasi-09.pdf', '2026-09-10', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(10, 20240010, 2, 11, 'Juara kedua olimpiade sains tingkat nasional.', 'https://example.com/sertifikat/prestasi-10.pdf', '2026-09-11', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(11, 20240011, 3, 11, 'Juara lomba basket antar kelas.', 'https://example.com/sertifikat/prestasi-11.pdf', '2026-09-12', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(12, 20240012, 7, 11, 'Juara lomba menulis tingkat sekolah.', 'https://example.com/sertifikat/prestasi-12.pdf', '2026-09-13', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(13, 20240013, 1, 11, 'Juara olimpiade sains bidang fisika.', 'https://example.com/sertifikat/prestasi-13.pdf', '2026-09-14', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(14, 20240014, 10, 11, 'Penghargaan siswa teladan tingkat kota.', 'https://example.com/sertifikat/prestasi-14.pdf', '2026-09-15', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(15, 20240015, 4, 11, 'Juara lomba pidato tingkat sekolah.', 'https://example.com/sertifikat/prestasi-15.pdf', '2026-09-16', '2026-11-30 03:49:00', '2026-11-30 03:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `nip` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_guru` varchar(64) NOT NULL,
  `jabatan` enum('mapel','bk','wali_kelas','') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`nip`, `id_user`, `nama_guru`, `jabatan`, `created_at`, `updated_at`) VALUES
(19800101, 19800101, 'Budi Santoso', 'wali_kelas', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800102, 19800102, 'Siti Rahayu', 'bk', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800103, 19800103, 'Ahmad Fauzi', 'mapel', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800104, 19800104, 'Dewi Lestari', 'wali_kelas', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800105, 19800105, 'Eko Prasetyo', 'mapel', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800106, 19800106, 'Maya Indah', 'wali_kelas', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800107, 19800107, 'Rizky Ramadhan', 'bk', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800108, 19800108, 'Nurul Aini', 'mapel', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800109, 19800109, 'Slamet Riyadi', 'wali_kelas', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800110, 19800110, 'Fitri Handayani', 'mapel', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800111, 19800111, 'Agus Setiawan', 'wali_kelas', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(19800112, 19800112, 'Lina Marlina', 'mapel', '2026-11-30 03:49:00', '2026-11-30 03:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_pelanggaraan`
--

CREATE TABLE `jenis_pelanggaraan` (
  `id_pelanggaran` int(11) NOT NULL,
  `id_kategori` char(6) NOT NULL,
  `bobot_poin` int(11) NOT NULL,
  `nama_pelanggaran` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jenis_pelanggaraan`
--

INSERT INTO `jenis_pelanggaraan` (`id_pelanggaran`, `id_kategori`, `bobot_poin`, `nama_pelanggaran`, `created_at`, `updated_at`) VALUES
(1, 'KAT002', 10, 'Terlambat masuk kelas', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(2, 'KAT003', 15, 'Tidak memakai seragam', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(3, 'KAT002', 30, 'Bolos sekolah', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(4, 'KAT004', 50, 'Berkelahi', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(5, 'KAT005', 40, 'Mencontek', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(6, 'KAT001', 35, 'Merokok di area sekolah', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(7, 'KAT009', 20, 'Membawa HP saat pelajaran', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(8, 'KAT006', 40, 'Merusak fasilitas sekolah', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(9, 'KAT007', 10, 'Membuang sampah sembarangan', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(10, 'KAT004', 25, 'Berbicara kasar', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(11, 'KAT005', 15, 'Tidak mengerjakan tugas', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(12, 'KAT008', 15, 'Keluar kelas tanpa izin', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(13, 'KAT004', 20, 'Mengganggu teman', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(14, 'KAT009', 30, 'Mengunggah konten negatif', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(15, 'KAT010', 5, 'Pelanggaran lainnya', '2026-11-30 03:47:48', '2026-11-30 03:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_prestasi`
--

CREATE TABLE `jenis_prestasi` (
  `id_prestasi` int(11) NOT NULL,
  `nama_prestasi` varchar(64) NOT NULL,
  `tingkat` enum('kota','nasional','internasional','') NOT NULL,
  `poin_penghargaan` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jenis_prestasi`
--

INSERT INTO `jenis_prestasi` (`id_prestasi`, `nama_prestasi`, `tingkat`, `poin_penghargaan`, `created_at`, `updated_at`) VALUES
(1, 'Juara 1 Olimpiade Sains', 'nasional', 50, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(2, 'Juara 2 Olimpiade Sains', 'nasional', 40, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(3, 'Juara 1 Lomba Basket', 'kota', 30, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(4, 'Juara 1 Lomba Pidato', 'kota', 25, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(5, 'Juara 3 Lomba Matematika', 'nasional', 35, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(6, 'Finalis Lomba Robotik', 'internasional', 45, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(7, 'Juara 1 Lomba Menulis', 'kota', 20, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(8, 'Juara 2 Lomba Tari', 'kota', 20, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(9, 'Juara 1 Olimpiade Akuntansi', 'nasional', 40, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(10, 'Siswa Teladan', 'kota', 30, '2026-11-30 03:47:48', '2026-11-30 03:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `nama_jurusan` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`, `created_at`, `updated_at`) VALUES
(1, 'Teknik Komputer Jaringan', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(2, 'Akuntansi', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(3, 'Pemasaran', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(4, 'Manajemen Perdagangan', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(5, 'Teknik Otomotif', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(6, 'Teknik Listrik', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(7, 'Tata Boga', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(8, 'Tata Busana', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(9, 'Desain Komunikasi Visual', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(10, 'Bahasa Inggris', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(11, 'Rekayasa Perangkat Lunak', '2026-11-30 03:47:48', '2026-11-30 03:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_pelanggaran`
--

CREATE TABLE `kategori_pelanggaran` (
  `id_kategori` char(6) NOT NULL,
  `nama_kategori` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_pelanggaran`
--

INSERT INTO `kategori_pelanggaran` (`id_kategori`, `nama_kategori`, `created_at`, `updated_at`) VALUES
('KAT001', 'Kedisiplinan', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT002', 'Kehadiran', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT003', 'Seragam', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT004', 'Perilaku', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT005', 'Akademik', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT006', 'Fasilitas', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT007', 'Kebersihan', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT008', 'Ketertiban', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT009', 'Media Sosial', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
('KAT010', 'Lainnya', '2026-11-30 03:47:48', '2026-11-30 03:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `id_jurusan` int(11) NOT NULL,
  `nama_kelas` varchar(32) NOT NULL,
  `tingkat` int(11) NOT NULL,
  `id_wali_kelas` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `id_jurusan`, `nama_kelas`, `tingkat`, `id_wali_kelas`, `created_at`, `updated_at`) VALUES
(1, 1, 'X TKJ 1', 10, 19800101, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(2, 1, 'X TKJ 2', 10, 19800102, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(3, 2, 'X AK 1', 10, 19800103, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(4, 2, 'X AK 2', 10, 19800104, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(5, 1, 'XI TKJ 1', 11, 19800105, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(6, 1, 'XI TKJ 2', 11, 19800106, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(7, 2, 'XI AK 1', 11, 19800107, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(8, 2, 'XI AK 2', 11, 19800108, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(9, 1, 'XII TKJ 1', 12, 19800109, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(10, 2, 'XII AK 1', 12, 19800110, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(11, 3, 'XII PM 1', 12, 19800111, '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
(12, 11, 'XII RPL 1', 12, 19800112, '2026-11-30 03:49:00', '2026-11-30 03:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `orang_tua`
--

CREATE TABLE `orang_tua` (
  `nik` int(16) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_ortu` varchar(64) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orang_tua`
--

INSERT INTO `orang_tua` (`nik`, `id_user`, `nama_ortu`, `no_hp`, `alamat`, `created_at`, `updated_at`) VALUES
(320101001, 300001, 'Pak Andi', '081234567001', 'Jl. Mawar No. 1, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101002, 300002, 'Bu Ratna', '081234567002', 'Jl. Mawar No. 2, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101003, 300003, 'Pak Slamet', '081234567003', 'Jl. Melati No. 3, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101004, 300004, 'Bu Sari', '081234567004', 'Jl. Melati No. 4, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101005, 300005, 'Pak Joko', '081234567005', 'Jl. Anggrek No. 5, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101006, 300006, 'Bu Endah', '081234567006', 'Jl. Anggrek No. 6, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101007, 300007, 'Pak Bambang', '081234567007', 'Jl. Kenanga No. 7, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101008, 300008, 'Bu Wulan', '081234567008', 'Jl. Kenanga No. 8, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101009, 300009, 'Pak Hadi', '081234567009', 'Jl. Dahlia No. 9, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(320101010, 300010, 'Bu Yanti', '081234567010', 'Jl. Dahlia No. 10, Bandung', '2026-11-30 03:47:48', '2026-11-30 03:47:48');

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
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`nis`, `nama_siswa`, `jenis_kelamin`, `alamat`, `nik_ortu`, `id_kelas`, `total_poin_pelanggaran`, `total_poin_prestasi`, `created_at`, `updated_at`) VALUES
(20240001, 'Andi Pratama', 'laki-laki', 'Jl. Mawar No. 1, Bandung', 320101001, 1, 10, 30, '2026-11-30 03:00:01', '2026-11-30 03:00:01'),
(20240002, 'Bambang Surya', 'laki-laki', 'Jl. Mawar No. 2, Bandung', 320101002, 2, 25, 0, '2026-11-30 03:00:02', '2026-11-30 03:00:02'),
(20240003, 'Citra Ayu', 'perempuan', 'Jl. Melati No. 3, Bandung', 320101003, 3, 0, 50, '2026-11-30 03:00:03', '2026-11-30 03:00:03'),
(20240004, 'Dimas Aditya', 'laki-laki', 'Jl. Melati No. 4, Bandung', 320101004, 4, 15, 20, '2026-11-30 03:00:04', '2026-11-30 03:00:04'),
(20240005, 'Elsa Permata', 'perempuan', 'Jl. Anggrek No. 5, Bandung', 320101005, 5, 5, 40, '2026-11-30 03:00:05', '2026-11-30 03:00:05'),
(20240006, 'Fajar Nugroho', 'laki-laki', 'Jl. Anggrek No. 6, Bandung', 320101006, 6, 40, 0, '2026-11-30 03:00:06', '2026-11-30 03:00:06'),
(20240007, 'Gina Amelia', 'perempuan', 'Jl. Kenanga No. 7, Bandung', 320101007, 7, 0, 25, '2026-11-30 03:00:07', '2026-11-30 03:00:07'),
(20240008, 'Hadi Wijaya', 'laki-laki', 'Jl. Kenanga No. 8, Bandung', 320101008, 8, 30, 0, '2026-11-30 03:00:08', '2026-11-30 03:00:08'),
(20240009, 'Intan Maharani', 'perempuan', 'Jl. Dahlia No. 9, Bandung', 320101009, 9, 0, 45, '2026-11-30 03:00:09', '2026-11-30 03:00:09'),
(20240010, 'Joko Susilo', 'laki-laki', 'Jl. Dahlia No. 10, Bandung', 320101010, 10, 20, 0, '2026-11-30 03:00:10', '2026-11-30 03:00:10'),
(20240011, 'Karina Putri', 'perempuan', 'Jl. Mawar No. 11, Bandung', 320101001, 11, 0, 30, '2026-11-30 03:00:11', '2026-11-30 03:00:11'),
(20240012, 'Lukman Hakim', 'laki-laki', 'Jl. Mawar No. 12, Bandung', 320101002, 12, 35, 0, '2026-11-30 03:00:12', '2026-11-30 03:00:12'),
(20240013, 'Mita Sari', 'perempuan', 'Jl. Melati No. 13, Bandung', 320101003, 1, 10, 20, '2026-11-30 03:00:13', '2026-11-30 03:00:13'),
(20240014, 'Naufal Hidayat', 'laki-laki', 'Jl. Melati No. 14, Bandung', 320101004, 2, 25, 0, '2026-11-30 03:00:14', '2026-11-30 03:00:14'),
(20240015, 'Olivia Tang', 'perempuan', 'Jl. Anggrek No. 15, Bandung', 320101005, 3, 0, 50, '2026-11-30 03:00:15', '2026-11-30 03:00:15'),
(20240016, 'Putra Mahendra', 'laki-laki', 'Jl. Anggrek No. 16, Bandung', 320101006, 4, 15, 0, '2026-11-30 03:00:16', '2026-11-30 03:00:16'),
(20240017, 'Qonita Aulia', 'perempuan', 'Jl. Kenanga No. 17, Bandung', 320101007, 5, 5, 35, '2026-11-30 03:00:17', '2026-11-30 03:00:17'),
(20240018, 'Raka Prakoso', 'laki-laki', 'Jl. Kenanga No. 18, Bandung', 320101008, 6, 45, 0, '2026-11-30 03:00:18', '2026-11-30 03:00:18'),
(20240019, 'Salma Zahra', 'perempuan', 'Jl. Dahlia No. 19, Bandung', 320101009, 7, 0, 40, '2026-11-30 03:00:19', '2026-11-30 03:00:19'),
(20240020, 'Tommy Sanjaya', 'laki-laki', 'Jl. Dahlia No. 20, Bandung', 320101010, 8, 20, 0, '2026-11-30 03:00:20', '2026-11-30 03:00:20');

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `id_tahun` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL,
  `semester` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tahun_ajaran`
--

INSERT INTO `tahun_ajaran` (`id_tahun`, `tahun`, `status_aktif`, `semester`, `created_at`, `updated_at`) VALUES
(1, 2016, 0, 1, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(2, 2017, 0, 2, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(3, 2018, 0, 1, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(4, 2019, 0, 2, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(5, 2020, 0, 1, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(6, 2021, 0, 2, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(7, 2022, 0, 1, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(8, 2023, 0, 2, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(9, 2024, 0, 1, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(10, 2025, 0, 2, '2026-11-30 03:47:48', '2026-11-30 03:47:48'),
(11, 2026, 1, 2, '2026-11-30 03:47:48', '2026-11-30 03:47:48');

-- --------------------------------------------------------

--
-- Table structure for table `tindak_lanjut_bk`
--

CREATE TABLE `tindak_lanjut_bk` (
  `id_tindak_lanjut` char(6) NOT NULL,
  `nip_guru_bk` int(11) NOT NULL,
  `nis` int(11) NOT NULL,
  `id_sanksi` int(11) NOT NULL,
  `tanggal_panggilan` date NOT NULL,
  `hasil_konseling` text NOT NULL,
  `status_selesai` enum('belum','selesai') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tindak_lanjut_bk`
--

INSERT INTO `tindak_lanjut_bk` (`id_tindak_lanjut`, `nip_guru_bk`, `nis`, `id_sanksi`, `tanggal_panggilan`, `hasil_konseling`, `status_selesai`, `created_at`, `updated_at`) VALUES
('TLB001', 19800102, 20240001, 2, '2026-10-02', 'Siswa mengakui keterlambatan dan berjanji tepat waktu.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB002', 19800102, 20240002, 3, '2026-10-03', 'Orang tua hadir dan menyetujui pendampingan belajar.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB003', 19800107, 20240003, 4, '2026-10-04', 'Siswa diberikan pembinaan oleh wali kelas.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB004', 19800107, 20240004, 5, '2026-10-05', 'Siswa dan korban dimintai keterangan bersama guru BK.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB005', 19800102, 20240005, 5, '2026-10-06', 'Siswa menyadari kesalahan dan menyerahkan catatan.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB006', 19800107, 20240006, 6, '2026-10-07', 'Siswa mengikuti program berhenti merokok di sekolah.', 'belum', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB007', 19800102, 20240007, 2, '2026-10-08', 'Siswa bersedia menitipkan HP saat pelajaran.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB008', 19800107, 20240008, 6, '2026-10-09', 'Siswa mengganti kursi yang rusak.', 'belum', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB009', 19800102, 20240009, 1, '2026-10-10', 'Siswa membersihkan area kelas bersama teman.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB010', 19800107, 20240010, 4, '2026-10-11', 'Siswa meminta maaf kepada teman yang tersinggung.', 'selesai', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB011', 19800102, 20240012, 3, '2026-10-12', 'Orang tua dijadwalkan untuk pertemuan lanjutan.', 'belum', '2026-11-30 03:49:00', '2026-11-30 03:49:00'),
('TLB012', 19800107, 20240018, 6, '2026-10-13', 'Siswa mengikuti konseling lanjutan terkait rokok.', 'belum', '2026-11-30 03:49:00', '2026-11-30 03:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(32) NOT NULL,
  `email` varchar(42) NOT NULL,
  `password` varchar(256) NOT NULL,
  `role` enum('admin','guru','orang_tua','') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@smkn1bandung.sch.id', '$2y$12$9xwYbngQsf4qNN58/Ku/9O170dViXFX60u0cnZITRtoVc3DyPMoTS', 'admin', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300001, 'pak.andi', 'pak.andi@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300002, 'bu.ratna', 'bu.ratna@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300003, 'pak.slamet', 'pak.slamet@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300004, 'bu.sari', 'bu.sari@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300005, 'pak.joko', 'pak.joko@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300006, 'bu.endah', 'bu.endah@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300007, 'pak.bambang', 'pak.bambang@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(300008, 'bu.wulan', 'bu.wulan@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-30 04:26:19', '2026-11-30 04:26:19'),
(300009, 'pak.hadi', 'pak.hadi@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-30 04:26:19', '2026-11-30 04:26:19'),
(300010, 'bu.yanti', 'bu.yanti@gmail.com', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'orang_tua', '2026-11-30 04:26:19', '2026-11-30 04:26:19'),
(19800101, 'budi.santoso', 'budi.santoso@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800102, 'siti.rahayu', 'siti.rahayu@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800103, 'ahmad.fauzi', 'ahmad.fauzi@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800104, 'dewi.lestari', 'dewi.lestari@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800105, 'eko.prasetyo', 'eko.prasetyo@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800106, 'maya.indah', 'maya.indah@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800107, 'rizky.ramadhan', 'rizky.ramadhan@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800108, 'nurul.aini', 'nurul.aini@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800109, 'slamet.riyadi', 'slamet.riyadi@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800110, 'fitri.handayani', 'fitri.handayani@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800111, 'agus.setiawan', 'agus.setiawan@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09'),
(19800112, 'lina.marlina', 'lina.marlina@smkn1bandung.sch.id', '$2y$12$/Dw7O1SwsS8B0F8z45jH1eqPYSrzHfFrGyXoP6gFTdZL4Q6OCORpm', 'guru', '2026-11-29 16:32:09', '2026-11-29 16:32:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aturan_sanksi`
--
ALTER TABLE `aturan_sanksi`
  ADD PRIMARY KEY (`id_sanksi`);

--
-- Indexes for table `catat_pelanggaran`
--
ALTER TABLE `catat_pelanggaran`
  ADD PRIMARY KEY (`id_catat_pelanggaran`),
  ADD KEY `fk_catatPelanggaran_tahunAjaran` (`id_tahun_ajaran`),
  ADD KEY `fk_catatPelanggaran_guru` (`nip_pelapor`),
  ADD KEY `fk_catatPelanggaran_siswa` (`nis`),
  ADD KEY `fk_catatPelanggaran_jenisPelanggaran` (`id_pelanggaran`);

--
-- Indexes for table `catat_prestasi`
--
ALTER TABLE `catat_prestasi`
  ADD PRIMARY KEY (`id_catat_prestasi`),
  ADD KEY `fk_catatPrestasi_jenisPrestasi` (`id_prestasi`),
  ADD KEY `fk_catatPrestasi_tahunAjaran` (`id_tahun_ajar`),
  ADD KEY `fk_catatPrestasi_siswa` (`nis`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`nip`),
  ADD KEY `fk_guru_user` (`id_user`);

--
-- Indexes for table `jenis_pelanggaraan`
--
ALTER TABLE `jenis_pelanggaraan`
  ADD PRIMARY KEY (`id_pelanggaran`),
  ADD KEY `fk_jenisPelanggaran_kategoriPelanggaran` (`id_kategori`);

--
-- Indexes for table `jenis_prestasi`
--
ALTER TABLE `jenis_prestasi`
  ADD PRIMARY KEY (`id_prestasi`);

--
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `kategori_pelanggaran`
--
ALTER TABLE `kategori_pelanggaran`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`),
  ADD KEY `fk_kelas_jurusan` (`id_jurusan`),
  ADD KEY `fk_kelas_waliKelas` (`id_wali_kelas`);

--
-- Indexes for table `orang_tua`
--
ALTER TABLE `orang_tua`
  ADD PRIMARY KEY (`nik`) USING BTREE,
  ADD UNIQUE KEY `fk_ortu_unique_user` (`id_user`),
  ADD KEY `fk_ortu_user` (`id_user`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`nis`),
  ADD KEY `fk_siswa_ortu` (`nik_ortu`),
  ADD KEY `fk_siswa_kelas` (`id_kelas`);

--
-- Indexes for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  ADD PRIMARY KEY (`id_tahun`);

--
-- Indexes for table `tindak_lanjut_bk`
--
ALTER TABLE `tindak_lanjut_bk`
  ADD PRIMARY KEY (`id_tindak_lanjut`),
  ADD KEY `fk_tindakLanjut_aturanSanksi` (`id_sanksi`),
  ADD KEY `fk_tindakLanjut_guru` (`nip_guru_bk`),
  ADD KEY `fk_tindakLanjut_siswa` (`nis`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `catat_prestasi`
--
ALTER TABLE `catat_prestasi`
  MODIFY `id_catat_prestasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `jenis_pelanggaraan`
--
ALTER TABLE `jenis_pelanggaraan`
  MODIFY `id_pelanggaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  MODIFY `id_tahun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19800113;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `catat_pelanggaran`
--
ALTER TABLE `catat_pelanggaran`
  ADD CONSTRAINT `fk_catatPelanggaran_guru` FOREIGN KEY (`nip_pelapor`) REFERENCES `guru` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_catatPelanggaran_jenisPelanggaran` FOREIGN KEY (`id_pelanggaran`) REFERENCES `jenis_pelanggaraan` (`id_pelanggaran`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_catatPelanggaran_siswa` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_catatPelanggaran_tahunAjaran` FOREIGN KEY (`id_tahun_ajaran`) REFERENCES `tahun_ajaran` (`id_tahun`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `catat_prestasi`
--
ALTER TABLE `catat_prestasi`
  ADD CONSTRAINT `fk_catatPrestasi_jenisPrestasi` FOREIGN KEY (`id_prestasi`) REFERENCES `jenis_prestasi` (`id_prestasi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_catatPrestasi_siswa` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_catatPrestasi_tahunAjaran` FOREIGN KEY (`id_tahun_ajar`) REFERENCES `tahun_ajaran` (`id_tahun`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `fk_guru_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jenis_pelanggaraan`
--
ALTER TABLE `jenis_pelanggaraan`
  ADD CONSTRAINT `fk_jenisPelanggaran_kategoriPelanggaran` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_pelanggaran` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `fk_kelas_jurusan` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kelas_waliKelas` FOREIGN KEY (`id_wali_kelas`) REFERENCES `guru` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orang_tua`
--
ALTER TABLE `orang_tua`
  ADD CONSTRAINT `fk_ortu_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_siswa_ortu` FOREIGN KEY (`nik_ortu`) REFERENCES `orang_tua` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tindak_lanjut_bk`
--
ALTER TABLE `tindak_lanjut_bk`
  ADD CONSTRAINT `fk_tindakLanjut_aturanSanksi` FOREIGN KEY (`id_sanksi`) REFERENCES `aturan_sanksi` (`id_sanksi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tindakLanjut_guru` FOREIGN KEY (`nip_guru_bk`) REFERENCES `guru` (`nip`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_tindakLanjut_siswa` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
