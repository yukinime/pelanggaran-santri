-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2023 at 02:41 AM
-- Server version: 10.4.13-MariaDB
-- PHP Version: 7.2.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pelanggaran`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `c_admin` varchar(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`c_admin`, `nama`, `username`, `password`) VALUES
('123456789', 'Mujahidin', 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `benpel`
--

CREATE TABLE `benpel` (
  `c_benpel` varchar(10) NOT NULL,
  `c_katbenpel` varchar(10) NOT NULL,
  `benpel` text NOT NULL,
  `bobot` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `benpel`
--

INSERT INTO `benpel` (`c_benpel`, `c_katbenpel`, `benpel`, `bobot`) VALUES
('5XafCJsV5', 'b4tFXbsU5', 'Berkelahi dengan sekolahan lain', 100),
('cn7rgthJl', 'FSyln8F5q', 'Berkata Kotor Dengan Guru', 50),
('jODakRHnk', 'jGC4JtGo0', 'Memasukkan Baju (Siswa Putri)', 2),
('kmIn6bv43', 'jGC4JtGo0', 'Bertato', 20),
('M8yHhFw6o', 'b4tFXbsU5', 'Terbukti melakukan kejahatan', 50),
('o6zIRf55a', 'wE2hDSZ0H', 'Meninggalkan Kelas Tanpa Izin', 5),
('qlW4RnkLE', 'jGC4JtGo0', 'Tidak Memasukkan Baju (Siswa Putra)', 20),
('rkCV0Qegy', 'jGC4JtGo0', 'Berambut Gondrong (Siswa Putra)/dicat/diwarna', 2),
('UtkxKRhBu', 'wE2hDSZ0H', 'Tidak Mengikuti Pelajaran Tanpa Izin', 10),
('y1Xs82Iud', 'wE2hDSZ0H', 'Tidak Mengikuti Upacara', 5),
('yYuI3otvA', 'FSyln8F5q', 'Mengejek Guru', 10);

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `c_chat` int(11) NOT NULL,
  `c_guru` varchar(10) NOT NULL,
  `c_orangtua` varchar(10) NOT NULL,
  `pesan` text NOT NULL,
  `at` datetime NOT NULL,
  `w_g` varchar(1) NOT NULL,
  `sg` varchar(1) NOT NULL,
  `sw` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`c_chat`, `c_guru`, `c_orangtua`, `pesan`, `at`, `w_g`, `sg`, `sw`) VALUES
(10, 'z4wqLQbFm', 'kb3zy4uUv', 'selamat malam', '2023-01-12 20:19:19', 'w', 'y', 'y'),
(11, 'z4wqLQbFm', 'kb3zy4uUv', 'selamat malam', '2023-01-12 20:19:39', 'g', 'y', 'y');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `c_guru` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`c_guru`, `nama`, `username`, `password`, `foto`) VALUES
('yR2W7BoU6', 'Wiwik Nur Faizah, S.Pd', 'wiwik@admin.com', 'miha0088', 'foto/bule.jpg'),
('z4wqLQbFm', 'Mujahidin', 'hidin@miha.com', 'miha0088', '');

-- --------------------------------------------------------

--
-- Table structure for table `katbenpel`
--

CREATE TABLE `katbenpel` (
  `c_katbenpel` varchar(10) NOT NULL,
  `katbenpel` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `katbenpel`
--

INSERT INTO `katbenpel` (`c_katbenpel`, `katbenpel`) VALUES
('b4tFXbsU5', 'KEJAHATAN'),
('FSyln8F5q', 'KESOPANAN'),
('jGC4JtGo0', 'KERAPIAN'),
('wE2hDSZ0H', 'KERAJINAN');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `c_kelas` varchar(10) NOT NULL,
  `kelas` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`c_kelas`, `kelas`) VALUES
('kyDwG39pc', 'VI A');

-- --------------------------------------------------------

--
-- Table structure for table `orangtua`
--

CREATE TABLE `orangtua` (
  `c_orangtua` varchar(10) NOT NULL,
  `c_siswa` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orangtua`
--

INSERT INTO `orangtua` (`c_orangtua`, `c_siswa`, `nama`, `username`, `password`) VALUES
('Gh4urUc0m', 'JLIVP6Efs', 'Indah Kumala sari', '12345678', 'miha0088'),
('kb3zy4uUv', 'f7I8kauyX', 'Huda', '0088220069', 'miha0088');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggaran`
--

CREATE TABLE `pelanggaran` (
  `c_pelanggaran` varchar(5) NOT NULL,
  `c_siswa` varchar(10) NOT NULL,
  `c_kelas` varchar(10) NOT NULL,
  `c_benpel` varchar(10) NOT NULL,
  `bobot` int(4) NOT NULL,
  `c_guru` varchar(10) NOT NULL,
  `at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pelanggaran`
--

INSERT INTO `pelanggaran` (`c_pelanggaran`, `c_siswa`, `c_kelas`, `c_benpel`, `bobot`, `c_guru`, `at`) VALUES
('4il0', 'FbtGlKm0P', 'kyDwG39pc', 'kmIn6bv43', 20, 'yR2W7BoU6', '2023-01-01 07:34:51'),
('4vCR', 'y5qBvP0ey', 'kyDwG39pc', 'yYuI3otvA', 10, 'yR2W7BoU6', '2023-01-01 07:42:25'),
('64Ws', 'P8A3ugG9d', 'kyDwG39pc', 'kmIn6bv43', 20, 'yR2W7BoU6', '2023-01-01 07:31:58'),
('8Yzp', '1da0fM6E7', 'kyDwG39pc', 'jODakRHnk', 2, 'yR2W7BoU6', '2023-01-01 07:35:41'),
('Big3', 'rUynXO4E0', 'kyDwG39pc', 'qlW4RnkLE', 20, 'yR2W7BoU6', '2023-01-01 07:45:01'),
('bVVQ', 'buSufGpic', 'kyDwG39pc', 'cn7rgthJl', 50, 'yR2W7BoU6', '2022-12-31 19:07:11'),
('dk8y', 'vkMP1PL6Y', 'kyDwG39pc', 'UtkxKRhBu', 10, 'yR2W7BoU6', '2023-01-01 07:43:08'),
('Dul0', 'JLIVP6Efs', 'kyDwG39pc', 'qlW4RnkLE', 20, 'yR2W7BoU6', '2022-12-26 21:18:19'),
('Dx8A', 'y5qBvP0ey', 'kyDwG39pc', 'jODakRHnk', 2, 'yR2W7BoU6', '2023-01-01 07:42:25'),
('e0aY', '1da0fM6E7', 'kyDwG39pc', '5XafCJsV5', 100, 'yR2W7BoU6', '2023-01-01 07:35:41'),
('ezny', 'ynQFsXt3u', 'kyDwG39pc', 'jODakRHnk', 2, 'yR2W7BoU6', '2023-01-01 07:43:58'),
('FGyr', 'f7I8kauyX', 'kyDwG39pc', 'qlW4RnkLE', 20, 'z4wqLQbFm', '2023-01-01 07:59:52'),
('hIsy', 'f7I8kauyX', 'kyDwG39pc', 'jODakRHnk', 2, 'z4wqLQbFm', '2023-01-01 07:59:51'),
('IAPR', '1da0fM6E7', 'kyDwG39pc', 'cn7rgthJl', 50, 'yR2W7BoU6', '2023-01-01 07:35:42'),
('iCPy', 'f7I8kauyX', 'kyDwG39pc', 'cn7rgthJl', 50, 'yR2W7BoU6', '2023-01-01 07:38:34'),
('IFwg', 'y5qBvP0ey', 'kyDwG39pc', 'o6zIRf55a', 5, 'yR2W7BoU6', '2023-01-01 07:42:25'),
('iSJ3', 'vkMP1PL6Y', 'kyDwG39pc', 'rkCV0Qegy', 2, 'yR2W7BoU6', '2023-01-01 07:43:09'),
('JQPp', 'ynQFsXt3u', 'kyDwG39pc', 'yYuI3otvA', 10, 'yR2W7BoU6', '2023-01-01 07:43:59'),
('jyBJ', 'FbtGlKm0P', 'kyDwG39pc', 'o6zIRf55a', 5, 'yR2W7BoU6', '2023-01-01 07:34:50'),
('kg50', 'rUynXO4E0', 'kyDwG39pc', 'jODakRHnk', 2, 'yR2W7BoU6', '2023-01-01 07:45:01'),
('kRkR', 'f7I8kauyX', 'kyDwG39pc', 'rkCV0Qegy', 2, 'z4wqLQbFm', '2023-01-01 07:59:51'),
('KxBr', 'FbtGlKm0P', 'kyDwG39pc', 'cn7rgthJl', 50, 'yR2W7BoU6', '2023-01-01 07:34:51'),
('LFfq', 'ynQFsXt3u', 'kyDwG39pc', 'rkCV0Qegy', 2, 'yR2W7BoU6', '2023-01-01 07:43:59'),
('mFxE', 'rUynXO4E0', 'kyDwG39pc', 'yYuI3otvA', 10, 'yR2W7BoU6', '2023-01-01 07:45:01'),
('mgfn', 'FbtGlKm0P', 'kyDwG39pc', 'y1Xs82Iud', 5, 'yR2W7BoU6', '2023-01-01 07:34:50'),
('mVQk', 'xc9EFmqtI', 'kyDwG39pc', 'cn7rgthJl', 50, 'yR2W7BoU6', '2022-12-26 21:27:21'),
('NZpf', 'nNdp4Fl53', 'kyDwG39pc', 'rkCV0Qegy', 2, 'yR2W7BoU6', '2022-12-31 19:04:47'),
('oM27', 'f7I8kauyX', 'kyDwG39pc', 'yYuI3otvA', 10, 'yR2W7BoU6', '2023-01-01 07:38:33'),
('PDdB', '1da0fM6E7', 'kyDwG39pc', 'yYuI3otvA', 10, 'yR2W7BoU6', '2023-01-01 07:35:42'),
('SV36', 'P8A3ugG9d', 'kyDwG39pc', 'qlW4RnkLE', 20, 'yR2W7BoU6', '2023-01-01 07:31:58'),
('tb9C', 'f7I8kauyX', 'kyDwG39pc', 'cn7rgthJl', 50, 'yR2W7BoU6', '2023-01-01 07:38:33'),
('u7hw', '9WR85pyy1', 'kyDwG39pc', 'y1Xs82Iud', 5, 'yR2W7BoU6', '2022-12-31 19:05:41'),
('U9Wt', 'ynQFsXt3u', 'kyDwG39pc', 'kmIn6bv43', 20, 'yR2W7BoU6', '2023-01-01 07:43:59'),
('urCJ', 'f7I8kauyX', 'kyDwG39pc', 'yYuI3otvA', 10, 'yR2W7BoU6', '2023-01-01 07:38:33'),
('wcdE', 'vkMP1PL6Y', 'kyDwG39pc', 'o6zIRf55a', 5, 'yR2W7BoU6', '2023-01-01 07:43:08'),
('wj0C', 'f7I8kauyX', 'kyDwG39pc', 'kmIn6bv43', 20, 'z4wqLQbFm', '2023-01-01 07:59:52'),
('wROr', '1da0fM6E7', 'kyDwG39pc', 'rkCV0Qegy', 2, 'yR2W7BoU6', '2023-01-01 07:35:42'),
('xFIO', 'f7I8kauyX', 'kyDwG39pc', 'yYuI3otvA', 10, 'z4wqLQbFm', '2023-01-01 07:59:52'),
('XKwW', 'JLIVP6Efs', 'kyDwG39pc', 'qlW4RnkLE', 20, 'yR2W7BoU6', '2022-12-26 21:33:19'),
('yuay', 'vkMP1PL6Y', 'kyDwG39pc', 'jODakRHnk', 2, 'yR2W7BoU6', '2023-01-01 07:43:08'),
('yXma', 'FbtGlKm0P', 'kyDwG39pc', 'jODakRHnk', 2, 'yR2W7BoU6', '2023-01-01 07:34:51');

-- --------------------------------------------------------

--
-- Table structure for table `relasichat`
--

CREATE TABLE `relasichat` (
  `c_chat` int(11) NOT NULL,
  `c_guru` varchar(10) NOT NULL,
  `c_orangtua` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `relasichat`
--

INSERT INTO `relasichat` (`c_chat`, `c_guru`, `c_orangtua`) VALUES
(9, 'z4wqLQbFm', 'kb3zy4uUv');

-- --------------------------------------------------------

--
-- Table structure for table `sanksi`
--

CREATE TABLE `sanksi` (
  `c_sanksi` varchar(10) NOT NULL,
  `kriteria` varchar(30) NOT NULL,
  `bobot_dari` int(3) NOT NULL,
  `bobot_sampai` int(3) NOT NULL,
  `sanksi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sanksi`
--

INSERT INTO `sanksi` (`c_sanksi`, `kriteria`, `bobot_dari`, `bobot_sampai`, `sanksi`) VALUES
('0DhOeINEy', 'Pelanggaran Ringan', 1, 5, '1. Peringatan Lesan<br>2. Dicatat dalam buku pelanggaran'),
('d3e8l5Jts', 'Pelanggaran Sedang', 6, 20, '1. Dicatat<br>2. Membuat Surat Pernyataan'),
('Sk8x467Qm', 'Pelanggaran Berat', 50, 100, '1. Diberikan Peringatan dan Surat Perjanjian<br>2. BIla Melanggar Kembali dikeluarkan dari sekolahan');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `c_siswa` varchar(10) NOT NULL,
  `c_kelas` varchar(10) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jk` varchar(1) NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `tl` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`c_siswa`, `c_kelas`, `nisn`, `nama`, `jk`, `alamat`, `tl`) VALUES
('1da0fM6E7', 'kyDwG39pc', '0088220067', 'Muhammad Mujahidin Abdullah', 'L', 'VI A', '1970-01-01'),
('9WR85pyy1', 'kyDwG39pc', '2100982738', 'Mujahidin', 'L', 'VI A', '0000-00-00'),
('buSufGpic', 'kyDwG39pc', '9482978598', 'Fatih', 'L', 'VI A', '0000-00-00'),
('f7I8kauyX', 'kyDwG39pc', '0088220069', 'Huda', 'L', 'VI A', '220069'),
('FbtGlKm0P', 'kyDwG39pc', '0088220066', 'Uzumaki', 'L', 'VI A', '220066'),
('JLIVP6Efs', 'kyDwG39pc', '12345678', 'Indah Kumala sari', 'P', 'VI A', '1998-10-13'),
('nNdp4Fl53', 'kyDwG39pc', '5392766499', 'Muhamad', 'L', 'VI A', '0000-00-00'),
('P8A3ugG9d', 'kyDwG39pc', '0088220065', 'Anshorudin', 'L', 'VI A', '220065'),
('rMSl6DLNI', 'kyDwG39pc', '0088220068', 'Salim', 'L', 'VI A', '220068'),
('rUynXO4E0', 'kyDwG39pc', '78387589933', 'Bahaudin', 'L', 'VI A', '0000-00-00'),
('vkMP1PL6Y', 'kyDwG39pc', '0088220071', 'Zensi', 'L', 'VI A', '220071'),
('xc9EFmqtI', 'kyDwG39pc', '2342342', 'Indah Sri', 'P', 'Surabaya', '1998-10-13'),
('y5qBvP0ey', 'kyDwG39pc', '0088220070', 'Roni', 'L', 'VI A', '220070'),
('ynQFsXt3u', 'kyDwG39pc', '0088220072', 'Hadi', 'L', 'VI A', '220072');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`c_admin`);

--
-- Indexes for table `benpel`
--
ALTER TABLE `benpel`
  ADD PRIMARY KEY (`c_benpel`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`c_chat`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`c_guru`);

--
-- Indexes for table `katbenpel`
--
ALTER TABLE `katbenpel`
  ADD PRIMARY KEY (`c_katbenpel`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`c_kelas`);

--
-- Indexes for table `orangtua`
--
ALTER TABLE `orangtua`
  ADD PRIMARY KEY (`c_orangtua`);

--
-- Indexes for table `pelanggaran`
--
ALTER TABLE `pelanggaran`
  ADD PRIMARY KEY (`c_pelanggaran`);

--
-- Indexes for table `relasichat`
--
ALTER TABLE `relasichat`
  ADD PRIMARY KEY (`c_chat`);

--
-- Indexes for table `sanksi`
--
ALTER TABLE `sanksi`
  ADD PRIMARY KEY (`c_sanksi`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`c_siswa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `c_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `relasichat`
--
ALTER TABLE `relasichat`
  MODIFY `c_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;