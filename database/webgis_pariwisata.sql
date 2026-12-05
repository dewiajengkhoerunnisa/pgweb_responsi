-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 06:59 PM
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
-- Database: `webgis_pariwisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `wisata`
--

CREATE TABLE `wisata` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jam_buka` varchar(100) DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_tiket` varchar(50) DEFAULT NULL,
  `kategori` varchar(30) DEFAULT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `lon` double NOT NULL,
  `lat` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wisata`
--

INSERT INTO `wisata` (`id`, `nama`, `jam_buka`, `telepon`, `website`, `deskripsi`, `harga_tiket`, `kategori`, `kecamatan`, `lon`, `lat`) VALUES
(2, 'Legian Beach', '', '', '', 'Pantai di utara Kuta yang lebih lengang, populer untuk berselancar dan menikmati senja.', 'Gratis (parkir berbayar)', 'Pantai', 'Kuta', 115.164104, -8.703451),
(3, 'Pantai Balangan', '', '', '', 'Pantai di kawasan Pecatu dengan ombak untuk berselancar dan tebing karang.', '', 'Pantai', 'Kuta Selatan', 115.12324, -8.792296),
(4, 'Pantai Padang Padang', '', '', '', 'Teluk kecil di Pecatu yang terkenal dengan pasir putih dan spot selancar kelas dunia.', 'Sekitar Rp10.000-20.000 (cek di lokasi)', 'Pantai', 'Kuta Selatan', 115.103766, -8.811222),
(5, 'Pantai Thomas', '', '', '', 'Pantai di kawasan Pecatu dengan ombak untuk berselancar dan tebing karang.', '', 'Pantai', 'Kuta Selatan', 115.097419, -8.812318),
(6, 'Tanjung Benoa', '', '', '', 'Pantai di Nusa Dua dengan deretan olahraga air seperti parasailing dan banana boat.', '', 'Pantai', 'Kuta Selatan', 115.223235, -8.765509),
(7, 'Pantai Jerman', '', '', '', 'Pantai di kawasan Tuban yang dikenal sebagai pantai bagi pengunjung dari berbagai negara.', '', 'Pantai', 'Kuta', 115.162288, -8.734122),
(8, 'Pantai Kuta', '', '', '', 'Pantai paling terkenal di Bali dengan pasir luas, ombak untuk berselancar pemula, dan pemandangan matahari terbenam.', 'Gratis (parkir berbayar)', 'Pantai', 'Kuta', 115.167999, -8.717968),
(9, 'Pererenan Beach', '', '', '', 'Pantai berpasir gelap di Kuta Utara yang populer untuk berselancar dan menyaksikan senja.', 'Gratis (parkir berbayar)', 'Pantai', 'Mengwi', 115.121087, -8.651565),
(10, 'Pantai Pandawa', '07:00-19:00', '', '', 'Pantai berpasir putih di apit tebing kapur di Kuta Selatan, terkenal dengan akses melalui celah batu.', 'Rp15.000 dewasa, Rp10.000 anak (domestik)', 'Pantai', 'Kuta Selatan', 115.184166, -8.845861),
(11, 'Waterbom Bali', '09:00-18:00', '+62 36-1755676', 'https://www.waterbom-bali.com/', 'Taman bermain air besar di Tuban dengan banyak seluncuran dan area santai.', 'Mulai Rp387.000 (tiket satu hari, data 2024)', 'Rekreasi', 'Kuta', 115.170544, -8.728354),
(12, 'The Ogoh Ogoh Bali Museum', 'Mo-Su 09:00-18:00', '+62 813-3795-1854', '', 'Museum pertama yang melestarikan ogoh-ogoh, patung raksasa yang diarak menjelang Nyepi.', 'Rp15.000 dewasa, Rp5.000 anak (WNI)', 'Budaya dan Sejarah', 'Mengwi', 115.170619, -8.543737),
(13, 'Pasar Senggol Kuta', '17:00-23:00 (pasar malam)', '', '', 'Pasar tradisional dengan pasar pagi dan jajanan malam khas Bali.', 'Gratis', 'Budaya dan Sejarah', 'Kuta', 115.17833, -8.724889),
(14, 'Sangeh', '08:00-17:00', '', '', 'Hutan pala yang dihuni ratusan monyet ekor panjang, dengan pura kuno di dalamnya.', 'Sekitar Rp20.000-30.000 (WNI)', 'Budaya dan Sejarah', 'Abiansemal', 115.206609, -8.480376),
(15, 'Taman Budaya Garuda Wisnu Kencana', '09:00-21:00', '+62 36-1703603', '', 'Taman budaya dengan patung Garuda Wisnu Kencana setinggi 121 meter dan pertunjukan seni budaya.', 'Rp125.000 dewasa, Rp100.000 anak 100-130 cm', 'Budaya dan Sejarah', 'Kuta Selatan', 115.164622, -8.81039),
(16, 'New Kuta Green Park', '', '', '', 'Taman rekreasi keluarga di Badung.', '', 'Rekreasi', 'Kuta Selatan', 115.125215, -8.799034),
(18, 'Nyaman Gallery', '', '+62 361 736226', '', 'Galeri seni dan karya kerajinan di Badung.', '', 'Budaya dan Sejarah', 'Kuta', 115.16685, -8.684515),
(19, 'Museum Tjok Agung Tresna Ayunan', '', '', '', 'Museum dan galeri seni di Badung.', '', 'Budaya dan Sejarah', 'Abiansemal', 115.200784, -8.510349),
(20, 'Pura Luhur Uluwatu', '07:00-19:00', '', '', 'Pura sea temple di atas tebing setinggi sekitar 70 meter, terkenal dengan matahari terbenam dan pertunjukan Tari Kecak.', 'Rp50.000 dewasa, Rp30.000 anak (wisatawan asing); ', 'Budaya dan Sejarah', 'Kuta Selatan', 115.08441, -8.829393),
(21, 'Kembengan Sari Water Park', '', '', '', 'Taman rekreasi keluarga di Badung.', '', 'Rekreasi', 'Petang', 115.212167, -8.392442),
(22, 'Jimbaran Beach', '', '', '', 'Teluk di Kuta Selatan yang terkenal dengan kuliner makan malam seafood di tepi pantai.', 'Gratis (parkir berbayar)', 'Pantai', 'Kuta Selatan', 115.163925, -8.780891),
(23, 'Sky Cliff Viewpoint Area', '', '', '', 'Titik pandang tebing dengan panorama laut lepas di Bukit Badung.', '', 'Pemandangan', 'Kuta Selatan', 115.085248, -8.830747),
(24, 'Bukit Timbis Paragliding launch site', '', '', '', 'Lokasi lepas landas paralayang dengan pemandangan pantai dari ketinggian.', '', 'Pemandangan', 'Kuta Selatan', 115.192008, -8.841972),
(25, 'Bali Shell Museum', '', '', '', 'Museum dan galeri seni di Badung.', '', 'Budaya dan Sejarah', 'Kuta', 115.186715, -8.714265),
(26, 'Becak museum', '', '', '', 'Museum dan galeri seni di Badung.', '', 'Budaya dan Sejarah', 'Kuta', 115.183883, -8.709344),
(27, 'Artissimo Gallery', '', '', '', 'Galeri seni dan karya kerajinan di Badung.', '', 'Budaya dan Sejarah', 'Kuta Utara', 115.164488, -8.671991),
(28, 'Ekowisata mangrove', '', '', '', 'Wisata alam dan agrowisata di Badung.', '', 'Rekreasi', 'Kuta', 115.183277, -8.743891),
(29, 'Taman Rekreasi Bethesda', '', '', '', 'Taman rekreasi keluarga di Badung.', '', 'Rekreasi', 'Kuta Utara', 115.148203, -8.654316),
(30, 'Gala Viewpoint', '', '', '', 'Titik pandang tebing dengan panorama laut lepas di Bukit Badung.', '', 'Pemandangan', 'Kuta Selatan', 115.205725, -8.836529),
(31, 'Sunset Point', '', '', '', 'Titik pandang tebing dengan panorama laut lepas di Bukit Badung.', '', 'Pemandangan', 'Kuta Selatan', 115.124981, -8.789887),
(32, 'Bahama-Swing and rafting', '', '', '', 'Wisata petualangan seperti gokart, selancar indoor, dan arung jeram.', '', 'Rekreasi', 'Abiansemal', 115.240749, -8.489923),
(33, 'Flowhouse Bali (Indoor Surfing)', '', '', 'https://instagram.com/flowhousebali', 'Wisata petualangan seperti gokart, selancar indoor, dan arung jeram.', '', 'Rekreasi', 'Kuta', 115.177034, -8.70495),
(34, 'WaterBlow', '09:00-18:00', '', '', 'Titik semburan air laut alami di Nusa Dua yang menyembur ke atas saat ombak besar.', 'Rp15.000 (domestik), Rp25.000 (asing)', 'Pemandangan', 'Kuta Selatan', 115.239845, -8.80385),
(35, 'Alam Paragliding Flying Site', '', '', '', 'Lokasi lepas landas paralayang dengan pemandangan pantai dari ketinggian.', '', 'Pemandangan', 'Kuta Selatan', 115.205327, -8.836562),
(36, 'Suluban Beach', '', '', '', 'Pantai di kawasan Pecatu dengan ombak untuk berselancar dan tebing karang.', '', 'Pantai', 'Kuta Selatan', 115.088317, -8.815548),
(37, 'Go Kart Bali', 'Mo-Su 10:00-18:00', '+62 812-3996-5343', 'http://www.kartingstarbali.com', 'Wisata petualangan seperti gokart, selancar indoor, dan arung jeram.', '', 'Rekreasi', 'Kuta Selatan', 115.148997, -8.79264),
(38, 'Jambe Asri Agroturism', '', '', '', 'Wisata alam dan agrowisata di Badung.', '', 'Rekreasi', 'Kuta Selatan', 115.0963, -8.834386),
(39, 'Karang Boma Cliff', '', '', '', 'Titik pandang tebing dengan panorama laut lepas di Bukit Badung.', '', 'Pemandangan', 'Kuta Selatan', 115.08841, -8.836756),
(40, 'Pantai Petitenget', '', '', '', 'Pantai di Kuta Utara dengan suasana tenang, dekat pura dan kafe pantai.', 'Gratis (parkir berbayar)', 'Pantai', 'Kuta Utara', 115.15159, -8.682204),
(41, 'Pantai Double Six', '', '', '', 'Pantai di antara Legian dan Seminyak yang dikenal dengan ombak bagus untuk selancar.', 'Gratis (parkir berbayar)', 'Pantai', 'Kuta', 115.161886, -8.697376),
(42, 'Galeri Zen1', '', '', '', 'Galeri seni dan karya kerajinan di Badung.', '', 'Budaya dan Sejarah', 'Kuta', 115.180356, -8.738523),
(43, 'Pintu Masuk Taman Rekreasi Nirmala Tirta', '', '', '', 'Taman rekreasi keluarga di Badung.', '', 'Rekreasi', 'Kuta Selatan', 115.155067, -8.816173),
(44, 'Pantai Batu Bolong', '', '', '', 'Pantai di Kuta Utara untuk berselancar dan menikmati matahari terbenam, dekat kawasan Canggu.', 'Gratis (parkir berbayar)', 'Pantai', 'Kuta Utara', 115.130144, -8.659527),
(45, 'Leka Art Space', '', '', '', 'Galeri seni dan karya kerajinan di Badung.', '', 'Budaya dan Sejarah', 'Kuta Selatan', 115.154676, -8.801487),
(46, 'Pemandangan Tebing Pantai', '', '', '', 'Titik pandang tebing dengan panorama laut lepas di Bukit Badung.', '', 'Pemandangan', 'Kuta Selatan', 115.10598, -8.809845);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `wisata`
--
ALTER TABLE `wisata`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wisata`
--
ALTER TABLE `wisata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
