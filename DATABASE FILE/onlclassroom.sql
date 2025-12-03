-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 09:19 AM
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
-- Database: `onlclassroom`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Aid` varchar(35) NOT NULL,
  `Apass` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Aid`, `Apass`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `file_path` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `posted_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `description`, `file_path`, `created_at`, `posted_by`) VALUES
(4, 'sample as faculty 2', 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?\r\n\r\n\r\n\r\nSed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?\r\n\r\n\r\nSed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?\r\n\r\n\r\n\r\n\r\nSed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?\r\n\r\n', '[\"1744895688_A98765432101742019590.jpg\"]', '2025-04-17 13:14:48', NULL),
(5, 'HEHE', 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?\r\n', '[\"680100a87a08a.jpg\"]', '2025-04-17 13:18:06', NULL),
(6, 'READ THIS!', 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?\r\n', '[\"1744898699_TA1_UserManual.pdf\"]', '2025-04-17 14:04:59', NULL),
(7, 'sdasd', 'sadsadsad', '[]', '2025-04-17 14:35:14', '1'),
(8, 'sdsad', 'sadsa', '[]', '2025-04-17 14:41:30', 'James Bryan Pastrana'),
(9, 'saxs', 'asxsaxxsax', '[]', '2025-04-17 14:42:02', ''),
(10, 'sdasdsa', 'inedit ulet ni faculty\r\nakin to e -admin\r\n', '[]', '2025-04-17 14:43:41', 'Admin'),
(11, 'try ng prof number 2', 'hehheesdawqeqwe', '[]', '2025-04-17 14:50:19', 'Isaac Salanatin'),
(12, 'CEREBRAL SHOWDOWN', '22/02/2025 RESULTS.', '[\"1745320604_Verified_Submissions_Report.pdf\"]', '2025-04-22 11:16:44', 'Azariah Eli Salanatin'),
(13, 'hahahaha sabay', 'sabay', '[]', '2025-04-29 02:34:46', 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `cerebral_points`
--

CREATE TABLE `cerebral_points` (
  `id` int(11) NOT NULL,
  `eno` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `awarded_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `rank` varchar(50) DEFAULT 'Bronze'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cerebral_points`
--

INSERT INTO `cerebral_points` (`id`, `eno`, `name`, `points`, `awarded_on`, `rank`) VALUES
(6, '1', 'Dan Salanatin', 950, '2025-11-30 05:29:29', 'The Prodigy'),
(15, '3', 'Regina Payumo', 550, '2025-11-30 07:24:13', 'The Prodigy'),
(41, '293413', 'Ismael Salanatin', 100, '2025-11-30 07:43:08', 'Bronze'),
(42, '244045', 'Dan Alarcon', 0, '2025-11-30 07:33:12', 'Bronze'),
(43, '931897', 'Data Salanatin', 0, '2025-11-30 07:38:25', 'Bronze'),
(44, '376451', 'Azariah Salanatin', 40, '2025-05-10 14:18:52', 'Bronze');

-- --------------------------------------------------------

--
-- Table structure for table `cerebral_problem`
--

CREATE TABLE `cerebral_problem` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `posted_by` int(11) NOT NULL,
  `posted_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `subject` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cerebral_rewards`
--

CREATE TABLE `cerebral_rewards` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `cost` int(11) NOT NULL,
  `type` enum('border','other') NOT NULL DEFAULT 'border',
  `css_class` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cerebral_rewards`
--

INSERT INTO `cerebral_rewards` (`id`, `name`, `description`, `cost`, `type`, `css_class`, `is_active`) VALUES
(1, 'Golden Frame', 'Gives your dashboard a glowing golden border.', 100, 'border', 'border-gold', 1),
(2, 'Emerald Frame', 'Bright green gamer border.', 150, 'border', 'border-emerald', 1),
(3, 'Celestial Sapphire Frame', 'A radiant sapphire-infused border that glows with cosmic blue energy.', 500, 'border', 'border-sapphire', 1),
(4, 'Infernal Phoenix Frame', 'A mythical fiery border ignited with phoenix flames, symbolizing mastery.', 800, 'border', 'border-phoenix', 1);

-- --------------------------------------------------------

--
-- Table structure for table `cerebral_student_rewards`
--

CREATE TABLE `cerebral_student_rewards` (
  `id` int(11) NOT NULL,
  `eno` varchar(50) NOT NULL,
  `reward_id` int(11) NOT NULL,
  `status` enum('owned','equipped') NOT NULL DEFAULT 'owned',
  `claimed_at` datetime NOT NULL,
  `equipped_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cerebral_student_rewards`
--

INSERT INTO `cerebral_student_rewards` (`id`, `eno`, `reward_id`, `status`, `claimed_at`, `equipped_at`) VALUES
(1, '1', 1, 'owned', '2025-11-30 13:28:56', '2025-11-30 13:55:04'),
(2, '1', 2, 'equipped', '2025-11-30 13:29:29', NULL),
(3, '3', 1, 'owned', '0000-00-00 00:00:00', NULL),
(4, '376451', 1, 'owned', '0000-00-00 00:00:00', NULL),
(5, '293413', 1, 'equipped', '0000-00-00 00:00:00', NULL),
(6, '3', 2, 'owned', '0000-00-00 00:00:00', NULL),
(7, '3', 3, 'equipped', '0000-00-00 00:00:00', NULL),
(8, '1', 3, 'owned', '0000-00-00 00:00:00', NULL),
(9, '1', 4, 'owned', '0000-00-00 00:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cerebral_submission`
--

CREATE TABLE `cerebral_submission` (
  `id` int(11) NOT NULL,
  `eno` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `submitted_answer` text DEFAULT NULL,
  `submitted_on` datetime DEFAULT NULL,
  `problem_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `examans`
--

CREATE TABLE `examans` (
  `EAnsID` int(50) NOT NULL,
  `ExamID` int(10) NOT NULL,
  `ExamName` varchar(255) NOT NULL,
  `Senrl` varchar(50) NOT NULL,
  `Sname` varchar(50) NOT NULL,
  `FilePath` varchar(255) DEFAULT NULL,
  `SubmittedAt` datetime DEFAULT current_timestamp(),
  `Checked` tinyint(1) DEFAULT 0,
  `CheckedBy` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `examans`
--

INSERT INTO `examans` (`EAnsID`, `ExamID`, `ExamName`, `Senrl`, `Sname`, `FilePath`, `SubmittedAt`, `Checked`, `CheckedBy`) VALUES
(40, 13, '', '1', 'Dan  Salanatin', 'MC_SUBMISSION', '2025-11-30 00:36:42', 1, 'Dan '),
(41, 15, '', '3', 'Regina Payumo', 'uploads/1764437499_me.jpg', '2025-11-30 01:31:39', 1, 'Azariah Eli Salanatin'),
(42, 14, '', '1', 'Dan  Salanatin', 'MC_SUBMISSION', '2025-11-30 01:36:45', 1, 'Dan ');

-- --------------------------------------------------------

--
-- Table structure for table `examdetails`
--

CREATE TABLE `examdetails` (
  `ExamID` int(50) NOT NULL,
  `ExamName` varchar(50) NOT NULL,
  `Subject` varchar(100) DEFAULT NULL,
  `ExamDesc` mediumtext DEFAULT NULL,
  `FilePath` varchar(255) DEFAULT NULL,
  `ForGrade` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `examdetails`
--

INSERT INTO `examdetails` (`ExamID`, `ExamName`, `Subject`, `ExamDesc`, `FilePath`, `ForGrade`) VALUES
(12, 'first try', 'languages', 'asdas', '', 5),
(13, 'second try', 'Science', 'sdfsd', '', 3),
(14, 'gdfgddv', 'English', 'fvdfvdf', '', 3),
(15, 'xcvz', 'Science', 'vzvdffb', 'uploads/1764437059_hammer.jpg', 5);

-- --------------------------------------------------------

--
-- Table structure for table `exam_mc_answers`
--

CREATE TABLE `exam_mc_answers` (
  `AnswerID` int(11) NOT NULL,
  `ExamID` int(11) NOT NULL,
  `Senrl` varchar(50) NOT NULL,
  `QuestionNo` int(11) NOT NULL,
  `SelectedAnswer` int(11) NOT NULL,
  `SubmittedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_mc_answers`
--

INSERT INTO `exam_mc_answers` (`AnswerID`, `ExamID`, `Senrl`, `QuestionNo`, `SelectedAnswer`, `SubmittedAt`) VALUES
(1, 13, '1', 1, 1, '2025-11-30 00:36:42'),
(2, 13, '1', 2, 2, '2025-11-30 00:36:42'),
(3, 13, '1', 3, 2, '2025-11-30 00:36:42'),
(4, 13, '1', 4, 1, '2025-11-30 00:36:42'),
(5, 13, '1', 5, 1, '2025-11-30 00:36:42'),
(6, 14, '1', 1, 1, '2025-11-30 01:36:45'),
(7, 14, '1', 2, 3, '2025-11-30 01:36:45'),
(8, 14, '1', 3, 1, '2025-11-30 01:36:45'),
(9, 14, '1', 4, 3, '2025-11-30 01:36:45');

-- --------------------------------------------------------

--
-- Table structure for table `exam_mc_questions`
--

CREATE TABLE `exam_mc_questions` (
  `MCID` int(11) NOT NULL,
  `ExamID` int(11) NOT NULL,
  `QuestionNo` int(11) NOT NULL,
  `QuestionText` varchar(500) DEFAULT NULL,
  `Choice1` varchar(300) DEFAULT NULL,
  `Choice2` varchar(300) DEFAULT NULL,
  `Choice3` varchar(300) DEFAULT NULL,
  `Choice4` varchar(300) DEFAULT NULL,
  `CorrectAnswer` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_mc_questions`
--

INSERT INTO `exam_mc_questions` (`MCID`, `ExamID`, `QuestionNo`, `QuestionText`, `Choice1`, `Choice2`, `Choice3`, `Choice4`, `CorrectAnswer`) VALUES
(6, 13, 1, 'asdsd', 'asdsad', 'sadsad', 'sadsad', 'sadsad', 1),
(7, 13, 2, 'sadsad', 'sdsada', 'sdadsa', 'dsadas', 'sadas', 1),
(8, 13, 3, 'asdasddsa', 'sadsadasd', 'dasdsad', 'asdasdas', 'dsad', 1),
(9, 13, 4, 'sadsad', 'sadasd', 'asdsa', 'sadsa', 'sadasda', 1),
(10, 13, 5, 'asdsad', 'asdsad', 'sadsad', 'sadsa', 'sadsad', 1),
(11, 14, 1, 'jghjhjhj', 'ghjhgj', 'ghjghjg', 'jghjhg', 'jghjghj', 1),
(12, 14, 2, 'hjgghjg', 'jghjhgj', 'hjjgjgh', 'jghj', 'hgjg', 3),
(13, 14, 3, 'mbmnbm', 'bnmbnmnbmbm', 'bnmbnmnb', 'nbmbnm', 'mbnm', 3),
(14, 14, 4, 'bmbnmcvb cv', 'vc vc', 'vnvbnbv vb', 'vbnbv', 'b ghgnhgnhg', 3);

-- --------------------------------------------------------

--
-- Table structure for table `facutlytable`
--

CREATE TABLE `facutlytable` (
  `FID` int(6) NOT NULL,
  `FName` varchar(50) NOT NULL,
  `FaName` varchar(30) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `EmergencyContact` varchar(15) DEFAULT NULL,
  `Addrs` text NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `JDate` date NOT NULL,
  `City` varchar(10) NOT NULL,
  `Pass` varchar(10) NOT NULL,
  `PhNo` bigint(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `facutlytable`
--

INSERT INTO `facutlytable` (`FID`, `FName`, `FaName`, `Email`, `EmergencyContact`, `Addrs`, `Gender`, `JDate`, `City`, `Pass`, `PhNo`) VALUES
(370345, 'Dan ', 'jdncjsdn', 'isaacsalanatin75@gmail.com', '0987657475', 'Bulacan', 'Male', '2025-04-21', 'Manila', '123', 967543234),
(674057, 'try', 'jb', 'teacher@gmail.com', '12345678909', 'Manila', 'Male', '2025-10-24', 'manila', '123', 12345678909),
(778805, 'Azariah Eli Salanatin', 'Dan', 'teacher@gmail.com', '09234567893', 'Quiapo', 'Female', '2025-04-21', 'Manila', '123', 96754323423);

-- --------------------------------------------------------

--
-- Table structure for table `query`
--

CREATE TABLE `query` (
  `Query` text NOT NULL,
  `Ans` text NOT NULL,
  `Eid` varchar(35) NOT NULL,
  `Qid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `query`
--

INSERT INTO `query` (`Query`, `Ans`, `Eid`, `Qid`) VALUES
('pogi ba ako?sad', 'hahaha buratatatat', 'danisaacsalanatin@gmail.com', 1),
('bakit ansaket ng itlog ko boss?', 'ligo yan', 'student@gmail.com', 3),
('\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"', '\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\" hahahahahah panis mahaba', 'student@gmail.com', 5),
('TULOG NA KO PEDE NA TO', 'SIGE. GOODNIGHT -DAN tite', 'student@gmail.com', 6);

-- --------------------------------------------------------

--
-- Table structure for table `result`
--

CREATE TABLE `result` (
  `RsID` bigint(20) NOT NULL,
  `Eno` varchar(20) NOT NULL,
  `Ex_ID` int(10) NOT NULL,
  `Marks` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `result`
--

INSERT INTO `result` (`RsID`, `Eno`, `Ex_ID`, `Marks`) VALUES
(18, '1', 1, 'Pass'),
(21, '3', 1, 'Under Progress'),
(22, '244045', 1, 'Pass'),
(23, '1', 2, 'Pass'),
(25, '244045', 5, 'Under Progress'),
(26, '1', 3, 'Pass'),
(27, '1', 4, 'Fail'),
(29, '244045', 2, 'Pass'),
(30, '3', 2, 'Fail'),
(31, '3', 4, 'Pass'),
(32, '3', 3, 'Pass'),
(33, '3', 6, 'Pass'),
(34, '293413', 2, 'Pass'),
(35, '1', 10, 'Pass'),
(36, '1', 11, 'Pass'),
(37, '1', 13, 'Pass'),
(38, '1', 14, 'Under Progress'),
(39, '3', 15, 'Fail');

-- --------------------------------------------------------

--
-- Table structure for table `studenttable`
--

CREATE TABLE `studenttable` (
  `ENo` int(11) NOT NULL,
  `FName` varchar(30) NOT NULL,
  `LName` varchar(30) NOT NULL,
  `FaName` varchar(30) NOT NULL,
  `EmergencyContact` varchar(15) DEFAULT NULL,
  `Addrs` text NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `Course` varchar(20) NOT NULL,
  `DOB` date NOT NULL,
  `PhNo` bigint(10) NOT NULL,
  `Pass` varchar(20) NOT NULL,
  `Eid` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `studenttable`
--

INSERT INTO `studenttable` (`ENo`, `FName`, `LName`, `FaName`, `EmergencyContact`, `Addrs`, `Gender`, `Course`, `DOB`, `PhNo`, `Pass`, `Eid`) VALUES
(1, 'Dan ', 'Salanatin', 'Dan', '09873456780', 'Manila', 'Male', 'Grade 3 - Section 4', '2002-12-15', 9645781928, '123', 'danisaacsalanatin@gmail.com'),
(3, 'Regina', 'Payumo', 'jdncjsdn', '09876574753', 'sdfdsf', 'Male', 'Grade 5 - Section 7', '2025-04-14', 39675432343, '123', 'Gingging@gmail.com'),
(244045, 'Dan', 'Alarcon', 'hehe', '098645687', 'Manila', 'Male', 'BSIT', '2002-12-15', 987654234, '123', 'student@gmail.com'),
(293413, 'Ismael', 'Salanatin', 'Dan', '0909276782', 'Busuanga', 'Male', 'BSIT', '2014-08-09', 967543234, '123', 'student3@gmail.com'),
(376451, 'Azariah', 'Salanatin', 'Dan', '0909276782', 'Busuanga', 'Female', 'BSTM', '2014-08-08', 967543234, '123', 'student2@gmail.com'),
(392875, 'test2', 'test2', 'hehe', '12345678899', 'Manila', 'Male', 'Grade 6 - Section 8', '2014-05-07', 12345678999, '123', 'test2@gmail.com'),
(817293, 'test', 'try', 'hehe', '22093454343', 'Manila', 'Male', 'Grade 2 - Section 3 ', '2013-03-14', 96754323444, '123', 'test@gmail.com'),
(931897, 'Data', 'Salanatin', 'Dan', '0909276782', 'Busuanga', 'Female', 'BSTM', '2010-06-02', 967543234, '123', 'student4@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `student_notes`
--

CREATE TABLE `student_notes` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `pinned` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_notes`
--

INSERT INTO `student_notes` (`id`, `student_id`, `title`, `content`, `created_at`, `pinned`) VALUES
(6, 'danisaacsalanatin@gmail.com', 'hehe', '<span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\"><b>\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</b> U<u>t enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</u></span>', '2025-05-10 16:11:43', 0),
(7, 'student3@gmail.com', 'sasaxa', '<div style=\"text-align: center;\">sxsa<i>xsaxsa</i><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\"><i>\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sin</i>t occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span></div>', '2025-05-10 16:19:38', 0),
(9, 'student3@gmail.com', 'haha', '<span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"<b>Lorem ips</b>um dolor si<u>t amet, co</u>nsecte<i>tur adipiscing</i> elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</span><div><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">&nbsp;Duis aute irure dolor in reprehenderit in</span></div><div><ul><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">&nbsp;voluptate velit esse cillum dolore eu fug</span></li><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">iat nulla pariatur. Excepteur sint occaecat</span></li><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">&nbsp;cupidatat non proident, sunt in culpa qui</span></li><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">&nbsp;officia deserunt mollit anim id est laborum.\"</span></li></ul></div>', '2025-05-10 16:27:40', 0),
(10, 'student3@gmail.com', 'ds', '<span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span>', '2025-05-10 16:29:55', 0),
(11, 'student3@gmail.com', 'sasassa', '<span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span>', '2025-05-10 16:30:00', 0),
(12, 'student3@gmail.com', 'nvbnvb', '<span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsu</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(149, 228, 154);\">m dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut al</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">iquip ex ea commodo</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(184, 112, 205);\"> consequat. Duis</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\"> aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est </span><span style=\"background-color: rgb(119, 118, 193); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">l</span><span style=\"background-color: rgb(119, 118, 193); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">aborum.\"</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\"><span style=\"background-color: rgb(119, 118, 193);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</span><br><br><br><ul><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\"><span style=\"background-color: rgb(204, 206, 90);\">&nbsp;Duis aute irure dolor in reprehenderit in voluptate vel</span></span></li><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\"><span style=\"background-color: rgb(204, 206, 90);\">it esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cup</span></span></li><li><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\"><span style=\"background-color: rgb(204, 206, 90);\">idatat non pr</span></span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(204, 206, 90);\">oident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span></li></ul></span>', '2025-05-10 16:36:46', 0),
(13, 'student3@gmail.com', 'xcxzcxzc', '<span style=\"white-space-collapse: preserve; font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsu</span><span style=\"white-space-collapse: preserve; font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(149, 228, 154);\">m dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut al</span><span style=\"white-space-collapse: preserve; font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">iquip ex ea commodo</span><span style=\"white-space-collapse: preserve; font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(184, 112, 205);\"> consequat. Duis</span><span style=\"white-space-collapse: preserve; font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\"> aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est </span><span style=\"white-space-collapse: preserve; background-color: rgb(119, 118, 193); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">l</span><span style=\"white-space-collapse: preserve; background-color: rgb(119, 118, 193); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">aborum.\"</span><span style=\"white-space-collapse: preserve; font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\"><span style=\"background-color: rgb(119, 118, 193);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</span><span style=\"background-color: rgb(245, 245, 245);\"><br><br><br></span><ul style=\"\"><li style=\"background-color: rgb(245, 245, 245);\"><span style=\"background-color: rgb(204, 206, 90);\">&nbsp;Duis aute irure dolor in reprehenderit in voluptate vel</span></li><li style=\"\"><span style=\"background-color: rgb(204, 206, 90);\">it esse cillum dolo</span><span style=\"background-color: rgb(93, 173, 208);\">re eu fugiat nulla pariatur. Excepteur sint occaecat cup</span></li><li style=\"\"><span style=\"background-color: rgb(93, 173, 208);\">idatat non proident, sunt in culpa qui offic</span><span style=\"background-color: rgb(204, 206, 90);\">ia deserunt mollit anim id est laborum.\"</span></li></ul></span>', '2025-05-10 16:37:21', 0),
(15, 'Gingging@gmail.com', 'scdsdsc', '<span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(166, 97, 204);\"> commodo co</span><span style=\"font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify; background-color: rgb(255, 255, 255);\">nsequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"</span>', '2025-05-10 16:39:26', 0),
(18, 'danisaacsalanatin@gmail.com', 'xzcz', '<i>cxzxczxczx</i>', '2025-06-17 23:36:53', 0),
(19, 'danisaacsalanatin@gmail.com', 'sds', 'sds', '2025-06-17 23:50:55', 0);

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

CREATE TABLE `video` (
  `V_id` int(10) NOT NULL,
  `V_Title` varchar(50) NOT NULL,
  `V_Url` longtext NOT NULL,
  `V_Remarks` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='This table is used to store videos info.';

--
-- Dumping data for table `video`
--

INSERT INTO `video` (`V_id`, `V_Title`, `V_Url`, `V_Remarks`) VALUES
(1, 'xsxa', 'https://www.youtube.com/watch?v=NZn5MsKTWDQ', '\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"\r\n\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"\r\n\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"\r\n\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"\r\n\"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.\"'),
(2, 'saxsxax', 'https://www.youtube.com/watch?v=B2d45TqW8yw', 'sx');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Aid`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cerebral_points`
--
ALTER TABLE `cerebral_points`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `eno` (`eno`),
  ADD UNIQUE KEY `eno_2` (`eno`);

--
-- Indexes for table `cerebral_problem`
--
ALTER TABLE `cerebral_problem`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cerebral_rewards`
--
ALTER TABLE `cerebral_rewards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cerebral_student_rewards`
--
ALTER TABLE `cerebral_student_rewards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_student_reward` (`eno`,`reward_id`),
  ADD KEY `reward_id` (`reward_id`);

--
-- Indexes for table `cerebral_submission`
--
ALTER TABLE `cerebral_submission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `examans`
--
ALTER TABLE `examans`
  ADD PRIMARY KEY (`EAnsID`);

--
-- Indexes for table `examdetails`
--
ALTER TABLE `examdetails`
  ADD PRIMARY KEY (`ExamID`),
  ADD UNIQUE KEY `ExamName` (`ExamName`),
  ADD KEY `idx_examdetails_forgrade` (`ForGrade`);

--
-- Indexes for table `exam_mc_answers`
--
ALTER TABLE `exam_mc_answers`
  ADD PRIMARY KEY (`AnswerID`),
  ADD KEY `ExamID` (`ExamID`);

--
-- Indexes for table `exam_mc_questions`
--
ALTER TABLE `exam_mc_questions`
  ADD PRIMARY KEY (`MCID`),
  ADD KEY `ExamID` (`ExamID`);

--
-- Indexes for table `facutlytable`
--
ALTER TABLE `facutlytable`
  ADD PRIMARY KEY (`FID`),
  ADD UNIQUE KEY `FID` (`FID`);

--
-- Indexes for table `query`
--
ALTER TABLE `query`
  ADD PRIMARY KEY (`Qid`);

--
-- Indexes for table `result`
--
ALTER TABLE `result`
  ADD PRIMARY KEY (`RsID`);

--
-- Indexes for table `studenttable`
--
ALTER TABLE `studenttable`
  ADD PRIMARY KEY (`ENo`);

--
-- Indexes for table `student_notes`
--
ALTER TABLE `student_notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video`
--
ALTER TABLE `video`
  ADD PRIMARY KEY (`V_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `cerebral_points`
--
ALTER TABLE `cerebral_points`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `cerebral_problem`
--
ALTER TABLE `cerebral_problem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `cerebral_rewards`
--
ALTER TABLE `cerebral_rewards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cerebral_student_rewards`
--
ALTER TABLE `cerebral_student_rewards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cerebral_submission`
--
ALTER TABLE `cerebral_submission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `examans`
--
ALTER TABLE `examans`
  MODIFY `EAnsID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `examdetails`
--
ALTER TABLE `examdetails`
  MODIFY `ExamID` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `exam_mc_answers`
--
ALTER TABLE `exam_mc_answers`
  MODIFY `AnswerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `exam_mc_questions`
--
ALTER TABLE `exam_mc_questions`
  MODIFY `MCID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `query`
--
ALTER TABLE `query`
  MODIFY `Qid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `result`
--
ALTER TABLE `result`
  MODIFY `RsID` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `student_notes`
--
ALTER TABLE `student_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `video`
--
ALTER TABLE `video`
  MODIFY `V_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cerebral_student_rewards`
--
ALTER TABLE `cerebral_student_rewards`
  ADD CONSTRAINT `cerebral_student_rewards_ibfk_1` FOREIGN KEY (`reward_id`) REFERENCES `cerebral_rewards` (`id`);

--
-- Constraints for table `exam_mc_answers`
--
ALTER TABLE `exam_mc_answers`
  ADD CONSTRAINT `exam_mc_answers_ibfk_1` FOREIGN KEY (`ExamID`) REFERENCES `examdetails` (`ExamID`) ON DELETE CASCADE;

--
-- Constraints for table `exam_mc_questions`
--
ALTER TABLE `exam_mc_questions`
  ADD CONSTRAINT `exam_mc_questions_ibfk_1` FOREIGN KEY (`ExamID`) REFERENCES `examdetails` (`ExamID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
