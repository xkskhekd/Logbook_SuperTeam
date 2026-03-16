-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2025 at 06:42 PM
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
-- Database: `logbook_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_logbook`
--

CREATE TABLE `tb_logbook` (
  `IdLogbook` varchar(50) NOT NULL,
  `IdUsers` int(12) NOT NULL,
  `PeriodeLog` varchar(50) NOT NULL,
  `TanggalLog` varchar(50) NOT NULL,
  `JamLog` varchar(25) NOT NULL,
  `AktivLog` text NOT NULL,
  `HasilLog` text NOT NULL,
  `KendalaLog` text NOT NULL,
  `SolusiLog` text NOT NULL,
  `ParafLog` varchar(255) NOT NULL,
  `LastEdited` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_logbook`
--

INSERT INTO `tb_logbook` (`IdLogbook`, `IdUsers`, `PeriodeLog`, `TanggalLog`, `JamLog`, `AktivLog`, `HasilLog`, `KendalaLog`, `SolusiLog`, `ParafLog`, `LastEdited`) VALUES
('LOG27020250414-001', 270900113, 'Minggu ke-9', '2025-04-14', '09:00 - 16:00', 'koko', 'melon', 'kocak', 'blok', '', '2025-04-14 02:47:35'),
('LOG27020250415-002', 270900113, 'Minggu ke-9', '2025-04-15', '09:00 - 16:00', 'fddfabdbsdf', 'gfdgdsfgrdga', 'fdgdafgadgfad', 'gadfgadgdfgfdagad', '', '2025-04-14 02:47:35'),
('LOG27020250416-003', 270900113, 'Minggu ke-9', '2025-04-16', '09:00 - 12:00', 'dfasgafgfsaa', 'gafdgdfgdag', 'dsdhdf', 'kgjlkgiluilguil8u', '', '2025-04-14 02:47:35'),
('LOG27020250417-004', 270900113, 'Minggu ke-9', '2025-04-17', '14:00 - 16:00', 'gjmhdsyns', 'sryth', 'shtdhsrth', 'sjtghv', '', '2025-04-14 02:47:35'),
('LOG27020250418-005', 270900113, 'Minggu ke-9', '2025-04-18', '09:00 - 16:00', 'hsnfsns', 'gdjgydjdgjdgujyt', 'esfewfa', 'adfadgadrg', '', '2025-04-14 02:47:35'),
('LOG70320250407-001', 70320701, 'Minggu ke-8', '2025-04-07', '09:00 - 16:00', 'adfgadfgadfg', 'fdfdadag', 'fadafdagadg', 'dfhhfdfgardgafdg', '', '2025-04-08 23:52:53'),
('LOG70320250408-002', 70320701, 'Minggu ke-8', '2025-04-08', '09:00 - 12:00', 'afhafdgfdg', 'fdgdafgdfa', 'grgfadgadg', 'dafhdhdfgd', '', '2025-04-08 23:52:54'),
('LOG70320250409-003', 70320701, 'Minggu ke-8', '2025-04-09', '09:00 - 16:00', 'fdaafdhg', 'hghfgshfghs', 'dsregtrgsdf', 'gsfgadfgfdga', '', '2025-04-08 23:52:54'),
('LOG70320250410-004', 70320701, 'Minggu ke-8', '2025-04-10', '09:00 - 16:00', 'thsgfsf', 'dfsdsghh', 'dhtfhfgardgr', 'gaghrsh', '', '2025-04-08 23:52:54'),
('LOG70320250411-005', 70320701, 'Minggu ke-8', '2025-04-11', '09:00 - 16:00', 'adgd', 'sghshgshs', 'hshjdtyjssgf', 'gsrgarthrsth', '', '2025-04-08 23:52:54'),
('LOG80620250407-001', 80601613, 'Minggu ke-8', '2025-04-07', '09:00 - 16:00', 'rjsjfyjtydjfgjdje', 'gdjgydjdgjdgujyt', 'teyjeyjetyjtyej', 'jetyjetyjtyjetyjtyj', '', '2025-04-11 07:25:05'),
('LOG80620250408-002', 80601613, 'Minggu ke-8', '2025-04-08', '09:00 - 16:00', 'jydyjfhssh', 'sfghstrthths', 'gsfhstthstrh', 'gsfhsfhsrjtj', '', '2025-04-11 07:25:05'),
('LOG80620250409-003', 80601613, 'Minggu ke-8', '2025-04-09', '09:00 - 16:00', 'hfdjjdfhjs', 'dhtrjhdjsf', 'jsrhsfghf', 'ghdjdhjghdjfdjye', '', '2025-04-11 07:25:05'),
('LOG80620250414-001', 80601613, 'Minggu ke-9', '2025-04-14', '14:00 - 16:00', 'bhyujju', '', 'jh mjjnu', 'junju', '', '2025-04-14 03:37:07');

-- --------------------------------------------------------

--
-- Table structure for table `tb_users`
--

CREATE TABLE `tb_users` (
  `IdUsers` int(15) NOT NULL,
  `UsernameUsers` varchar(50) NOT NULL,
  `PassUsers` varchar(255) NOT NULL,
  `NameUsers` varchar(255) NOT NULL,
  `NIMUsers` int(11) NOT NULL,
  `ProStuUsers` varchar(50) NOT NULL,
  `DivUsers` varchar(25) NOT NULL,
  `RoleUsers` enum('user','admin','guest') NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `PictureUsers` varchar(255) NOT NULL DEFAULT 'default.svg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_users`
--

INSERT INTO `tb_users` (`IdUsers`, `UsernameUsers`, `PassUsers`, `NameUsers`, `NIMUsers`, `ProStuUsers`, `DivUsers`, `RoleUsers`, `CreatedAt`, `PictureUsers`) VALUES
(4606819, 'sp', '$2y$10$e66H.0RAAdNQMaijvCmv7eYgbDyp.M83L5ulmb12uSxQLKVH2zFU.', 'superteam', 8, 'UPT BKK', 'Programmer', 'user', '2025-04-23 08:05:09', 'default.svg'),
(10601606, 'xkskhekd', '$2y$10$K5ZgJUgYz.5oiv8re/u5re3JPiOWNVIpS1o0y8qxMl44OUYdWQGAm', 'Fathi Annaqi', 220150016, 'Teknik Elektro', 'Programmer', 'admin', '2025-04-01 02:17:43', 'default.svg'),
(20410208, 'kenzao', '$2y$10$gRqDDqH6hHNp4u61G1xTyeZaeegloD4/TA/XPPuAu8QDls7z7cPIe', 'Hanifah Nadiyah', 220130102, 'Teknik Industri', 'Kearsipan', 'admin', '2025-04-07 21:36:24', 'default.svg'),
(30407804, 'buwaketu', '$2y$10$8.eeX8wZ2.ut98FOd.ivNuGhEsuEJEd9Mz9v3pN7Y5YHlBKf.zQci', 'Desi Periati', 220210078, 'Administrasi Publik', 'Kearsipan', 'admin', '2025-04-07 21:43:59', 'default.svg'),
(70320701, 'kubo', '$2y$10$K5ZgJUgYz.5oiv8re/u5re3JPiOWNVIpS1o0y8qxMl44OUYdWQGAm', 'Adrikul Muna', 220410207, 'Manajemen', 'Event Organizer', 'user', '2025-04-01 02:17:43', 'profile_kubo.jpg'),
(80601613, 'naqi', '$2y$10$4zq7tA2viY8jlQq4o6NSpuVvQm6503COMBzKYmGOo1KyGIcPROdAq', 'Fathi Annaqi', 220150016, 'Teknik Elektro', 'Programmer', 'user', '2025-04-07 21:50:18', 'profile_naqi.png'),
(90106021, 'ulfia', '$2y$10$po98RRNAxxim51QOaGB55uCeNpgagb7kgwBV8m.9dficvorM1UTy.', 'Ulfiaturrizki', 220210060, 'Administrasi Publik', 'Bendahara', 'user', '2025-04-08 00:26:56', 'default.svg'),
(100208026, 'akmalia', '$2y$10$S1VOwNCpYEq.WMbxky/XTejL/Rcj1Un0/Hyg7kJmLmW8qJGDwa.wm', 'Zahratul Akmalia', 220410080, 'Manajemen', 'Branding', 'user', '2025-04-08 00:27:35', 'default.svg'),
(110317504, 'dwi', '$2y$10$KVzbdDhojhgnOR1nByuYn.HvbdpfYR3Far.7P5FJCF.MNoPFbovfe', 'Dwinda Malika Zuhra', 220310175, 'Agroeteknologi', 'Event Organizer', 'user', '2025-04-08 00:28:22', 'default.svg'),
(120304912, 'luthfi', '$2y$10$Z3eMLYjvnZ1x/pL/4.Zj..tdvcZOqtUX0X10SsN0xIO7JYP/niYSi', 'Luthfiyani', 220130049, 'Teknik Industri', 'Event Organizer', 'user', '2025-04-08 00:29:15', 'default.svg'),
(130305119, 'wanda', '$2y$10$Dz3RveFIFY0H2CY1NORuOO/./nZMIraulrbuxMcVc96mRdi5utAOO', 'Setia Wanda', 230130051, 'Teknik Industri', 'Event Organizer', 'user', '2025-04-08 00:30:06', 'default.svg'),
(140306919, 'sophie', '$2y$10$EkHvTnlqvWrxJo2rtENG7OZeCSqys3HwfTJG2gNFLlVbYTY2Gl6qm', 'Sofhia Nabila', 230140069, 'Teknik Kimia', 'Event Organizer', 'user', '2025-04-08 00:30:52', 'default.svg'),
(150318704, 'dapa', '$2y$10$oJ4bXm2HizkqJC56GfF.g.VMZbnK1FUTOCkQUwLO/rlDQwnYz3xnK', 'Daffa M Pamungkas Pulungan', 230130187, 'Teknik Industri', 'Event Organizer', 'user', '2025-04-08 00:31:32', 'default.svg'),
(160410208, 'hanipah', '$2y$10$PJtdlhrky2kxqISKSnaMBO5ZgbWqtf30vQFQvPWGm3Su8TJaVX9rm', 'Hanifah Nadiyah', 220130102, 'Teknik Industri', 'Kearsipan', 'user', '2025-04-08 00:32:17', 'default.svg'),
(170506614, 'amelia', '$2y$10$qr3LqpwBFxCpFkupwo0s0.FngVP8W.RynSfJ0nb/./5/1XhmEitDi', 'Nazwa Nadira Amelia', 220130066, 'Teknik Industri', 'Marketing', 'user', '2025-04-08 00:32:59', 'default.svg'),
(180500309, 'ika', '$2y$10$8ADLQxwRX/yHbZx5VXdRtuTeySu14vCV2LnQ/Fj3hTrnKJnBWM1m6', 'Ika Ayu Meilani', 230710003, 'Pendidikan Matematika', 'Marketing', 'user', '2025-04-08 00:33:53', 'default.svg'),
(190619511, 'kepin', '$2y$10$oCXkryYmMB4TtpUJUZlKWuety/fwqP4.RBhfnHZEN8UW1NQtkuCTC', 'Kelvin Alfarezi', 230170195, 'Teknik Infomatika', 'Programmer', 'user', '2025-04-08 00:34:45', 'default.svg'),
(200616901, 'padil', '$2y$10$ny3TEuPvwZFV5BPGt6.GuuxKB5UoaCi2VC861B4V3EY.eFbz3pyCS', 'Ahmad Fadhil Herlambang', 230170169, 'Teknik Informatika', 'Programmer', 'user', '2025-04-08 00:35:16', 'default.svg'),
(210702918, 'rian', '$2y$10$jgseedRAIBIxa31ugTzq4OxYgxsY5JMTjn5l2WL7k8N/X2cehff7C', 'Rian Fahlevi', 220130029, 'Teknik Industri', 'Sekretaris', 'user', '2025-04-08 00:35:47', 'default.svg'),
(220721019, 'nabila', '$2y$10$VZgsDJUw5Cf.JlomWYyEGuXbrmDLXMKGxca0Z4QL4T/ujnEqqqa7u', 'Siti Nabila', 220410210, 'Manajemen', 'Sekretaris', 'user', '2025-04-08 00:36:48', 'default.svg'),
(230801020, 'tia', '$2y$10$X6clIQoN9Ie59hNW7Nc43.6lWdexq6jlNxfz8Yf6ddR4e3gXHhXcO', 'Tia Saqila', 220200010, 'Teknik Logistik', 'Social Media Officer', 'user', '2025-04-08 00:50:50', 'default.svg'),
(240813510, 'jihan', '$2y$10$QvQVUlvfkmjq6FnC6o2FIuuhEN//giKgE/.4BdanMhBbO4192zUnC', 'Jihan Sabrina Saragih', 230130135, 'Teknik Industri', 'Social Media Officer', 'user', '2025-04-08 00:51:42', 'default.svg'),
(250801712, 'lailal', '$2y$10$zob5rjjh1buJFQvaCRvkTeUUFLugkXV8hESI2sQBWVD4Afr3QRTXW', 'Lailal Fakhrah', 220210017, 'Administrasi Publik', 'Social Media Officer', 'user', '2025-04-08 00:52:09', 'default.svg'),
(260821601, 'nuranjani', '$2y$10$J4ZuMbMQJvEg16PgOJ1xY.jRDffzZivkpFYN8tqir44Fap2.R7EvO', 'Amelia Nuranjani', 220420216, 'Akuntansi', 'Social Media Officer', 'user', '2025-04-08 00:52:46', 'default.svg'),
(270900113, 'munir', '$2y$10$4z6wK/zlflxe4qLKadhyl.dPyQD2MEtmMSoSK5dPjjE4oSfswmWV.', 'Murni Ulandari Samosir', 230710001, 'Pendidikan Matematika', 'Tracer Study', 'user', '2025-04-08 00:53:20', 'profile_munir.jpg'),
(280111614, 'putri', '$2y$10$YcSM2bJv4Zyyoy3FHvAuZ.ySv1F7Akcgq32Xu67nR8EPdSJiuhDN6', 'Najwa Putri', 220180116, 'Sistem Informasi', 'Bendahara', 'user', '2025-04-08 00:55:38', 'default.svg'),
(300200525, 'yudha', '$2y$10$nTXp5WSLNBokc4np2v/YUe2tWG6MaH0yw4OZPWtVWQWMRSSFW.fDa', 'Yudha Fahri', 220150005, 'Teknik Elektro', 'Branding', 'user', '2025-04-23 04:37:21', 'default.svg'),
(300610801, 'ahmed', '$2y$10$dzzMu/4kMQTUMrBqNd8f3uWVkaXjpbt/.8dFPZ9tHWJiULt8IUkmS', 'ahmad alfarisyi', 220180108, 'Sistem Informasi', 'Programmer', 'user', '2025-04-23 03:07:49', 'profile_ahmed.jpg'),
(310204608, 'hilyati', '$2y$10$aVz5bJhWTH6nV4nneBmgw.tq6WAerRXNcERg0lp/aCXbqNUmp4pHG', 'Hilyati Nasution', 220130046, 'Teknik Industri', 'Branding', 'user', '2025-04-23 04:39:08', 'default.svg'),
(320307604, 'devi', '$2y$10$F1oXT1gMv9L8hYASoWtW2.RdeCm3zudgUUVUBiwPeSG2n.jj0bgMi', 'Devi Aprilia', 220410076, 'Manajemen', 'Event Organizer', 'user', '2025-04-23 04:39:44', 'default.svg'),
(330310909, 'indah', '$2y$10$EcZ/DUSEV0J99QB7jXL2qec2djxvcyFpGd4hn5iWWzRywCUjbW5Di', 'Indah Agustina Sari', 220130109, 'Teknik Industri', 'Event Organizer', 'user', '2025-04-23 04:41:28', 'default.svg'),
(330314614, 'nanda', '$2y$10$lSxMhBlRSMslVz5DocchzO4Tqa0ZGbob0p8/4/bxxlXmGi1QHxU92', 'Nanda Prayoga', 230130146, 'Teknik Industri', 'Event Organizer', 'user', '2025-04-23 04:53:29', 'default.svg'),
(340300814, 'sakillah', '$2y$10$Ly1O2KWcMvwAGPU0.Okyj.zNF2.UlV1kj2d4MG0PRnL3t2sunfclm', 'Najwa Sakillah Parmanta', 220130008, 'Teknik Industri', 'Event Organizer', 'user', '2025-04-23 04:42:37', 'default.svg'),
(340407804, 'desi', '$2y$10$YBBi.mHskNE3j3ZhzfSA6O2K2UBUF16u1x1Ll5ogGFyxPe8lSFYzO', 'Desi Periati', 220210078, 'Administrasi Publik', 'Kearsipan', 'user', '2025-04-23 04:53:59', 'default.svg'),
(350319616, 'perdi', '$2y$10$IleJ.g6jV.2FJ2vnvdgJfOj0F2yBDpqhQkCOVt7FQmczgSWkGBcw6', 'Perdi Harapan Silalahi', 230510196, 'Hukum', 'Event Organizer', 'user', '2025-04-23 04:43:14', 'default.svg'),
(350506409, 'ikel', '$2y$10$fYambQCcQp14TEUQKRGiBeTQ7Ug5wkAoWcOHxVNEqqqLRErs3aHHy', 'Ikel Fahrizi', 220320064, 'Agribisnis', 'Marketing', 'user', '2025-04-23 04:55:01', 'default.svg'),
(360500519, 'wahyuni', '$2y$10$0ZAtB375rHINzUHwEvgf0.JBzapDLY343/kdbSBUuw81xSI7gfIRW', 'Sri Wahyuni', 220320005, 'Agribisnis', 'Marketing', 'user', '2025-04-23 04:55:58', 'default.svg'),
(370508801, 'aurel', '$2y$10$dicltdEIAyYNk/ryHfeHe.xI3zC.V7.7G12D0wI25EW6i16/LebiK', 'Aurelya Pradivta', 220210088, 'Administrasi Publik', 'Marketing', 'user', '2025-04-23 04:56:59', 'default.svg'),
(380518325, 'yesi', '$2y$10$HZ.qe9RjLbKXUMDtWq/jfOqnp7jdOB8jH4EESFq28y6ZygZ.g/Lye', 'Yessi Safitri', 220410183, 'Manajemen', 'Marketing', 'user', '2025-04-23 04:58:28', 'default.svg'),
(390611420, 'landa', '$2y$10$f99rTFOnHfG9LKe01gYJT.BFQZ81m8ESDx1YNTKUbCjh1EGDR99QC', 'Tri Mayluddin Villanda', 230170114, 'Teknik Infomatika', 'Programmer', 'user', '2025-04-23 04:58:57', 'default.svg'),
(400704723, 'wulan', '$2y$10$AZ05n545dxPjP50.XPU7yeLFPZ8q7bFmIK5THrF.iIp3rl07J8ECi', 'Wulan Suci Ramadhan', 220130047, 'Teknik Industri', 'Sekretaris', 'user', '2025-04-23 04:59:29', 'default.svg'),
(410809414, 'ramatul', '$2y$10$4LNoGa5ySLhVR4voNvf2Be74eL1GdoSm1mWFgqkNOwuICTHSgW8/q', 'Nabilati Ramatul', 220210094, 'Administrasi publik', 'Social Media Officer', 'user', '2025-04-23 05:00:44', 'default.svg'),
(420813414, 'nadila', '$2y$10$kWA/6hrz3cyA6kXdZTTDfe52d9JIl4IlQ02.6uc6um7Z9wnG/8BSK', 'Nadila Humaira Br Sembiring', 230170134, 'Teknik informatika', 'Social Media Officer', 'user', '2025-04-23 07:40:42', 'default.svg'),
(430802714, 'nayla', '$2y$10$an2cl4xz38Sv9a88PmCSsOydVpyiFwpwDYQrMMqqYXSXgZtpDyeEK', 'Nayla Fathiya', 220130027, 'Teknik Industri', 'Social Media Officer', 'user', '2025-04-23 07:41:34', 'default.svg'),
(440822208, 'halilah', '$2y$10$h1wCHgNm.jabkiouGAMZ7uxMpqYVX3xJLxKVVf4H9tJERq14TjbTa', 'Halilah Shafa', 230210222, 'Administrasi Publik', 'Social Media Officer', 'user', '2025-04-23 07:42:24', 'default.svg'),
(450903301, 'anggi', '$2y$10$u2TdHjBDs9OoEDXjRxVZmeWIzgRid72Ki/4wxJ5puofDUSSTRQJju', 'Anggi Dwi Mentari Matondang', 220180033, 'Sistem Informasi', 'Tracer Study', 'user', '2025-04-23 07:43:37', 'default.svg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_logbook`
--
ALTER TABLE `tb_logbook`
  ADD PRIMARY KEY (`IdLogbook`),
  ADD KEY `fk_logbook_user` (`IdUsers`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`IdUsers`),
  ADD UNIQUE KEY `UsernameUsers` (`UsernameUsers`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_logbook`
--
ALTER TABLE `tb_logbook`
  ADD CONSTRAINT `fk_logbook_user` FOREIGN KEY (`IdUsers`) REFERENCES `tb_users` (`IdUsers`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
