-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 13, 2026 at 05:41 AM
-- Server version: 11.8.8-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u234204392_db_DwGoasce`
--

-- --------------------------------------------------------

--
-- Table structure for table `anak`
--

CREATE TABLE `anak` (
  `id_anak` int(11) NOT NULL,
  `nama_anak` varchar(100) NOT NULL,
  `usia` int(11) DEFAULT NULL,
  `jenjang_pendidikan` varchar(30) NOT NULL,
  `area_binaan` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anak`
--

INSERT INTO `anak` (`id_anak`, `nama_anak`, `usia`, `jenjang_pendidikan`, `area_binaan`) VALUES
(2, 'Mentari', 6, 'Belum Sekolah', 'Adyaksa'),
(3, 'Malika', 6, 'Belum Sekolah', 'Adyaksa'),
(4, 'Nur Khalifah', 6, 'TK', 'Adyaksa'),
(5, 'Felisa Angraini', 10, 'SD', 'Adyaksa'),
(6, 'Muhammad Alif', 10, 'SD', 'Adyaksa'),
(7, 'Lisa Aprilia', 11, 'SD', 'Adyaksa'),
(8, 'Muh. Rifai Pratama', 11, 'SD', 'Adyaksa'),
(9, 'Nur Zhakhilah Maulana', 11, 'SD', 'Adyaksa'),
(10, 'Sitti Khalijah', 11, 'SD', 'Adyaksa'),
(11, 'Namirah Afifah Azzahrah Takbir', 11, 'SD', 'Adyaksa'),
(12, 'Muhammad Zulfikar', 12, 'SD', 'Adyaksa'),
(13, 'Wahdania', 11, 'SD', 'Adyaksa'),
(14, 'Muh. Idham Pratama', 12, 'SD', 'Adyaksa'),
(15, 'Ahmad Yusuf', 10, 'SD', 'Adyaksa'),
(16, 'Siti Alya Rahman', 13, 'SMP', 'Adyaksa'),
(17, 'Aurel Citra Anatasya', 14, 'SMP', 'Adyaksa'),
(18, 'Putri Nabila', 15, 'SMA/SMK', 'Adyaksa'),
(19, 'Reyhilda', 15, 'SMA/SMK', 'Adyaksa'),
(20, 'Firman', 7, 'TK', 'Manggala'),
(21, 'Syahira', 8, 'TK', 'Manggala'),
(22, 'Muh. Rayyan Fahreza IF', 6, 'TK', 'Manggala'),
(23, 'Muh. Gibran Pratama', 7, 'TK', 'Manggala'),
(24, 'Febi Fanisa', 14, 'SD', 'Manggala'),
(25, 'Muh. Alief Attariq', 9, 'SD', 'Manggala'),
(26, 'Farhan', 12, 'SD', 'Manggala'),
(27, 'Putrianti', 11, 'SD', 'Manggala'),
(28, 'Azizah Aulia Putri', 7, 'SD', 'Manggala'),
(29, 'Nur Fadillah', 0, 'SD', 'Manggala'),
(30, 'Aprilia Putri Yasmin', 5, 'SD', 'Manggala'),
(31, 'Ira Puspita', 11, 'SD', 'Manggala'),
(32, 'Rafika Azzahra Iqbal', 12, 'SD', 'Manggala'),
(33, 'Nadifha', 9, 'SD', 'Manggala'),
(34, 'Umar Ali Muktar', 9, 'SD', 'Manggala'),
(35, 'Juwanda', 9, 'SD', 'Manggala'),
(36, 'Nur Aini Bahar', 8, 'SD', 'Manggala'),
(37, 'Almas Saputra', 9, 'SD', 'Manggala'),
(38, 'Nur Fadillah', 9, 'SD', 'Manggala'),
(39, 'Pitria', 12, 'SD', 'Manggala'),
(40, 'Fajriah An Najwa Duha', 14, 'SMP', 'Manggala'),
(41, 'Salsabila', 13, 'SMP', 'Manggala'),
(42, 'Nur Ainun Humaira R.', 14, 'SMP', 'Manggala'),
(43, 'Rasti Salsabila R.', 0, 'SMP', 'Manggala'),
(44, 'Riska Aminarti', 14, 'SMA/SMK', 'Manggala'),
(45, 'Rahmawati', 14, 'SD', 'Unhas'),
(46, 'M. Arham', 15, 'SD', 'Unhas'),
(47, 'Nur Amelia As Zahra', 12, 'SD', 'Unhas'),
(48, 'Rania Humaira', 11, 'SD', 'Unhas'),
(49, 'Muh Arkam Said', 8, 'SD', 'Unhas'),
(50, 'Muh Akbar', 9, 'SD', 'Unhas'),
(51, 'Alif Maulana', 9, 'SD', 'Unhas'),
(52, 'Muh. Firmansyah', 10, 'SD', 'Unhas'),
(53, 'Dafa Sanjaya Pratama', 9, 'SD', 'Unhas'),
(54, 'Muhammad Sul Hidayat', 10, 'SD', 'Unhas'),
(55, 'Nur Hidaya Anggi Putriani', 14, 'SMP', 'Unhas'),
(56, 'Muhammad Alwi Nur', 13, 'SMP', 'Unhas'),
(57, 'Mutiara', 14, 'SMP', 'Unhas'),
(58, 'Rangga Saputra', 14, 'SMP', 'Unhas'),
(59, 'Fitrah Ramadhani', 17, 'SMA/SMK', 'Unhas'),
(60, 'Rahma Dila', 16, 'SMA/SMK', 'Unhas'),
(61, 'Nurafni', 17, 'SMA/SMK', 'Unhas'),
(62, 'Fitriany H.', 6, 'Belum Sekolah', 'Unhas'),
(63, 'Nur Almira Raissa', 7, 'Belum Sekolah', 'Unhas'),
(64, 'Muhammad Rizki Adam', 5, 'Belum Sekolah', 'Unhas'),
(65, 'Muh Azhka M.', 6, 'Belum Sekolah', 'Unhas'),
(66, 'Aila Agustina', 6, 'Belum Sekolah', 'BTP'),
(67, 'Muh. Rafly Tungga', 5, 'Belum Sekolah', 'BTP'),
(68, 'Ana Alfiana', 11, 'SD', 'BTP'),
(69, 'Aisyah Sagita', 8, 'SD', 'BTP'),
(70, 'Fajar Abiansyah', 11, 'SD', 'BTP'),
(71, 'Almera Azzahra S.', 0, 'SD', 'BTP'),
(72, 'Alfarizky Nazeef', 0, 'SD', 'BTP'),
(73, 'Muh. Rafa Akbar', 8, 'SD', 'BTP'),
(74, 'Aulia Noviyanti Syahrul', 7, 'SD', 'BTP'),
(75, 'Muh. Abraham Hadju', 12, 'SMP', 'BTP'),
(76, 'Aliyah Humairah', 12, 'SMP', 'BTP'),
(77, 'Almira Azzahra', 6, 'TK', 'Telkomas'),
(78, 'Abriyanti', 8, 'SD', 'Telkomas'),
(79, 'Asisah Asahra', 6, 'SD', 'Telkomas'),
(80, 'Arif', 0, 'SD', 'Telkomas'),
(81, 'Fira', 0, 'SD', 'Telkomas'),
(82, 'Fajar', 10, 'SD', 'Telkomas'),
(83, 'Faril', 11, 'SD', 'Telkomas'),
(84, 'Muh. Adnan Khair', 10, 'SD', 'Telkomas'),
(85, 'Muh. Hairul', 11, 'SD', 'Telkomas'),
(86, 'Nopal', 0, 'SD', 'Telkomas'),
(87, 'Najwa Salsabila', 6, 'SD', 'Telkomas'),
(88, 'Nur Alifa', 6, 'SD', 'Telkomas'),
(89, 'Nur Azizah', 10, 'SD', 'Telkomas'),
(90, 'Rifal', 12, 'SD', 'Telkomas'),
(91, 'Ulan Ratna Sari', 8, 'SD', 'Telkomas'),
(92, 'Natasia Dania', 6, 'SD', 'Telkomas'),
(93, 'Nurul', 0, 'SD', 'Telkomas'),
(94, 'Ilham', 0, 'SD', 'Telkomas'),
(95, 'Muh. Reski Aditya', 11, 'SD', 'Telkomas'),
(96, 'Asmaul Husna', 13, 'SMP', 'Telkomas'),
(97, 'Aco', 14, 'SMP', 'Telkomas'),
(98, 'Acce', 0, 'SMP', 'Telkomas'),
(99, 'Nisa', 0, 'SMP', 'Telkomas');

-- --------------------------------------------------------

--
-- Table structure for table `pendamping`
--

CREATE TABLE `pendamping` (
  `id_pendamping` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_pendamping` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendamping`
--

INSERT INTO `pendamping` (`id_pendamping`, `id_user`, `nama_pendamping`, `no_hp`) VALUES
(8, 12, 'Mundzier Mohammad Mustarilamada', '81381745297'),
(9, 13, 'Rezky Suara Maret', '82197564830'),
(10, 14, 'Nurfiya Fajriyani', '85256173948'),
(11, 15, 'Nur Afiliya Triasty Zugito', '81572849361'),
(12, 16, 'Wadyafia Ramadhani', '83814725690'),
(13, 17, 'St. Naura', '82345918674'),
(14, 18, 'Aini Nurul Azlami', '81924756318'),
(15, 19, 'Athiyyah Salsabilla Lalisu', '85173684295'),
(16, 20, 'Faiz Ramadhan', '82289145736'),
(17, 21, 'Adnin An-Nisa Khaeriyah TH', '81357962814'),
(18, 22, 'Dwi Emilia', '83172845960'),
(19, 23, 'Indah Mawar Adinda Hasan', '85297364815'),
(20, 24, 'Afni Nur Nahdiyah', '82176548329'),
(21, 25, 'Jessica Agustin', '81238947561'),
(22, 26, 'Dina Fadillah', '83897214653'),
(23, 27, 'Immi Maulidyah', '85164293875'),
(24, 28, 'Nur Alifah', '81874365291'),
(25, 29, 'Musdalipa', '82364957182'),
(26, 30, 'Desriyanti Anwar', '85389471625'),
(27, 31, 'Kamil Anshari', '81296537418'),
(28, 32, 'Andi Muhammad Kahfi', '83286471953'),
(29, 33, 'Angga Zefyan', '82158734926'),
(30, 34, 'Tasya Salsabilah Putri', '85247618359'),
(31, 35, 'Nengsih Pratiwi', '81935847261'),
(32, 36, 'Rezky Salsabila', '82473915684'),
(33, 37, 'Anni\'am Muliarta', '83165924837'),
(34, 38, 'Nurul Amalia Elmin', '85392748516'),
(35, 39, 'Adisya Putri Islamiah', '81586294713'),
(36, 40, 'Mufidah Naura Anwar', '82341976528'),
(37, 41, 'Andi Habibah Nurannissyah Yusran', '83759216845'),
(38, 42, 'Ifdha Nafira Amda', '85138472695'),
(39, 43, 'Yusuf Kalla', '81472695318'),
(40, 44, 'Razinah Zahirah', '82968135742'),
(41, 45, 'Aan Abdullah Farhan', '83214857693'),
(42, 46, 'Lilis Amalia', '85483729165'),
(43, 47, 'Novia Rahmadani', '81769542813'),
(44, 48, 'Fitri', '82534186972'),
(45, 49, 'Nadilla S', '83687241509'),
(46, 50, 'Sarah Shafa Zabrani', '85271694358'),
(47, 51, 'Achmad Centro Milan', '81893275641'),
(48, 52, 'Nurhidayah Jufri', '82754913286');

-- --------------------------------------------------------

--
-- Table structure for table `pendamping_anak`
--

CREATE TABLE `pendamping_anak` (
  `id_pendamping_anak` int(11) NOT NULL,
  `id_pendamping` int(11) NOT NULL,
  `id_anak` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendamping_anak`
--

INSERT INTO `pendamping_anak` (`id_pendamping_anak`, `id_pendamping`, `id_anak`) VALUES
(1, 8, 2),
(2, 8, 3),
(3, 8, 4),
(4, 9, 5),
(5, 9, 6),
(6, 9, 7),
(7, 10, 8),
(8, 10, 9),
(9, 10, 10),
(10, 11, 11),
(11, 11, 12),
(12, 11, 13),
(13, 12, 14),
(14, 12, 15),
(15, 12, 16),
(16, 13, 17),
(17, 13, 18),
(18, 13, 19),
(19, 14, 20),
(20, 14, 21),
(21, 14, 22),
(22, 15, 23),
(23, 15, 24),
(24, 15, 25),
(25, 16, 26),
(26, 16, 27),
(27, 16, 28),
(28, 17, 29),
(29, 17, 30),
(30, 17, 31),
(31, 18, 32),
(32, 18, 33),
(33, 18, 34),
(34, 19, 35),
(35, 19, 36),
(36, 19, 37),
(37, 20, 38),
(38, 20, 39),
(39, 20, 40),
(40, 21, 41),
(41, 21, 42),
(42, 21, 43),
(43, 22, 44),
(44, 22, 45),
(45, 22, 46),
(46, 23, 47),
(47, 23, 48),
(48, 23, 49),
(49, 24, 50),
(50, 24, 51),
(51, 25, 52),
(52, 25, 53),
(53, 26, 54),
(54, 26, 55),
(55, 27, 56),
(56, 27, 57),
(57, 28, 58),
(58, 28, 59),
(59, 29, 60),
(60, 29, 61),
(61, 30, 62),
(62, 30, 63),
(63, 31, 64),
(64, 31, 65),
(65, 32, 66),
(66, 32, 67),
(67, 33, 68),
(68, 33, 69),
(69, 34, 70),
(70, 34, 71),
(71, 35, 72),
(72, 35, 73),
(73, 36, 74),
(74, 36, 75),
(75, 37, 76),
(76, 37, 77),
(77, 38, 78),
(78, 38, 79),
(79, 39, 80),
(80, 39, 81),
(81, 40, 82),
(82, 40, 83),
(83, 41, 84),
(84, 41, 85),
(85, 42, 86),
(86, 42, 87),
(87, 43, 88),
(88, 43, 89),
(89, 44, 90),
(90, 44, 91),
(91, 45, 92),
(92, 45, 93),
(93, 46, 94),
(94, 46, 95),
(95, 47, 96),
(96, 47, 97),
(97, 48, 98),
(98, 48, 99);

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail_monitoring`
--

CREATE TABLE `tb_detail_monitoring` (
  `id_detail_monitoring` int(11) NOT NULL,
  `id_monitoring` int(11) NOT NULL,
  `id_indikator` int(11) NOT NULL,
  `skor` tinyint(4) NOT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_detail_monitoring`
--

INSERT INTO `tb_detail_monitoring` (`id_detail_monitoring`, `id_monitoring`, `id_indikator`, `skor`, `catatan`) VALUES
(1, 1685, 1, 3, 'sudah bisa menghafal rukun iman dan islam '),
(2, 1685, 2, 2, 'masih tahapan iqra dan masih butuh dituntun'),
(3, 1685, 3, 4, 'selalu berdoa sebelum memulai proses belajar secara mandiri'),
(4, 1685, 4, 4, 'mendengarkan dengan baik ketika pendamping memberi pelajaran'),
(5, 1686, 5, 4, 'taat pada aturan kelas dan mendengarkan pendamping'),
(6, 1686, 6, 4, 'tugas yang diberikan selalu diselsaikan dengan baik'),
(7, 1686, 7, 3, 'masih perlu ditingkatkan'),
(8, 1686, 8, 2, 'sudah mulai bisa mengerjakan dalam kelompok walau biasa ada selisih'),
(9, 1687, 9, 4, 'selalu menghasilkan karya yg kreatif'),
(10, 1687, 10, 2, 'mulai mau berbicara depan umum walau masih butuh arahan'),
(11, 1687, 11, 4, 'mampu menyelesaikan tugas dengan baik'),
(12, 1687, 12, 4, 'terampil dan mandiri'),
(13, 1688, 13, 4, 'sudah lancar membaca tanpa mengeja'),
(14, 1688, 14, 4, 'sudah lancar operasi perhitungan yang dasar'),
(15, 1688, 15, 2, 'masih butuh [endampingan'),
(16, 1688, 16, 4, 'konsisten dan fokus mengikuti pembelajaran sampai akhir'),
(17, 1689, 1, 2, 'masih butuh dampingan mengenai materi agama'),
(18, 1689, 2, 2, 'sdh mulai bisa membaca iqra'),
(19, 1689, 3, 4, 'selalu berdoa dengan mandiri sebelum pembelajaran dimulai'),
(20, 1689, 4, 4, 'berperilaku sopan dan baik'),
(21, 1690, 5, 3, 'mulai disiplin walau butuh sedikirt arahan'),
(22, 1690, 6, 3, 'tugas mulai bisa diselsaikan tepat waktu'),
(23, 1690, 7, 3, 'hanya butuh sekali kali pengingat'),
(24, 1690, 8, 3, 'sudah bisa bekerja dalam berkelompok'),
(25, 1691, 9, 3, 'mulai berkembang'),
(26, 1691, 10, 2, 'masih ragu2 dan perlu ditingkatkan'),
(27, 1691, 11, 3, 'butuh sekali kali motivasi dari pendamping'),
(28, 1691, 12, 4, 'cukup terampil dan perlu konsisten'),
(29, 1692, 13, 4, 'sudah lancar tanpa mengeja'),
(30, 1692, 14, 3, 'sudah cukup baik tapi perlu ditingkatkan'),
(31, 1692, 15, 2, 'masih butuh bantuan'),
(32, 1692, 16, 5, 'sangat fokus dan memperhatikan pendamping sampai akhir'),
(33, 1693, 1, 4, 'sudah bisa menjawab pertanyaan mengenai materi agama dengan lancar'),
(34, 1693, 2, 4, 'masih iqra tapi sudah lancar'),
(35, 1693, 3, 5, 'selalu berdoa tanpa disuruh sebelum memulai pembelajaran '),
(36, 1693, 4, 4, 'berperilaku sopan dan baik'),
(37, 1694, 5, 4, 'disiplin dan taat aturan kelas'),
(38, 1694, 6, 4, 'tugas diselesaikan tepat waktu'),
(39, 1694, 7, 4, 'berkembang dari pembelajaran sebelumnya'),
(40, 1694, 8, 4, 'bekerja sama dengan teman dan menghargau'),
(41, 1695, 9, 4, 'sudah berkembang dari sebelumnya'),
(42, 1695, 10, 4, 'percaya diri di depan umum'),
(43, 1695, 11, 4, 'rajin dan tekun setiap pembelajaran'),
(44, 1695, 12, 4, 'mandiri dan konsisten'),
(45, 1696, 13, 4, 'sudah lancar membaca'),
(46, 1696, 14, 4, 'sudah mulai bisa operasi perhitungan tapi sekali kali masih butuh dampingan'),
(47, 1696, 15, 3, 'masih butuh dampingan'),
(48, 1696, 16, 5, 'aktif dan fokus dari awal sampai akhir'),
(49, 1697, 1, 1, 'masih perlu dampingan dan arahan'),
(50, 1697, 2, 1, 'masih terbata bata saat mengaji dan butuh arahan'),
(51, 1697, 3, 3, 'sudah bisa berdoa mandiri'),
(52, 1697, 4, 3, 'sopan walau masih butuh arahan'),
(53, 1698, 5, 2, 'masih butuh diingatkan saat pembelajaran'),
(54, 1698, 6, 2, 'masih butuh dampingan pendamping'),
(55, 1698, 7, 3, 'sudah cukup baik tai perlu dampingan terus menerus'),
(56, 1698, 8, 1, 'masih perlu arahan pendamping agar ingin berbaur dengan yg lain'),
(57, 1699, 9, 2, 'masih perlu ditingkatkan'),
(58, 1699, 10, 1, 'butuh dampingan dan arahan'),
(59, 1699, 11, 2, 'masih butuh arahan dan motivasi pendamping'),
(60, 1699, 12, 2, 'masih perlu dampingan'),
(61, 1700, 13, 2, 'mulai bisa membaca beberapa kata walau masih mengeja'),
(62, 1700, 14, 1, 'perlu arahan pendamping'),
(63, 1700, 15, 1, 'butuh dampingan'),
(64, 1700, 16, 3, 'sudah mulai bisa fokus tapi harus pengawasan pendamping'),
(65, 1701, 1, 3, 'sudah bisa menjawab materi agama'),
(66, 1701, 2, 3, 'sudah berkembang tapi masih tahapan iqra'),
(67, 1701, 3, 4, 'berdoa secara mandiri tanpa disuruh'),
(68, 1701, 4, 4, 'sopan dan memperhatikan pengajar'),
(69, 1702, 5, 4, 'mandiri dalam pembelajaran'),
(70, 1702, 6, 4, 'tugas diselsaikan tepat waktu'),
(71, 1702, 7, 4, 'berkembang dari sebelumnya'),
(72, 1702, 8, 4, 'mampu bekerja sama dengan teman'),
(73, 1703, 9, 4, 'kreatif dan mandiri'),
(74, 1703, 10, 4, 'percaya diri didepan umum'),
(75, 1703, 11, 4, 'tekun dan rajin mengerjakan tugas yg diberikan'),
(76, 1703, 12, 3, 'cukup berkembang tapi masih butuh arahan'),
(77, 1704, 13, 4, 'membaca dengan lancar tanpa mengeja'),
(78, 1704, 14, 3, 'mampu melakukan operasi sederhana'),
(79, 1704, 15, 3, 'mulai bisa mencari solusi'),
(80, 1704, 16, 5, 'sangat fokus dari awal hingga akhir'),
(81, 1705, 1, 1, 'masih butuh pendampingan'),
(82, 1705, 2, 1, 'belum mampu mengaji dan butuh arahan'),
(83, 1705, 3, 3, 'mampu berdoa dengan mandiri'),
(84, 1705, 4, 4, 'sopan dan memperhatikan pendamping'),
(85, 1706, 5, 3, 'cukup berkembang tapi masih butuh pengawasan'),
(86, 1706, 6, 2, 'masih butuh dampingan'),
(87, 1706, 7, 3, 'cukup jujur walau butuh arahan'),
(88, 1706, 8, 1, 'belum mau bekerja sama dengan teman yg lain'),
(89, 1707, 9, 1, 'belum mampu menunjukkan ide'),
(90, 1707, 10, 1, 'belum berani berbicara depan org lain'),
(91, 1707, 11, 2, 'mulai berusaha walau butuh dampingan'),
(92, 1707, 12, 3, 'sudah cukup berkembang'),
(93, 1708, 13, 1, 'belum mampu membaca'),
(94, 1708, 14, 1, 'belum mengenal angka dan perhitungan'),
(95, 1708, 15, 1, 'masih butuh arahan'),
(96, 1708, 16, 3, 'mampu mengikuti dengan arahan pendamping'),
(97, 1709, 1, 4, 'mampu tanya jawab dan menjelaskan materi agama'),
(98, 1709, 2, 4, 'mengaji sudah lancar hanya sesekali butuh pengawasan'),
(99, 1709, 3, 4, 'mampu berdoa dengan mandiri tanpa dituntun'),
(100, 1709, 4, 4, 'sopan dan berakahlak baik saat pembelajaran'),
(101, 1710, 5, 4, 'mendengarkan pendamping saat pembelajaran'),
(102, 1710, 6, 4, 'tugas diselesaikan tepat waktu'),
(103, 1710, 7, 3, 'hanya butuh sekali2 diingatkan'),
(104, 1710, 8, 4, 'mampu bekerja sama dengan teman yg lain'),
(105, 1711, 9, 3, 'mampu memberikan ide baru dan kreatif'),
(106, 1711, 10, 4, 'percaya diri di depan org lain'),
(107, 1711, 11, 3, 'hanya bitj sekali2 arahan'),
(108, 1711, 12, 4, 'berkembang cukup baik'),
(109, 1712, 13, 5, 'mampu bercerita kembali dengan lancar'),
(110, 1712, 14, 4, 'mampu melakukan operasi perhitungan tanpa arahan'),
(111, 1712, 15, 3, 'sudah cukup berkembang'),
(112, 1712, 16, 5, 'fokus dan memperhatikan pendamping saat pembelajaran sampai akhir');

-- --------------------------------------------------------

--
-- Table structure for table `tb_indikator`
--

CREATE TABLE `tb_indikator` (
  `id_indikator` int(11) NOT NULL,
  `id_modul` int(11) NOT NULL,
  `nama_indikator` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_indikator`
--

INSERT INTO `tb_indikator` (`id_indikator`, `id_modul`, `nama_indikator`) VALUES
(1, 1, 'Pemahaman materi agama'),
(2, 1, 'Praktik ibadah'),
(3, 1, 'Sikap religius'),
(4, 1, 'Akhlak'),
(5, 2, 'Disiplin'),
(6, 2, 'Tanggung jawab'),
(7, 2, 'Kejujuran'),
(8, 2, 'Kerja sama'),
(9, 3, 'Kreativitas'),
(10, 3, 'Percaya diri'),
(11, 3, 'Ketekunan'),
(12, 3, 'Perkembangan keterampilan'),
(13, 4, 'Pemahaman bacaan'),
(14, 4, 'Kemampuan berhitung'),
(15, 4, 'Pemecahan masalah'),
(16, 4, 'Kemampuan mengikuti pembelajaran');

-- --------------------------------------------------------

--
-- Table structure for table `tb_modul`
--

CREATE TABLE `tb_modul` (
  `id_modul` int(11) NOT NULL,
  `nama_modul` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_modul`
--

INSERT INTO `tb_modul` (`id_modul`, `nama_modul`) VALUES
(1, 'Pendidikan Agama Islam'),
(2, 'Pendidikan Karakter'),
(3, 'Minat & Bakat'),
(4, 'Pendidikan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_monitoring`
--

CREATE TABLE `tb_monitoring` (
  `id_monitoring` int(11) NOT NULL,
  `id_anak` int(11) NOT NULL,
  `id_pendamping` int(11) NOT NULL,
  `id_modul` int(11) NOT NULL,
  `tanggal_monitoring` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_monitoring`
--

INSERT INTO `tb_monitoring` (`id_monitoring`, `id_anak`, `id_pendamping`, `id_modul`, `tanggal_monitoring`) VALUES
(1685, 11, 34, 1, '2026-07-16'),
(1686, 11, 34, 2, '2026-07-16'),
(1687, 11, 34, 3, '2026-07-16'),
(1688, 11, 34, 4, '2026-07-16'),
(1689, 5, 34, 1, '2026-07-16'),
(1690, 5, 34, 2, '2026-07-16'),
(1691, 5, 34, 3, '2026-07-16'),
(1692, 5, 34, 4, '2026-07-16'),
(1693, 11, 34, 1, '2026-07-23'),
(1694, 11, 34, 2, '2026-07-23'),
(1695, 11, 34, 3, '2026-07-23'),
(1696, 11, 34, 4, '2026-07-23'),
(1697, 3, 34, 1, '2026-07-23'),
(1698, 3, 34, 2, '2026-07-23'),
(1699, 3, 34, 3, '2026-07-23'),
(1700, 3, 34, 4, '2026-07-23'),
(1701, 5, 34, 1, '2026-07-23'),
(1702, 5, 34, 2, '2026-07-23'),
(1703, 5, 34, 3, '2026-07-23'),
(1704, 5, 34, 4, '2026-07-23'),
(1705, 2, 34, 1, '2026-07-23'),
(1706, 2, 34, 2, '2026-07-23'),
(1707, 2, 34, 3, '2026-07-23'),
(1708, 2, 34, 4, '2026-07-23'),
(1709, 16, 34, 1, '2026-07-23'),
(1710, 16, 34, 2, '2026-07-23'),
(1711, 16, 34, 3, '2026-07-23'),
(1712, 16, 34, 4, '2026-07-23');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pendamping','relawan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `username`, `password`, `role`) VALUES
(10, 'Ilmi', 'admin', 'admin111', 'admin'),
(11, 'volunteer', 'relawan', 'relawan123', 'relawan'),
(12, 'Mundzier Mohammad Mustarilamada', 'mundzier', 'kpaj123', 'pendamping'),
(13, 'Rezky Suara Maret', 'rezkysuara', 'kpaj123', 'pendamping'),
(14, 'Nurfiya Fajriyani', 'nurfiya', 'kpaj123', 'pendamping'),
(15, 'Nur Afiliya Triasty Zugito', 'nurafiliya', 'kpaj123', 'pendamping'),
(16, 'Wadyafia Ramadhani', 'wadyafia', 'kpaj123', 'pendamping'),
(17, 'St. Naura', 'stnaura', 'kpaj123', 'pendamping'),
(18, 'Aini Nurul Azlami', 'aininurul', 'kpaj123', 'pendamping'),
(19, 'Athiyyah Salsabilla Lalisu', 'athiyyah', 'kpaj123', 'pendamping'),
(20, 'Faiz Ramadhan', 'faizramadhan', 'kpaj123', 'pendamping'),
(21, 'Adnin An-Nisa Khaeriyah TH', 'adninannisa', 'kpaj123', 'pendamping'),
(22, 'Dwi Emilia', 'dwiemilia', 'kpaj123', 'pendamping'),
(23, 'Indah Mawar Adinda Hasan', 'indahmawar', 'kpaj123', 'pendamping'),
(24, 'Afni Nur Nahdiyah', 'afninur', 'kpaj123', 'pendamping'),
(25, 'Jessica Agustin', 'jessicaagustin', 'kpaj123', 'pendamping'),
(26, 'Dina Fadillah', 'dinafadillah', 'kpaj123', 'pendamping'),
(27, 'Immi Maulidyah', 'immimaulidyah', 'kpaj123', 'pendamping'),
(28, 'Nur Alifah', 'nuralifah', 'kpaj123', 'pendamping'),
(29, 'Musdalipa', 'musdalipa', 'kpaj123', 'pendamping'),
(30, 'Desriyanti Anwar', 'desriyanti', 'kpaj123', 'pendamping'),
(31, 'Kamil Anshari', 'kamilanshari', 'kpaj123', 'pendamping'),
(32, 'Andi Muhammad Kahfi', 'andikahfi', 'kpaj123', 'pendamping'),
(33, 'Angga Zefyan', 'anggazefyan', 'kpaj123', 'pendamping'),
(34, 'Tasya Salsabilah Putri', 'tasyasalsabilah', 'kpaj123', 'pendamping'),
(35, 'Nengsih Pratiwi\r\n', 'nengsihpratiwi', 'kpaj123', 'pendamping'),
(36, 'Rezky Salsabila\r\n', 'rezkysalsabila', 'kpaj123', 'pendamping'),
(37, 'Anni\'am Muliarta\r\n', 'anniammuliarta', 'kpaj123', 'pendamping'),
(38, 'Nurul Amalia Elmin\r\n', 'nurulamalia', 'kpaj123', 'pendamping'),
(39, 'Adisya Putri Islamiah\r\n', 'adisyaputri', 'kpaj123', 'pendamping'),
(40, 'Mufidah Naura Anwar\r\n', 'mufidahnaura', 'kpaj123', 'pendamping'),
(41, 'Andi Habibah Nurannissyah Yusran\r\n', 'andihabibah', 'kpaj123', 'pendamping'),
(42, 'Ifdha Nafira Amda\r\n', 'ifdhanafira', 'kpaj123', 'pendamping'),
(43, 'Yusuf Kalla\r\n', 'yusufkalla', 'kpaj123', 'pendamping'),
(44, 'Razinah Zahirah\r\n', 'razinah', 'kpaj123', 'pendamping'),
(45, 'Aan Abdullah Farhan\r\n', 'aanabdullah', 'kpaj123', 'pendamping'),
(46, 'Lilis Amalia\r\n', 'lilisamalia', 'kpaj123', 'pendamping'),
(47, 'Novia Rahmadani\r\n', 'noviarahmadani', 'kpaj123', 'pendamping'),
(48, 'Fitri\r\n', 'fitri', 'kpaj123', 'pendamping'),
(49, 'Nadilla S\r\n', 'nadillas', 'kpaj123', 'pendamping'),
(50, 'Sarah Shafa Zabrani\r\n', 'sarahshafa', 'kpaj123', 'pendamping'),
(51, 'Achmad Centro Milan\r\n', 'achmadcentro', 'kpaj123', 'pendamping'),
(52, 'Nurhidayah Jufri\r\n', 'nurhidayah', 'kpaj123', 'pendamping');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anak`
--
ALTER TABLE `anak`
  ADD PRIMARY KEY (`id_anak`);

--
-- Indexes for table `pendamping`
--
ALTER TABLE `pendamping`
  ADD PRIMARY KEY (`id_pendamping`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `pendamping_anak`
--
ALTER TABLE `pendamping_anak`
  ADD PRIMARY KEY (`id_pendamping_anak`),
  ADD KEY `fk_pa_pendamping` (`id_pendamping`),
  ADD KEY `fk_pa_anak` (`id_anak`);

--
-- Indexes for table `tb_detail_monitoring`
--
ALTER TABLE `tb_detail_monitoring`
  ADD PRIMARY KEY (`id_detail_monitoring`),
  ADD UNIQUE KEY `id_monitoring` (`id_monitoring`,`id_indikator`),
  ADD KEY `id_indikator` (`id_indikator`);

--
-- Indexes for table `tb_indikator`
--
ALTER TABLE `tb_indikator`
  ADD PRIMARY KEY (`id_indikator`),
  ADD KEY `id_modul` (`id_modul`);

--
-- Indexes for table `tb_modul`
--
ALTER TABLE `tb_modul`
  ADD PRIMARY KEY (`id_modul`);

--
-- Indexes for table `tb_monitoring`
--
ALTER TABLE `tb_monitoring`
  ADD PRIMARY KEY (`id_monitoring`),
  ADD KEY `id_anak` (`id_anak`),
  ADD KEY `id_pendamping` (`id_pendamping`),
  ADD KEY `id_modul` (`id_modul`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anak`
--
ALTER TABLE `anak`
  MODIFY `id_anak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `pendamping`
--
ALTER TABLE `pendamping`
  MODIFY `id_pendamping` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `pendamping_anak`
--
ALTER TABLE `pendamping_anak`
  MODIFY `id_pendamping_anak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `tb_detail_monitoring`
--
ALTER TABLE `tb_detail_monitoring`
  MODIFY `id_detail_monitoring` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `tb_indikator`
--
ALTER TABLE `tb_indikator`
  MODIFY `id_indikator` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_modul`
--
ALTER TABLE `tb_modul`
  MODIFY `id_modul` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_monitoring`
--
ALTER TABLE `tb_monitoring`
  MODIFY `id_monitoring` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1713;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pendamping`
--
ALTER TABLE `pendamping`
  ADD CONSTRAINT `fk_pendamping_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendamping_anak`
--
ALTER TABLE `pendamping_anak`
  ADD CONSTRAINT `fk_pa_anak` FOREIGN KEY (`id_anak`) REFERENCES `anak` (`id_anak`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pa_pendamping` FOREIGN KEY (`id_pendamping`) REFERENCES `pendamping` (`id_pendamping`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_detail_monitoring`
--
ALTER TABLE `tb_detail_monitoring`
  ADD CONSTRAINT `tb_detail_monitoring_ibfk_1` FOREIGN KEY (`id_monitoring`) REFERENCES `tb_monitoring` (`id_monitoring`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_detail_monitoring_ibfk_2` FOREIGN KEY (`id_indikator`) REFERENCES `tb_indikator` (`id_indikator`) ON UPDATE CASCADE;

--
-- Constraints for table `tb_indikator`
--
ALTER TABLE `tb_indikator`
  ADD CONSTRAINT `tb_indikator_ibfk_1` FOREIGN KEY (`id_modul`) REFERENCES `tb_modul` (`id_modul`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tb_monitoring`
--
ALTER TABLE `tb_monitoring`
  ADD CONSTRAINT `tb_monitoring_ibfk_1` FOREIGN KEY (`id_anak`) REFERENCES `anak` (`id_anak`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_monitoring_ibfk_2` FOREIGN KEY (`id_pendamping`) REFERENCES `pendamping` (`id_pendamping`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_monitoring_ibfk_3` FOREIGN KEY (`id_modul`) REFERENCES `tb_modul` (`id_modul`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
