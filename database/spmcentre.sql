-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 24, 2026 at 06:59 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spmcentre`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `full_name`, `email`, `password`) VALUES
(1, 'admin', 'admin', 'admin@gmail.com', '$2y$10$nbXXFIeomWUrTRnlpv7Y4OGBYX8om6vfsrzsHGyYYNk/eirGQz1fi');

-- --------------------------------------------------------

--
-- Table structure for table `material`
--

DROP TABLE IF EXISTS `material`;
CREATE TABLE `material` (
  `material_id` int(11) NOT NULL,
  `material_title` varchar(255) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `state_id` int(11) DEFAULT NULL,
  `paper_type` varchar(100) NOT NULL,
  `paper_number` int(11) DEFAULT NULL,
  `year` year(4) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size_kb` decimal(10,2) DEFAULT NULL,
  `scheme_file_name` varchar(255) DEFAULT NULL,
  `scheme_file_path` varchar(500) DEFAULT NULL,
  `has_scheme` tinyint(1) NOT NULL DEFAULT 0,
  `uploaded_by` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(30) NOT NULL,
  `download_count` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `material`
--

INSERT INTO `material` (`material_id`, `material_title`, `subject_id`, `state_id`, `paper_type`, `paper_number`, `year`, `file_name`, `file_path`, `file_size_kb`, `scheme_file_name`, `scheme_file_path`, `has_scheme`, `uploaded_by`, `uploaded_at`, `status`, `download_count`) VALUES
(1, 'SPM 2025 Perak Bahasa Melayu ---- Kertas 1', 1, 5, 'Kertas 1', NULL, '2025', 'question_b9b3253e37ec5318f09872219e419d15.pdf', 'uploads/materials/question_b9b3253e37ec5318f09872219e419d15.pdf', NULL, '0', 'uploads/materials/scheme_8d5bef949d583421f3fc2ebe98ded6ec.pdf', 1, 1, '2026-12-23 14:51:01', '0', 0),
(2, '2025 Selangor Bahasa Melayu ----- Kertas 1', 1, 3, 'Kertas 1', NULL, '2025', 'question_93888778b392919cc8cb3e193fe16568.pdf', 'uploads/materials/question_93888778b392919cc8cb3e193fe16568.pdf', NULL, '0', 'uploads/materials/scheme_6260f41480bf93d4c03c8d8be2690d27.pdf', 1, 1, '2026-12-23 14:57:44', '0', 0),
(3, '2025 YIK Bahasa Melayu ---- Kertas 1', 1, NULL, 'Kertas 1', NULL, '2025', 'question_29a43ebf48234bc363e48efd9367b450.pdf', 'uploads/materials/question_29a43ebf48234bc363e48efd9367b450.pdf', NULL, '0', 'uploads/materials/scheme_2c3182fce83a940bf55af5a302bd8fb3.pdf', 1, 1, '2026-12-23 15:06:26', '0', 0),
(4, '2025 Melaka Bahasa Melayu ---- Kertas 1', 1, 2, 'Kertas 1', NULL, '2025', 'question_d3ecea6028a2a6dafa3aa02aece5d3f8.pdf', 'uploads/materials/question_d3ecea6028a2a6dafa3aa02aece5d3f8.pdf', NULL, '0', 'uploads/materials/scheme_d1d387f88fbb82df68553c38fea519a8.pdf', 1, 1, '2026-12-23 15:07:48', '0', 0),
(5, '2025 Johor Bahasa Melayu ---- Kertas 1', 1, 1, 'Kertas 1', NULL, '2025', 'question_70960f16ea03689b66f160a02e7e6458.pdf', 'uploads/materials/question_70960f16ea03689b66f160a02e7e6458.pdf', NULL, '0', 'uploads/materials/scheme_d0b8ef594f70d2102a3a3d23c2760127.pdf', 1, 1, '2026-12-23 15:14:04', '0', 0),
(6, '2025 SBP Bahasa Melayu ---- Kertas 1', 1, 4, 'Kertas 1', NULL, '2025', 'question_d645c1da0a1c423805232a8f844e7dc2.pdf', 'uploads/materials/question_d645c1da0a1c423805232a8f844e7dc2.pdf', NULL, '0', 'uploads/materials/scheme_b4fd93e71091be80ccb304c89717140d.pdf', 1, 1, '2026-12-23 15:18:06', '0', 0),
(7, '2025 Johor Bahasa Melayu ---- Kertas 2', 1, 1, 'Kertas 2', NULL, '2025', 'question_1a3ab1e1dcf56e07b5863e5c344ee279.pdf', 'uploads/materials/question_1a3ab1e1dcf56e07b5863e5c344ee279.pdf', NULL, '0', 'uploads/materials/scheme_3cdf4ad9ca719618be30de9d7ab78ac4.pdf', 1, 1, '2026-12-23 15:25:03', '0', 0),
(8, '2025 Melaka Bahasa Melayu ---- Kertas 2', 1, 2, 'Kertas 2', NULL, '2025', 'question_1f29f235039f68c2a40fafc5653a88be.pdf', 'uploads/materials/question_1f29f235039f68c2a40fafc5653a88be.pdf', NULL, '0', 'uploads/materials/scheme_0f81c24362243cd67ba95b54acf735ff.pdf', 1, 1, '2026-12-23 15:26:00', '0', 0),
(9, '2025 YIK Bahasa Melayu ---- Kertas 2', 1, 6, 'Kertas 2', NULL, '2025', 'question_6ab6af0c3b3e9d81beead1833bf8329a.pdf', 'uploads/materials/question_6ab6af0c3b3e9d81beead1833bf8329a.pdf', NULL, '0', 'uploads/materials/scheme_847badb745a39c78ec3334664a3538d4.pdf', 1, 1, '2026-12-23 15:27:24', '0', 0),
(10, '2025 Perak Bahasa Melayu ---- Kertas 2', 1, 5, 'Kertas 2', NULL, '2025', 'question_7637ea593bde1e4c7712f63d4652cb13.pdf', 'uploads/materials/question_7637ea593bde1e4c7712f63d4652cb13.pdf', NULL, '0', 'uploads/materials/scheme_272e50f9cf59136737469a85aa942667.pdf', 1, 1, '2026-12-23 15:34:22', '0', 0),
(11, '2025 SBP Bahasa Melayu ---- Kertas 2', 1, 4, 'Kertas 2', NULL, '2025', 'question_893ee7e6c670c279cf023bb4f9c7b464.pdf', 'uploads/materials/question_893ee7e6c670c279cf023bb4f9c7b464.pdf', NULL, '0', 'uploads/materials/scheme_2f4c32d94b1aec5d98b19196e48c3b95.pdf', 1, 1, '2026-12-23 15:36:39', '0', 0),
(12, '2025 Selangor Bahasa Melayu ---- Kertas 2', 1, 3, 'Kertas 2', NULL, '2025', 'question_7e6a8e31ad8a04193ef23c29273ca75a.pdf', 'uploads/materials/question_7e6a8e31ad8a04193ef23c29273ca75a.pdf', NULL, '0', 'uploads/materials/scheme_044d157b06dbac2c9001de0e70ad8b57.pdf', 1, 1, '2026-12-23 15:39:45', '0', 0),
(13, '2025 Negeri Sembilan Bahasa Melayu --- Kertas 1', 1, 7, 'Kertas 1', NULL, '2025', 'question_a6dd7e1c67ad9deb6bbcf1ae62a8fd27.pdf', 'uploads/materials/question_a6dd7e1c67ad9deb6bbcf1ae62a8fd27.pdf', NULL, '0', 'uploads/materials/scheme_e9e50bc4b84f7d01f47f2aeb678ca854.pdf', 1, 1, '2026-12-23 15:43:11', '0', 0),
(14, '2025 Negeri Sembilan Bahasa Melayu --- Kertas 2', 1, 7, 'Kertas 2', NULL, '2025', 'question_d9c00f96828340b5973812de1cfeb6e6.pdf', 'uploads/materials/question_d9c00f96828340b5973812de1cfeb6e6.pdf', NULL, '0', 'uploads/materials/scheme_b1cea156676af88e83fb5bb58df9ce2b.pdf', 1, 1, '2026-12-23 15:44:14', '0', 0),
(15, '2025 Pahang Bahasa Melayu ---- Kertas 1', 1, 8, 'Kertas 1', NULL, '2025', 'question_2f94d6f4cef70f874a7534b7bc34a309.pdf', 'uploads/materials/question_2f94d6f4cef70f874a7534b7bc34a309.pdf', NULL, '0', 'uploads/materials/scheme_4a9278b508143a2a8965a7c31b4e64e4.pdf', 1, 1, '2026-12-23 15:45:11', '0', 0),
(16, '2025 Negeri Sembilan Bahasa Melayu --- Kertas 2', 1, 8, 'Kertas 2', NULL, '2025', 'question_0a0bd7255f72e5d41ba536f4f19b0f32.pdf', 'uploads/materials/question_0a0bd7255f72e5d41ba536f4f19b0f32.pdf', NULL, '0', 'uploads/materials/scheme_35d450d5ea94e3d5b84d5beaf464e7d0.pdf', 1, 1, '2026-12-23 15:46:10', '0', 0),
(17, '2025 Kedah Bahasa Melayu ---- Kertas 1', 1, 9, 'Kertas 2', NULL, '2025', 'question_0aab0577766bde4d0f7c63dc29a9499c.pdf', 'uploads/materials/question_0aab0577766bde4d0f7c63dc29a9499c.pdf', NULL, '0', 'uploads/materials/scheme_97567c016ed1514c457427c09b072b4a.pdf', 1, 1, '2026-12-23 15:47:25', '0', 0),
(18, '2025 Kedah Bahasa Melayu ---- Kertas 2', 1, 9, 'Kertas 2', NULL, '2025', 'question_dc0adf4a08b1ad5c23303ed5e28cebbc.pdf', 'uploads/materials/question_dc0adf4a08b1ad5c23303ed5e28cebbc.pdf', NULL, '0', 'uploads/materials/scheme_9504a7044e46f1794708988ade092d31.pdf', 1, 1, '2026-12-23 15:48:35', '0', 0),
(19, '2025 Terengganu Bahasa Melayu ---- Kertas 1', 1, 10, 'Kertas 1', NULL, '2025', 'question_95a9ccdc7e33813d8322b3fda2b6f747.pdf', 'uploads/materials/question_95a9ccdc7e33813d8322b3fda2b6f747.pdf', NULL, '0', 'uploads/materials/scheme_6a043d8c9ed12a13fbb658e68b87bfcb.pdf', 1, 1, '2026-12-23 15:49:37', '0', 0),
(20, '2025 Terengganu Bahasa Melayu ---- Kertas 2', 1, 10, 'Kertas 2', NULL, '2025', 'question_364d21768389039dc16a351b498f8dce.pdf', 'uploads/materials/question_364d21768389039dc16a351b498f8dce.pdf', NULL, '0', 'uploads/materials/scheme_af381f24440b7b7e3bb146606c868165.pdf', 1, 1, '2026-12-23 15:51:05', '0', 0),
(21, '2025 Kelantan Bahasa Melayu ---- Kertas 1', 1, 11, 'Kertas 1', NULL, '2025', 'question_215c0230f31dffcb380f7030b2f0a504.pdf', 'uploads/materials/question_215c0230f31dffcb380f7030b2f0a504.pdf', NULL, '0', 'uploads/materials/scheme_58f2f88027730a6487fa4866cd67a13a.pdf', 1, 1, '2026-12-23 16:01:29', '0', 0),
(22, '2025 Pulau Pinang Bahasa Melayu --- Kertas 1', 1, 12, 'Kertas 1', NULL, '2025', 'question_9355801abc34d25a5a3382663374b54e.pdf', 'uploads/materials/question_9355801abc34d25a5a3382663374b54e.pdf', NULL, '0', 'uploads/materials/scheme_6614bf457ec9cf3451cb7313004e2d27.pdf', 1, 1, '2026-12-23 16:06:36', '0', 0),
(23, '2025 Pulau Pinang Bahasa Melayu --- Kertas 2', 1, 12, 'Kertas 2', NULL, '2025', 'question_4dc006ce9e9f6b49b04b0629901f13dd.pdf', 'uploads/materials/question_4dc006ce9e9f6b49b04b0629901f13dd.pdf', NULL, '0', 'uploads/materials/scheme_442473c3327cbeb40a8c881b47014620.pdf', 1, 1, '2026-12-23 16:07:33', '0', 0),
(24, '2025 Perlis Bahasa Melayu --- Kertas 1', 1, 13, 'Kertas 1', NULL, '2025', 'question_0c7656a33b2630021d674a6453b06706.pdf', 'uploads/materials/question_0c7656a33b2630021d674a6453b06706.pdf', NULL, '0', 'uploads/materials/scheme_02e0a463486efef7b0c2f26334468fa4.pdf', 1, 1, '2026-12-23 16:10:21', '0', 0),
(25, '2025 Perlis Bahasa Melayu --- Kertas 2', 1, 13, 'Kertas 2', NULL, '2025', 'question_6b9f96e37be65cff5bdeecd890b519c8.pdf', 'uploads/materials/question_6b9f96e37be65cff5bdeecd890b519c8.pdf', NULL, '0', 'uploads/materials/scheme_198a8fdb0dc6ba5a9e47a0bbe67b808f.pdf', 1, 1, '2026-12-23 16:11:42', '0', 0),
(26, '2025 Sabah Bahasa Melayu --- Kertas 1', 1, 14, 'Kertas 1', NULL, '2025', 'question_6d405e11e9b8e8f2bae50b32249c0b14.pdf', 'uploads/materials/question_6d405e11e9b8e8f2bae50b32249c0b14.pdf', NULL, '0', 'uploads/materials/scheme_c00800ad0564bcfaec1bce239fcb2747.pdf', 1, 1, '2026-12-23 16:14:33', '0', 0),
(27, '2025 Sabah Bahasa Melayu --- Kertas 2', 1, 14, 'Kertas 2', NULL, '2025', 'question_e095d154852621a33ee1c93bf503d0d0.pdf', 'uploads/materials/question_e095d154852621a33ee1c93bf503d0d0.pdf', NULL, '0', 'uploads/materials/scheme_e5a23473461605ba1c183a7929d6f0c8.pdf', 1, 1, '2026-12-23 16:15:40', '0', 0),
(28, '2025 Sarawak Bahasa Melayu --- Kertas 1', 1, 15, 'Kertas 2', NULL, '2025', 'question_eb1d50e5ea184b8489f48c424088a621.pdf', 'uploads/materials/question_eb1d50e5ea184b8489f48c424088a621.pdf', NULL, '0', 'uploads/materials/scheme_048571eb12407936996d0c060c6d4465.pdf', 1, 1, '2026-12-23 16:16:57', '0', 0),
(29, '2025 Sarawak Bahasa Melayu --- Kertas 2', 1, 15, 'Kertas 2', NULL, '2025', 'question_0476ee6764070774afbf9fff3aeeec80.pdf', 'uploads/materials/question_0476ee6764070774afbf9fff3aeeec80.pdf', NULL, '0', 'uploads/materials/scheme_c6403404d0b32734c3b873cfa81c3204.pdf', 1, 1, '2026-12-23 16:18:19', '0', 0),
(30, '2025 Kuala Lumpur Bahasa Melayu --- Kertas 1', 1, 16, 'Kertas 1', NULL, '2025', 'question_5e3126df213887d4b7cd676d6d18814a.pdf', 'uploads/materials/question_5e3126df213887d4b7cd676d6d18814a.pdf', NULL, '0', 'uploads/materials/scheme_e3272b31e5357db8fc1e9933642b6ac8.pdf', 1, 1, '2026-12-23 16:23:06', '0', 0),
(31, '2024 Kuala Lumpur Bahasa Melayu --- Kertas 1', 1, 16, 'Kertas 1', NULL, '2024', 'question_c86def165b66a066ca7eb2df97262402.pdf', 'uploads/materials/question_c86def165b66a066ca7eb2df97262402.pdf', NULL, '0', 'uploads/materials/scheme_239cb12020868af23cf7d719cec40bad.pdf', 1, 1, '2026-12-23 16:27:29', '0', 0),
(32, '2024 Kuala Lumpur Bahasa Melayu --- Kertas 2', 1, 16, 'Kertas 2', NULL, '2024', 'question_08fe6dbc641bb962c3e48f2b20f2dd9d.pdf', 'uploads/materials/question_08fe6dbc641bb962c3e48f2b20f2dd9d.pdf', NULL, '0', 'uploads/materials/scheme_c2a3a76cd4194fef9ecfbd249bc3f6c8.pdf', 1, 1, '2026-12-23 16:28:37', '0', 0),
(33, '2025 MRSM Bahasa Melayu ---- Kertas 1', 1, 18, 'Kertas 1', NULL, '2025', 'question_62bf1eb4c78a4929cd33e96a86bc12df.pdf', 'uploads/materials/question_62bf1eb4c78a4929cd33e96a86bc12df.pdf', NULL, '0', 'uploads/materials/scheme_654bef1a9963640c1f70afe7bba6318b.pdf', 1, 1, '2026-12-23 16:32:59', '0', 0),
(34, '2025 MRSM Bahasa Melayu ---- Kertas 2', 1, 18, 'Kertas 2', NULL, '2025', 'question_1871214ea8480dcd81737c6a38f4cf17.pdf', 'uploads/materials/question_1871214ea8480dcd81737c6a38f4cf17.pdf', NULL, '0', 'uploads/materials/scheme_4ad564be8bd61943f73d2dd9ea26f3a1.pdf', 1, 1, '2026-12-23 16:33:48', '0', 0),
(35, '2024 MRSM Bahasa Melayu ---- Kertas 1', 1, 18, 'Kertas 1', NULL, '2024', 'question_7827ff82d6f41e51697b4f4882223551.pdf', 'uploads/materials/question_7827ff82d6f41e51697b4f4882223551.pdf', NULL, '0', 'uploads/materials/scheme_06aa7fc20f5bf79a1bc4df381b36d519.pdf', 1, 1, '2026-12-23 16:35:04', '0', 0),
(36, '2024 MRSM Bahasa Melayu ---- Kertas 2', 1, 18, 'Kertas 2', NULL, '2024', 'question_022bb7864ab299260cd48ea7eb529c64.pdf', 'uploads/materials/question_022bb7864ab299260cd48ea7eb529c64.pdf', NULL, '0', 'uploads/materials/scheme_7449a1adcab21f6fd0997565dade1f8b.pdf', 1, 1, '2026-12-23 16:36:03', '0', 0),
(37, '2024 Johor Bahasa Melayu ---- Kertas 1', 1, 1, 'Kertas 1', NULL, '2024', 'question_8f559380f39cb511c6dd682284278de9.pdf', 'uploads/materials/question_8f559380f39cb511c6dd682284278de9.pdf', NULL, '0', 'uploads/materials/scheme_91ed38b7669768d3eecf024a6870eb0e.pdf', 1, 1, '2026-12-23 16:37:14', '0', 0),
(38, '2024 Johor Bahasa Melayu ---- Kertas 2', 1, 1, 'Kertas 2', NULL, '2024', 'question_9d58e35746c73e46b842d2d21eaf613d.pdf', 'uploads/materials/question_9d58e35746c73e46b842d2d21eaf613d.pdf', NULL, '0', 'uploads/materials/scheme_32cebd707bbb6bf36b852327ea52bdb8.pdf', 1, 1, '2026-12-23 16:38:45', '0', 0),
(39, '2024 Kedah Bahasa Melayu ---- Kertas 1', 1, 9, 'Kertas 1', NULL, '2024', 'question_1ee88c401227d40f2884fcb395a643ce.pdf', 'uploads/materials/question_1ee88c401227d40f2884fcb395a643ce.pdf', NULL, '0', 'uploads/materials/scheme_efd7b23ee694bfd77b4e921752bff10d.pdf', 1, 1, '2026-12-23 16:46:38', '0', 0),
(40, '2024 Kedah Bahasa Melayu ---- Kertas 2', 1, 9, 'Kertas 2', NULL, '2024', 'question_47aadb8d7572d085d9e1e49b9cdcb8bb.pdf', 'uploads/materials/question_47aadb8d7572d085d9e1e49b9cdcb8bb.pdf', NULL, '0', 'uploads/materials/scheme_8870d0f54dd5e346097cbfbc02b153fd.pdf', 1, 1, '2026-12-23 16:48:42', '0', 0),
(41, '2024 Melaka Bahasa Melayu ---- Kertas 1', 1, 2, 'Kertas 1', NULL, '2025', 'question_700b7f73f20c43c4dd5cda094bd3a14a.pdf', 'uploads/materials/question_700b7f73f20c43c4dd5cda094bd3a14a.pdf', NULL, '0', 'uploads/materials/scheme_a993e2fd133387db8335a8ddd7c65b64.pdf', 1, 1, '2026-12-23 16:50:33', '0', 0),
(42, '2024 Melaka Bahasa Melayu ---- Kertas 2', 1, 2, 'Kertas 2', NULL, '2024', 'question_13c4dc21a784bc707fba3fe888b5586d.pdf', 'uploads/materials/question_13c4dc21a784bc707fba3fe888b5586d.pdf', NULL, '0', 'uploads/materials/scheme_53bfafc9dc129d05ea91e43402af43b5.pdf', 1, 1, '2026-12-23 16:51:40', '0', 0),
(43, '2024 Negeri Sembilan Bahasa Melayu --- Kertas 1', 1, 7, 'Kertas 1', NULL, '2024', 'question_773e9cb092ad3ce5a318ff7374db91f1.pdf', 'uploads/materials/question_773e9cb092ad3ce5a318ff7374db91f1.pdf', NULL, '0', 'uploads/materials/scheme_56a2bfc1994e0760231466154418161d.pdf', 1, 1, '2026-12-23 16:52:57', '0', 0),
(44, '2024 Negeri Sembilan Bahasa Melayu --- Kertas 2', 1, 7, 'Kertas 2', NULL, '2024', 'question_873c36f40377ce69b7f78823a595086c.pdf', 'uploads/materials/question_873c36f40377ce69b7f78823a595086c.pdf', NULL, '0', 'uploads/materials/scheme_0964e8c2a165f1f758e01a97a588e91a.pdf', 1, 1, '2026-12-23 16:53:51', '0', 0),
(45, '2025 Pahang Bahasa Melayu ---- Kertas 1', 1, 8, 'Kertas 1', NULL, '2024', 'question_caf5ad2048f47d3d13655d5de4276376.pdf', 'uploads/materials/question_caf5ad2048f47d3d13655d5de4276376.pdf', NULL, '0', 'uploads/materials/scheme_3d426e2b431ecae5b24382b4e926be2e.pdf', 1, 1, '2026-12-23 16:56:07', '0', 0),
(46, '2024 Pahang Bahasa Melayu ---- Kertas 2', 1, 8, 'Kertas 2', NULL, '2024', 'question_8326a67ae994342d5cf9836b2d42b12f.pdf', 'uploads/materials/question_8326a67ae994342d5cf9836b2d42b12f.pdf', NULL, '0', 'uploads/materials/scheme_634543906cb491f76aa66d3a6844d00c.pdf', 1, 1, '2026-12-23 16:57:38', '0', 0),
(47, '2024 Perak Bahasa Melayu ---- Kertas 1', 1, 5, 'Kertas 1', NULL, '2024', 'question_80927d0c1a6a781dbd09f63067661d95.pdf', 'uploads/materials/question_80927d0c1a6a781dbd09f63067661d95.pdf', NULL, '0', 'uploads/materials/scheme_adb8db91d41fa2ad367a2ce4aab728f4.pdf', 1, 1, '2026-12-23 17:00:26', '0', 0),
(48, '2024 Perak Bahasa Melayu ---- Kertas 2', 1, 5, 'Kertas 1', NULL, '2024', 'question_6924af085e1e4a8434e73fafe96a7c87.pdf', 'uploads/materials/question_6924af085e1e4a8434e73fafe96a7c87.pdf', NULL, '0', 'uploads/materials/scheme_f7b0e949d26bd98d33be9c89ab648daa.pdf', 1, 1, '2026-12-23 17:01:59', '0', 0),
(49, '2024 Perlis Bahasa Melayu --- Kertas 1', 1, 13, 'Kertas 1', NULL, '2024', 'question_64651a15a5930058cd20443cf473b912.pdf', 'uploads/materials/question_64651a15a5930058cd20443cf473b912.pdf', NULL, '0', 'uploads/materials/scheme_3001857841a16531726ba58f4ceaaa77.pdf', 1, 1, '2026-12-23 17:03:31', '0', 0),
(50, '2024 Perlis Bahasa Melayu --- Kertas 2', 1, 13, 'Kertas 2', NULL, '2024', 'question_a7552e0f4c840db7f5b6f9a86f8416b6.pdf', 'uploads/materials/question_a7552e0f4c840db7f5b6f9a86f8416b6.pdf', NULL, '0', 'uploads/materials/scheme_36648afb53555b1d9e3f02732a969347.pdf', 1, 1, '2026-12-23 17:05:35', '0', 0),
(51, '2024 Pulau Pinang Bahasa Melayu --- Kertas 1', 1, 12, 'Kertas 1', NULL, '2024', 'question_8962668cc8d13dae02ab78f479fff137.pdf', 'uploads/materials/question_8962668cc8d13dae02ab78f479fff137.pdf', NULL, '0', 'uploads/materials/scheme_e37a4c280ee97c45951c5d8e390129cc.pdf', 1, 1, '2026-12-23 17:07:10', '0', 0),
(52, '2024 Pulau Pinang Bahasa Melayu --- Kertas 2', 1, 12, 'Kertas 2', NULL, '2024', 'question_4892a639f7d1e589e9b83a479da7e2dd.pdf', 'uploads/materials/question_4892a639f7d1e589e9b83a479da7e2dd.pdf', NULL, '0', 'uploads/materials/scheme_c37347ffc7ab98b282d4cc8b808c4e16.pdf', 1, 1, '2026-12-23 17:08:13', '0', 0),
(53, '2024 Sabah Bahasa Melayu --- Kertas 1', 1, 14, 'Kertas 1', NULL, '2024', 'question_b0da5f2211703d232a02257ad944b03e.pdf', 'uploads/materials/question_b0da5f2211703d232a02257ad944b03e.pdf', NULL, '0', 'uploads/materials/scheme_8f8240e0c1e94dbad2191648528f80a8.pdf', 1, 1, '2026-12-23 17:10:42', '0', 0),
(54, '2024 Sabah Bahasa Melayu --- Kertas 2', 1, 14, 'Kertas 2', NULL, '2024', 'question_0f7cfa35ac8bc05708ac5286cbf0ca8d.pdf', 'uploads/materials/question_0f7cfa35ac8bc05708ac5286cbf0ca8d.pdf', NULL, '0', 'uploads/materials/scheme_757a232da5d7f4ae6bebe0c516bd052f.pdf', 1, 1, '2026-12-23 17:11:43', '0', 0),
(55, '2024 Sarawak Bahasa Melayu --- Kertas 1', 1, 14, 'Kertas 1', NULL, '2024', 'question_c2f735c48cb3272194e045aa21d4e40c.pdf', 'uploads/materials/question_c2f735c48cb3272194e045aa21d4e40c.pdf', NULL, '0', 'uploads/materials/scheme_11ad1631caadefafcd8e70fd8943fd12.pdf', 1, 1, '2026-12-23 17:12:52', '0', 0),
(56, '2024 Sarawak Bahasa Melayu --- Kertas 2', 1, 15, 'Kertas 2', NULL, '2024', 'question_3434e9aaa362d2d0b3a9bfac1b455918.pdf', 'uploads/materials/question_3434e9aaa362d2d0b3a9bfac1b455918.pdf', NULL, '0', 'uploads/materials/scheme_dbe820d7e7e48a3de58788df2fb4e9e9.pdf', 1, 1, '2026-12-23 17:13:57', '0', 0),
(57, '2024 Selangor Bahasa Melayu ----- Kertas 1', 1, 3, 'Kertas 1', NULL, '2024', 'question_84129134afabb6a768f10726fedbdbc7.pdf', 'uploads/materials/question_84129134afabb6a768f10726fedbdbc7.pdf', NULL, '0', 'uploads/materials/scheme_b9f26611f635f3a49ad2c286b80d6047.pdf', 1, 1, '2026-12-23 17:15:21', '0', 0),
(58, '2024 Selangor Bahasa Melayu ----- Kertas 2', 1, 3, 'Kertas 2', NULL, '2024', 'question_304830165d49cdb3b1c802fcc4947c33.pdf', 'uploads/materials/question_304830165d49cdb3b1c802fcc4947c33.pdf', NULL, '0', 'uploads/materials/scheme_684c15e83c95eea9647d4a47b5e92f33.pdf', 1, 1, '2026-12-23 17:16:28', '0', 0),
(59, '2024 Terengganu Bahasa Melayu ---- Kertas 1', 1, 10, 'Kertas 1', NULL, '2024', 'question_e707a8fe9ad86f47150a75b8102a83d1.pdf', 'uploads/materials/question_e707a8fe9ad86f47150a75b8102a83d1.pdf', NULL, '0', 'uploads/materials/scheme_83a16b6b2a53f11e665f977235ce7c87.pdf', 1, 1, '2026-12-23 17:18:29', '0', 0),
(60, '2024 Terengganu Bahasa Melayu ---- Kertas 2', 1, 10, 'Kertas 2', NULL, '2024', 'question_af74e6ee2ef527408870205945ae2eb8.pdf', 'uploads/materials/question_af74e6ee2ef527408870205945ae2eb8.pdf', NULL, '0', 'uploads/materials/scheme_f1644e60e1644f1796c4d54822eadb0b.pdf', 1, 1, '2026-12-23 17:19:28', '0', 0),
(61, '2024 Kelantan Bahasa Melayu ---- Kertas 1', 1, 11, 'Kertas 1', NULL, '2024', 'question_572f9e2d58bce1b480e7738ef61d1679.pdf', 'uploads/materials/question_572f9e2d58bce1b480e7738ef61d1679.pdf', NULL, '0', 'uploads/materials/scheme_4a012539557db2041cde499b02f4b896.pdf', 1, 1, '2026-12-23 17:21:06', '0', 0),
(62, '2024 Kelantan Bahasa Melayu ---- Kertas 2', 1, 11, 'Kertas 2', NULL, '2024', 'question_abb98bc01783924c6c40bdc4fa00b84d.pdf', 'uploads/materials/question_abb98bc01783924c6c40bdc4fa00b84d.pdf', NULL, NULL, NULL, 0, 1, '2026-12-23 17:21:57', '0', 0),
(63, '2025 Johor English ---- Paper 1', 2, 1, 'Kertas 1', NULL, '2025', 'question_b941f2c644a8679c29f569de48d56e5a.pdf', 'uploads/materials/question_b941f2c644a8679c29f569de48d56e5a.pdf', NULL, '0', 'uploads/materials/scheme_3b65b934ceb16b0a51062bdc550be046.pdf', 1, 1, '2026-12-24 11:02:06', '0', 0),
(64, '2025 Johor English ---- Paper 2', 2, 1, 'Kertas 2', NULL, '2025', 'question_b452c76dc01cc02ac08c400e9261609e.pdf', 'uploads/materials/question_b452c76dc01cc02ac08c400e9261609e.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 11:03:38', '0', 0),
(65, '2025 Kedah English ---- Paper 1', 2, 9, 'Kertas 1', NULL, '2025', 'question_7e3b5905a6fb3ec58385758a1d1d3a00.pdf', 'uploads/materials/question_7e3b5905a6fb3ec58385758a1d1d3a00.pdf', NULL, '0', 'uploads/materials/scheme_21c06294edf242f994b6ee50687b9ede.pdf', 1, 1, '2026-12-24 11:07:14', '0', 0),
(66, '2025 Kedah English ---- Paper 2', 2, 9, 'Kertas 2', NULL, '2025', 'question_620837fa44d166e0105574f11c546fc4.pdf', 'uploads/materials/question_620837fa44d166e0105574f11c546fc4.pdf', NULL, '0', 'uploads/materials/scheme_d2c7133f4c4d6a4eda818217fc8eceb9.pdf', 1, 1, '2026-12-24 11:08:02', '0', 0),
(67, '2025 Kelantan English ---- Paper 1', 2, 11, 'Kertas 1', NULL, '2025', 'question_6e16acf9e31c15a61b30a2bb569f9f88.pdf', 'uploads/materials/question_6e16acf9e31c15a61b30a2bb569f9f88.pdf', NULL, '0', 'uploads/materials/scheme_896148ac1ffc9afcd51c519590f2d3ba.pdf', 1, 1, '2026-12-24 11:09:56', '0', 0),
(68, '2025 Kelantan English ---- Paper 2', 2, 11, 'Kertas 2', NULL, '2025', 'question_5f964cb21c8de647a6efb54346773190.pdf', 'uploads/materials/question_5f964cb21c8de647a6efb54346773190.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 11:10:37', '0', 0),
(69, '2025 Melaka English ---- Paper 1', 1, 2, 'Kertas 1', NULL, '2025', 'question_ebad3e0b7e29cc87e49072ffcb1ebc1c.pdf', 'uploads/materials/question_ebad3e0b7e29cc87e49072ffcb1ebc1c.pdf', NULL, '0', 'uploads/materials/scheme_4abe3be751271771fb98dcc6618fc5b3.pdf', 1, 1, '2026-12-24 11:12:23', '0', 0),
(70, '2025 Melaka English ---- Paper 2', 2, 2, 'Kertas 2', NULL, '2025', 'question_7edeae5919c1aac2355cc7a90930bf9b.pdf', 'uploads/materials/question_7edeae5919c1aac2355cc7a90930bf9b.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 11:13:14', '0', 0),
(71, '2025 Negeri Sembilan English ---- Paper 1', 2, 7, 'Kertas 1', NULL, '2025', 'question_cb9166ab1490e3f368e2c31044f55fa1.pdf', 'uploads/materials/question_cb9166ab1490e3f368e2c31044f55fa1.pdf', NULL, '0', 'uploads/materials/scheme_98165463ee0fa5f7813b121d1166854d.pdf', 1, 1, '2026-12-24 11:51:02', '0', 0),
(72, '2025 Negeri Sembilan English ---- Paper 2', 2, 7, 'Kertas 2', NULL, '2025', 'question_72e45668676f4b545fa2e4ff2b7cc909.pdf', 'uploads/materials/question_72e45668676f4b545fa2e4ff2b7cc909.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 11:52:02', '0', 0),
(73, '2025 Pahang English ---- Paper 1', 1, 8, 'Kertas 1', NULL, '2025', 'question_e13fa1aa857224e0e7269784ae26f781.pdf', 'uploads/materials/question_e13fa1aa857224e0e7269784ae26f781.pdf', NULL, '0', 'uploads/materials/scheme_e21b3541ce626d7e0cfab98570dd694b.pdf', 1, 1, '2026-12-24 11:53:18', '0', 0),
(74, '2025 Pahang English ---- Paper 2', 2, 8, 'Kertas 2', NULL, '2025', 'question_070aa3e293891bdff0a997d1c40819bd.pdf', 'uploads/materials/question_070aa3e293891bdff0a997d1c40819bd.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 11:54:00', '0', 0),
(75, '2025 Perak English ---- Paper 1', 2, 5, 'Kertas 1', NULL, '2025', 'question_042ef8acc516a1407c97c6042811652d.pdf', 'uploads/materials/question_042ef8acc516a1407c97c6042811652d.pdf', NULL, '0', 'uploads/materials/scheme_75626a2c3599c823da51e68b6f171139.pdf', 1, 1, '2026-12-24 11:56:07', '0', 0),
(76, '2025 Perak English ---- Paper 2', 2, 5, 'Kertas 2', NULL, '2025', 'question_1355fd49eabe7d31b621ddba1af1adc8.pdf', 'uploads/materials/question_1355fd49eabe7d31b621ddba1af1adc8.pdf', NULL, '0', 'uploads/materials/scheme_3b0bedac97d598a18c071632b410c6ab.pdf', 1, 1, '2026-12-24 11:57:17', '0', 0),
(77, '2025 Perlis English ---- Paper 1', 2, 13, 'Kertas 1', NULL, '2025', 'question_af8272d967dcd0357ae0d223646b10ec.pdf', 'uploads/materials/question_af8272d967dcd0357ae0d223646b10ec.pdf', NULL, '0', 'uploads/materials/scheme_99d1f5e21dec5fe9d66c9ded184e11e7.pdf', 1, 1, '2026-12-24 11:59:05', '0', 0),
(78, '2025 Perlis English ---- Paper 2', 2, 13, 'Kertas 2', NULL, '2025', 'question_4ecf4ff19d9dd5eef872a653c062d3c7.pdf', 'uploads/materials/question_4ecf4ff19d9dd5eef872a653c062d3c7.pdf', NULL, '0', 'uploads/materials/scheme_d204712bd7aa49b47817c6741e07cdd5.pdf', 1, 1, '2026-12-24 11:59:49', '0', 0),
(79, '2025 Pulau Pinang English ---- Paper 1', 2, 12, 'Kertas 1', NULL, '2025', 'question_8541a10927a305f0b73208d2463d66d8.pdf', 'uploads/materials/question_8541a10927a305f0b73208d2463d66d8.pdf', NULL, '0', 'uploads/materials/scheme_3efd4beb30ad0e1c8492b38d70c74722.pdf', 1, 1, '2026-12-24 12:04:02', '0', 0),
(80, '2025 Pulau Pinang English ---- Paper 2', 2, 12, 'Kertas 2', NULL, '2025', 'question_8014972a8a33ae89de2bded5c1d35dff.pdf', 'uploads/materials/question_8014972a8a33ae89de2bded5c1d35dff.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 12:04:28', '0', 0),
(81, '2025 Selangor English ---- Paper 1', 2, 3, 'Kertas 1', NULL, '2025', 'question_af56a90bf6f2927744e669d012ed79a1.pdf', 'uploads/materials/question_af56a90bf6f2927744e669d012ed79a1.pdf', NULL, '0', 'uploads/materials/scheme_e74d17231b813981fa207cb920e3c0d6.pdf', 1, 1, '2026-12-24 12:07:25', '0', 0),
(82, '2025 Selangor English ---- Paper 2', 2, 3, 'Kertas 1', NULL, '2025', 'question_e976122f1818539f130f4a09a2ca7df5.pdf', 'uploads/materials/question_e976122f1818539f130f4a09a2ca7df5.pdf', NULL, '0', 'uploads/materials/scheme_0d3f1c1880eed5d12484dad5cb071e88.pdf', 1, 1, '2026-12-24 12:09:33', '0', 0),
(83, '2025 Terengganu English ---- Paper 1', 2, 10, 'Kertas 1', NULL, '2025', 'question_8e3bd2d23adc1dfdd4a20ad0cbfc327d.pdf', 'uploads/materials/question_8e3bd2d23adc1dfdd4a20ad0cbfc327d.pdf', NULL, '0', 'uploads/materials/scheme_0b3119c4ea5c3f9e55d7408ee6e6fb09.pdf', 1, 1, '2026-12-24 12:12:00', '0', 0),
(84, '2025 Terengganu English ---- Paper 1', 2, 10, 'Kertas 2', NULL, '2025', 'question_6dffe17950cbd97b621fddfc3a599f18.pdf', 'uploads/materials/question_6dffe17950cbd97b621fddfc3a599f18.pdf', NULL, '0', 'uploads/materials/scheme_7a95199cfc120a7b9a4c5ca0f0f185ef.pdf', 1, 1, '2026-12-24 12:12:24', '0', 0),
(85, '2024 Johor English ---- Paper 1', 2, 1, 'Kertas 1', NULL, '2025', 'question_53d010fa992680bb6ae4f304de30f7d1.pdf', 'uploads/materials/question_53d010fa992680bb6ae4f304de30f7d1.pdf', NULL, '0', 'uploads/materials/scheme_a517ec9e8585ec42ad39f8a8cc43b5f0.pdf', 1, 1, '2026-12-24 12:14:39', '0', 0),
(86, '2024 Johor English ---- Paper 2', 2, 1, 'Kertas 2', NULL, '2024', 'question_af4667862a9c4bebddbaa917c7e979f3.pdf', 'uploads/materials/question_af4667862a9c4bebddbaa917c7e979f3.pdf', NULL, '0', 'uploads/materials/scheme_ec22c9748ff29c473bfcb932a55ee51c.pdf', 1, 1, '2026-12-24 12:15:09', '0', 0),
(87, '2024 Kedah English ---- Paper 1', 2, 9, 'Kertas 1', NULL, '2024', 'question_1f0336b4f3aff3261984fac703570cb8.pdf', 'uploads/materials/question_1f0336b4f3aff3261984fac703570cb8.pdf', NULL, '0', 'uploads/materials/scheme_137edecb0b37e286012072fb64b32da5.pdf', 1, 1, '2026-12-24 12:16:27', '0', 0),
(88, '2024 Kedah English ---- Paper 2', 2, 9, 'Kertas 2', NULL, '2024', 'question_649ca3557dc0f1a6b5dc0a9cb99ee321.pdf', 'uploads/materials/question_649ca3557dc0f1a6b5dc0a9cb99ee321.pdf', NULL, '0', 'uploads/materials/scheme_5964a36f7412846de112f5e4290a62fc.pdf', 1, 1, '2026-12-24 12:16:57', '0', 0),
(89, '2024 Kelantan English ---- Paper 1', 2, 11, 'Kertas 1', NULL, '2024', 'question_3035251dfbc9d7eae5089e71dde709d8.pdf', 'uploads/materials/question_3035251dfbc9d7eae5089e71dde709d8.pdf', NULL, '0', 'uploads/materials/scheme_588566f18a515c0ad99294ee9aac22a8.pdf', 1, 1, '2026-12-24 12:18:28', '0', 0),
(90, '2024 Kelantan English ---- Paper 2', 2, 11, 'Kertas 2', NULL, '2024', 'question_d4041a2b2bbbeb5963216d6d7ddd404c.pdf', 'uploads/materials/question_d4041a2b2bbbeb5963216d6d7ddd404c.pdf', NULL, '0', 'uploads/materials/scheme_40ebbfc78412634ca5ce3b5812dbb53d.pdf', 1, 1, '2026-12-24 12:19:08', '0', 0),
(91, '2024 Melaka English ---- Paper 1', 2, 2, 'Kertas 1', NULL, '2024', 'question_c8b7bfc0ccefe4db43d0350d211ee0b6.pdf', 'uploads/materials/question_c8b7bfc0ccefe4db43d0350d211ee0b6.pdf', NULL, '0', 'uploads/materials/scheme_94d2c05a5099af5d4e1c066e97f5688a.pdf', 1, 1, '2026-12-24 12:20:44', '0', 0),
(92, '2024 Melaka English ---- Paper 2', 2, 2, 'Kertas 2', NULL, '2024', 'question_eb03a54960b67cf499b2abfd0e6534dd.pdf', 'uploads/materials/question_eb03a54960b67cf499b2abfd0e6534dd.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 12:21:18', '0', 0),
(93, '2024 Negeri Sembilan English ---- Paper 1', 2, 7, 'Kertas 1', NULL, '2024', 'question_06668c5ad7781bdb47e8c2db9460acd7.pdf', 'uploads/materials/question_06668c5ad7781bdb47e8c2db9460acd7.pdf', NULL, '0', 'uploads/materials/scheme_e78d50f72df42d337a3337c4d3ad31ab.pdf', 1, 1, '2026-12-24 12:22:47', '0', 0),
(94, '2024 Negeri Sembilan English ---- Paper 2', 2, 7, 'Kertas 2', NULL, '2024', 'question_e5b9bbea1ed25c378323cb1484c90029.pdf', 'uploads/materials/question_e5b9bbea1ed25c378323cb1484c90029.pdf', NULL, '0', 'uploads/materials/scheme_378ff00f2900d4a34d732177139442a1.pdf', 1, 1, '2026-12-24 12:25:37', '0', 0),
(95, '2024 Pahang English ---- Paper 1', 2, 8, 'Kertas 1', NULL, '2024', 'question_025acc33a814225aedbf87319dd4f255.pdf', 'uploads/materials/question_025acc33a814225aedbf87319dd4f255.pdf', NULL, '0', 'uploads/materials/scheme_3f935924ff999b1b7df86731308c1936.pdf', 1, 1, '2026-12-24 16:00:13', '0', 0),
(96, '2024 Pahang English ---- Paper 2', 2, 8, 'Kertas 2', NULL, '2024', 'question_22ecf52f325103e016b84ee34cba209c.pdf', 'uploads/materials/question_22ecf52f325103e016b84ee34cba209c.pdf', NULL, '0', 'uploads/materials/scheme_8cf804f139c3cd62821297a9a5d1aafe.pdf', 1, 1, '2026-12-24 16:00:43', '0', 0),
(97, '2024 Perak English ---- Paper 1', 2, 5, 'Kertas 1', NULL, '2024', 'question_f303d7102d6cd42a14b69466fbf318c1.pdf', 'uploads/materials/question_f303d7102d6cd42a14b69466fbf318c1.pdf', NULL, '0', 'uploads/materials/scheme_d4609c6bc3ab8a95744d1afd7b6232ba.pdf', 1, 1, '2026-12-24 16:02:33', '0', 0),
(98, '2024 Perak English ---- Paper 2', 2, 5, 'Kertas 2', NULL, '2024', 'question_74e1342ba8d9aa57aea5779b3e838cf9.pdf', 'uploads/materials/question_74e1342ba8d9aa57aea5779b3e838cf9.pdf', NULL, '0', 'uploads/materials/scheme_0f3b15f581f1a5e15bfe55d786b5c3c7.pdf', 1, 1, '2026-12-24 16:03:05', '0', 0),
(99, '2024 Perlis English ---- Paper 1', 2, 13, 'Kertas 1', NULL, '2024', 'question_62f693b978a037ec0d767b35ef737c9d.pdf', 'uploads/materials/question_62f693b978a037ec0d767b35ef737c9d.pdf', NULL, '0', 'uploads/materials/scheme_8d20690536d0a26cb6082f504ab8bca0.pdf', 1, 1, '2026-12-24 16:04:55', '0', 0),
(100, '2024 Perlis English ---- Paper 2', 2, 13, 'Kertas 2', NULL, '2024', 'question_698fe43f0b14b781bb9f4f5643758668.pdf', 'uploads/materials/question_698fe43f0b14b781bb9f4f5643758668.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 16:05:23', '0', 0),
(101, '2024 Pulau Pinang English ---- Paper 1', 2, 12, 'Kertas 1', NULL, '2024', 'question_0d93890d4922d572f027e41b33de5e8b.pdf', 'uploads/materials/question_0d93890d4922d572f027e41b33de5e8b.pdf', NULL, '0', 'uploads/materials/scheme_8eb45173171b22194b52c3f9f2043d07.pdf', 1, 1, '2026-12-24 16:07:20', '0', 0),
(102, '2024 Pulau Pinang English ---- Paper 2', 2, 12, 'Kertas 2', NULL, '2024', 'question_833b71dd81db47bcbc0f76f40421d9a6.pdf', 'uploads/materials/question_833b71dd81db47bcbc0f76f40421d9a6.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 16:07:47', '0', 0),
(103, '2024 Sabah English ---- Paper 1', 2, 14, 'Kertas 1', NULL, '2024', 'question_5fd71b27f26cc90a4d6f14aeb2a63150.pdf', 'uploads/materials/question_5fd71b27f26cc90a4d6f14aeb2a63150.pdf', NULL, '0', 'uploads/materials/scheme_a2f73122f4a7c4ae12d5f2fd33c6d3ba.pdf', 1, 1, '2026-12-24 16:13:22', '0', 0),
(104, '2024 Sabah English ---- Paper 2', 2, 14, 'Kertas 2', NULL, '2024', 'question_c56bc9a5ad5258c546ac35271548e83c.pdf', 'uploads/materials/question_c56bc9a5ad5258c546ac35271548e83c.pdf', NULL, '0', 'uploads/materials/scheme_e034dee7c6117895f14c55e7fee0a28c.pdf', 1, 1, '2026-12-24 16:13:54', '0', 0),
(105, '2024 SBP English ---- Paper 1', 2, 4, 'Kertas 1', NULL, '2024', 'question_1a0211d612955c70a2a3775b6ee66bbe.pdf', 'uploads/materials/question_1a0211d612955c70a2a3775b6ee66bbe.pdf', NULL, '0', 'uploads/materials/scheme_4802c117c4b40241911c82f272662aa1.pdf', 1, 1, '2026-12-24 17:41:56', '0', 0),
(106, '2024 SBP English ---- Paper 2', 2, 4, 'Kertas 2', NULL, '2024', 'question_cef7a24f5ed233f750aea604475f8deb.pdf', 'uploads/materials/question_cef7a24f5ed233f750aea604475f8deb.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 17:42:25', '0', 0),
(107, '2024 Sarawak English ---- Paper 1', 2, 15, 'Kertas 1', NULL, '2024', 'question_8203885f46b0b1b830267f948300715f.pdf', 'uploads/materials/question_8203885f46b0b1b830267f948300715f.pdf', NULL, '0', 'uploads/materials/scheme_5675028ba7e572c8c248e3c19888cf76.pdf', 1, 1, '2026-12-24 17:44:20', '0', 0),
(108, '2024 Sarawak English ---- Paper 2', 2, 15, 'Kertas 2', NULL, '2024', 'question_cb5742567e79d3eff3c1f8f87f02e907.pdf', 'uploads/materials/question_cb5742567e79d3eff3c1f8f87f02e907.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 17:46:35', '0', 0),
(109, '2024 Selangor English ---- Paper 1', 2, 3, 'Kertas 1', NULL, '2024', 'question_8c1e113a453c6fe49632b2e5d856b7bf.pdf', 'uploads/materials/question_8c1e113a453c6fe49632b2e5d856b7bf.pdf', NULL, '0', 'uploads/materials/scheme_9b7aa73eb88bca3640b1360127d7e4b3.pdf', 1, 1, '2026-12-24 17:49:49', '0', 0),
(110, '2024 Selangor English ---- Paper 2', 2, 3, 'Kertas 2', NULL, '2024', 'question_f2741003a3c3cd86000115d27efec8c1.pdf', 'uploads/materials/question_f2741003a3c3cd86000115d27efec8c1.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 17:50:22', '0', 0),
(111, '2024 Terengganu English ---- Paper 1', 2, 10, 'Kertas 1', NULL, '2025', 'question_9df9b809919adece888c5c0d88fec574.pdf', 'uploads/materials/question_9df9b809919adece888c5c0d88fec574.pdf', NULL, '0', 'uploads/materials/scheme_212bb4e0cca8f84e41b95ca94216b166.pdf', 1, 1, '2026-12-24 17:55:51', '0', 0),
(112, '2024 Terengganu English ---- Paper 2', 2, 10, 'Kertas 2', NULL, '2024', 'question_067895c693cddfd865b82a0b0fe20e78.pdf', 'uploads/materials/question_067895c693cddfd865b82a0b0fe20e78.pdf', NULL, NULL, NULL, 0, 1, '2026-12-24 17:56:19', '0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `state`
--

DROP TABLE IF EXISTS `state`;
CREATE TABLE `state` (
  `state_id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL,
  `state_code` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `state`
--

INSERT INTO `state` (`state_id`, `state_name`, `state_code`) VALUES
(1, 'Johor', 'JHR'),
(2, 'Melaka', 'MLK'),
(3, 'Selangor', 'SEL'),
(4, 'Sekolah Berasrama Penuh', 'SBP'),
(5, 'Perak', 'PRK'),
(6, 'Yayasan Islam Kelantan (YIK)', 'YIK'),
(7, 'Negeri Sembilan', 'NSN'),
(8, 'Pahang', 'PHG'),
(9, 'Kedah', 'KDH'),
(10, 'Terengganu', 'TRG'),
(11, 'Kelantan', 'KTN'),
(12, 'Pulau Pinang', 'PNG'),
(13, 'Perlis', 'PLS'),
(14, 'Sabah', 'SBH'),
(15, 'Sarawak', 'SWK'),
(16, 'WP Kuala Lumpur', 'KUL'),
(18, 'Maktab Rendah Sains MARA', 'MRSM');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

DROP TABLE IF EXISTS `subject`;
CREATE TABLE `subject` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `subject_code` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `subject_name`, `subject_code`) VALUES
(1, 'Bahasa Melayu', 'BM'),
(2, 'English', 'BI'),
(3, 'Matematik', 'MAT'),
(4, 'Sejarah', 'SEJ'),
(5, 'Fizik', 'PHY');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_material_catalog`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_material_catalog`;
CREATE TABLE `v_material_catalog` (
`material_id` int(11)
,`material_title` varchar(255)
,`subject_name` varchar(100)
,`subject_code` varchar(30)
,`state_name` varchar(100)
,`state_code` varchar(30)
,`paper_type` varchar(100)
,`paper_number` int(11)
,`year` year(4)
,`file_name` varchar(255)
,`file_path` varchar(500)
,`file_size_kb` decimal(10,2)
,`scheme_file_name` varchar(255)
,`scheme_file_path` varchar(500)
,`has_scheme` tinyint(1)
,`status` varchar(30)
,`uploaded_by` int(11)
,`uploaded_at` timestamp
,`download_count` int(11)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `material`
--
ALTER TABLE `material`
  ADD PRIMARY KEY (`material_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `state_id` (`state_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `state`
--
ALTER TABLE `state`
  ADD PRIMARY KEY (`state_id`),
  ADD UNIQUE KEY `state_name` (`state_name`),
  ADD UNIQUE KEY `state_code` (`state_code`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`subject_id`),
  ADD UNIQUE KEY `subject_name` (`subject_name`),
  ADD UNIQUE KEY `subject_code` (`subject_code`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `material`
--
ALTER TABLE `material`
  MODIFY `material_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `state`
--
ALTER TABLE `state`
  MODIFY `state_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

-- --------------------------------------------------------

--
-- Structure for view `v_material_catalog`
--
DROP TABLE IF EXISTS `v_material_catalog`;

DROP VIEW IF EXISTS `v_material_catalog`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_material_catalog`  AS SELECT `m`.`material_id` AS `material_id`, `m`.`material_title` AS `material_title`, `s`.`subject_name` AS `subject_name`, `s`.`subject_code` AS `subject_code`, `st`.`state_name` AS `state_name`, `st`.`state_code` AS `state_code`, `m`.`paper_type` AS `paper_type`, `m`.`paper_number` AS `paper_number`, `m`.`year` AS `year`, `m`.`file_name` AS `file_name`, `m`.`file_path` AS `file_path`, `m`.`file_size_kb` AS `file_size_kb`, `m`.`scheme_file_name` AS `scheme_file_name`, `m`.`scheme_file_path` AS `scheme_file_path`, `m`.`has_scheme` AS `has_scheme`, `m`.`status` AS `status`, `m`.`uploaded_by` AS `uploaded_by`, `m`.`uploaded_at` AS `uploaded_at`, `m`.`download_count` AS `download_count` FROM ((`material` `m` join `subject` `s` on(`m`.`subject_id` = `s`.`subject_id`)) left join `state` `st` on(`m`.`state_id` = `st`.`state_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `material`
--
ALTER TABLE `material`
  ADD CONSTRAINT `material_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`subject_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `material_ibfk_2` FOREIGN KEY (`state_id`) REFERENCES `state` (`state_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `material_ibfk_3` FOREIGN KEY (`uploaded_by`) REFERENCES `admin` (`admin_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
