-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 28, 2025 at 03:46 PM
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
-- Database: `dlearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `email` varchar(30) NOT NULL,
  `adminNumber` varchar(20) NOT NULL,
  `phoneNumber` varchar(12) NOT NULL,
  `passwords` varchar(20) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'Admin',
  `dateJoined` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `fullName`, `email`, `adminNumber`, `phoneNumber`, `passwords`, `role`, `dateJoined`) VALUES
(1, 'MR. Ade', 'ade001@gmail.com', 'adm001', '0901234565', 'ade112', 'Admin', '2025-07-27 16:17:40');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(70) NOT NULL,
  `course_code` varchar(100) NOT NULL,
  `content` varchar(255) NOT NULL,
  `datePosted` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `course_code`, `content`, `datePosted`) VALUES
(2, 'Lecture time', 'CSC402', 'CSC402 lecture will commence on 31st july 2025 at exactly 10:00am', '2025-07-28 11:38:12');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) NOT NULL,
  `course_code` varchar(30) NOT NULL,
  `title` varchar(70) NOT NULL,
  `due_date` varchar(20) NOT NULL,
  `description` varchar(255) NOT NULL,
  `dateCreated` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `course_code`, `title`, `due_date`, `description`, `dateCreated`) VALUES
(1, 'csc305', 'Computer Architecture', '275760-08-07', 'Intorduction to Computer Architecture', '2025-07-27 16:52:44');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `lecturerName` varchar(100) DEFAULT NULL,
  `course_code` varchar(10) NOT NULL,
  `units` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `lecturerName`, `course_code`, `units`) VALUES
(4, 'Computer Appreciatiation', 'Mr Yinusa Sherifdeen', 'csc 401', 2),
(5, 'Software Improvement', 'Mr Yinusa Sherifdeen', 'SEN 410', 3);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `studentName` varchar(100) NOT NULL,
  `course_code` varchar(50) DEFAULT NULL,
  `course_title` varchar(100) DEFAULT NULL,
  `course_units` varchar(2) DEFAULT NULL,
  `lecturerName` varchar(100) DEFAULT NULL,
  `dateEnrolled` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `studentName`, `course_code`, `course_title`, `course_units`, `lecturerName`, `dateEnrolled`) VALUES
(4, 'Oniye Abdullahi Masud', 'csc 401', 'Computer Appreciatiation', '2', 'Mr Yinusa Sherifdeen', '2025-07-28 13:44:17');

-- --------------------------------------------------------

--
-- Table structure for table `grade`
--

CREATE TABLE `grade` (
  `id` int(11) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `matricNumber` varchar(20) NOT NULL,
  `course` varchar(255) DEFAULT NULL,
  `score` varchar(10) NOT NULL,
  `grade_type` varchar(100) NOT NULL,
  `date_graded` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grade`
--

INSERT INTO `grade` (`id`, `fullName`, `matricNumber`, `course`, `score`, `grade_type`, `date_graded`) VALUES
(16, '', '21/02/SE/2/001', 'ENT 404', '50', 'Exam', '2025-07-28 12:54:22');

-- --------------------------------------------------------

--
-- Table structure for table `lecturer`
--

CREATE TABLE `lecturer` (
  `id` int(11) NOT NULL,
  `fullName` varchar(50) NOT NULL,
  `email` varchar(30) NOT NULL,
  `lecturer_id` varchar(12) NOT NULL,
  `phoneNumber` varchar(12) NOT NULL,
  `passwords` varchar(20) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'lecturer',
  `dateJoined` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lecturer`
--

INSERT INTO `lecturer` (`id`, `fullName`, `email`, `lecturer_id`, `phoneNumber`, `passwords`, `role`, `dateJoined`) VALUES
(1, 'Mr Yinusa Sherifdeen', 'yinusa@gmail.com', 'lecturer001', '07045141032', 'sherifu', 'Lecturer', '2025-07-27 15:57:49');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `fullName` varchar(200) NOT NULL,
  `email` varchar(80) NOT NULL,
  `matricNumber` varchar(15) NOT NULL,
  `phoneNumber` varchar(12) NOT NULL,
  `passwords` varchar(10) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'Student',
  `dateJoined` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `fullName`, `email`, `matricNumber`, `phoneNumber`, `passwords`, `role`, `dateJoined`) VALUES
(1, 'Oniye Abdullahi Masud', 'oniyeabdullahi00@gmail.com', '21/02/SE/2/001', '09015634519', 'kunmasin', 'Student', '2025-07-27 11:52:27');

-- --------------------------------------------------------

--
-- Table structure for table `student_ass`
--

CREATE TABLE `student_ass` (
  `id` int(11) NOT NULL,
  `student_id` int(100) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `notes` varchar(100) NOT NULL,
  `submission_type` varchar(50) NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_ass`
--

INSERT INTO `student_ass` (`id`, `student_id`, `course_code`, `file_path`, `notes`, `submission_type`, `submission_date`) VALUES
(1, 1, 'csc305', 'uploads/assignments/68876cf0632cd_400_LEVEL_PROJECT_STUDENTS-1.pdf', 'This is my Assignment', 'assignment', '2025-07-28 12:28:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fullName` (`fullName`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `adminNumber` (`adminNumber`),
  ADD UNIQUE KEY `phoneNumber` (`phoneNumber`),
  ADD UNIQUE KEY `passwords` (`passwords`),
  ADD KEY `role` (`role`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `title` (`title`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grade`
--
ALTER TABLE `grade`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lecturer`
--
ALTER TABLE `lecturer`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lecturer_id` (`lecturer_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `matricNumber` (`matricNumber`);

--
-- Indexes for table `student_ass`
--
ALTER TABLE `student_ass`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `grade`
--
ALTER TABLE `grade`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `lecturer`
--
ALTER TABLE `lecturer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student_ass`
--
ALTER TABLE `student_ass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
