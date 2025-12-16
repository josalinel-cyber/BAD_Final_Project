-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2025 at 02:40 PM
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
-- Database: `salinel_bad_final_pt`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `CourseID` bigint(20) UNSIGNED NOT NULL,
  `CourseCode` varchar(20) NOT NULL,
  `CourseTitle` varchar(255) NOT NULL,
  `Units` int(11) NOT NULL,
  `PrerequisiteID` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`CourseID`, `CourseCode`, `CourseTitle`, `Units`, `PrerequisiteID`, `created_at`, `updated_at`) VALUES
(1, 'CS101', 'Introduction to Programming', 3, 5, '2025-12-16 05:14:01', '2025-12-16 05:39:32'),
(2, 'CS102', 'Data Structures', 3, 1, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(3, 'CS103', 'Database Management', 4, 2, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(4, 'CS201', 'Web Development', 3, 1, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(5, 'CS202', 'Software Engineering', 4, 2, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(6, 'CS301', 'Artificial Intelligence', 4, 3, '2025-12-16 05:14:01', '2025-12-16 05:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `course_registrations`
--

CREATE TABLE `course_registrations` (
  `RegistrationID` bigint(20) UNSIGNED NOT NULL,
  `StudentID` bigint(20) UNSIGNED NOT NULL,
  `SectionID` bigint(20) UNSIGNED NOT NULL,
  `Status` varchar(255) DEFAULT NULL,
  `DateRegistered` datetime DEFAULT NULL,
  `ApprovedBy` bigint(20) UNSIGNED DEFAULT NULL,
  `Remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_registrations`
--

INSERT INTO `course_registrations` (`RegistrationID`, `StudentID`, `SectionID`, `Status`, `DateRegistered`, `ApprovedBy`, `Remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Approved', '2025-11-16 13:14:01', 1, 'Good standing student', '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(2, 1, 5, 'Approved', '2025-11-21 13:14:01', 1, NULL, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(3, 2, 1, 'Approved', '2025-11-18 13:14:01', 2, NULL, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(4, 2, 3, 'Pending', '2025-12-11 13:14:01', NULL, 'Waiting for advisor approval', '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(5, 3, 3, 'Approved', '2025-11-26 13:14:01', 2, NULL, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(6, 3, 4, 'Approved', '2025-11-26 13:14:01', 3, NULL, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(7, 4, 2, 'Approved', '2025-12-01 13:14:01', 1, NULL, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(8, 4, 5, 'Rejected', '2025-12-06 13:14:01', 4, 'Prerequisite not met', '2025-12-16 05:14:01', '2025-12-16 05:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `course_sections`
--

CREATE TABLE `course_sections` (
  `SectionID` bigint(20) UNSIGNED NOT NULL,
  `CourseID` bigint(20) UNSIGNED NOT NULL,
  `Term` varchar(20) NOT NULL,
  `Capacity` int(11) NOT NULL,
  `EnrolledCount` int(11) NOT NULL,
  `ScheduleID` int(11) NOT NULL,
  `InstructorID` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_sections`
--

INSERT INTO `course_sections` (`SectionID`, `CourseID`, `Term`, `Capacity`, `EnrolledCount`, `ScheduleID`, `InstructorID`, `created_at`, `updated_at`) VALUES
(1, 1, 'Fall 2025', 30, 25, 101, 1, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(2, 1, 'Spring 2026', 30, 28, 102, 2, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(3, 2, 'Fall 2025', 25, 20, 103, 2, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(4, 3, 'Fall 2025', 20, 18, 104, 3, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(5, 4, 'Spring 2026', 30, 22, 105, 4, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(6, 5, 'Fall 2025', 25, 15, 106, 5, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(7, 6, 'Spring 2026', 20, 10, 107, 5, '2025-12-16 05:14:01', '2025-12-16 05:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_16_000100_create_students_table', 1),
(5, '2025_12_16_000200_create_courses_table', 1),
(6, '2025_12_16_000300_create_staff_table', 1),
(7, '2025_12_16_000400_create_course_sections_table', 1),
(8, '2025_12_16_000500_create_course_registrations_table', 1),
(9, '2025_12_16_000600_create_registration_logs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registration_logs`
--

CREATE TABLE `registration_logs` (
  `LogID` bigint(20) UNSIGNED NOT NULL,
  `RegistrationID` bigint(20) UNSIGNED NOT NULL,
  `Action` varchar(100) NOT NULL,
  `ActionTimestamp` datetime NOT NULL,
  `PerformedBy` bigint(20) UNSIGNED DEFAULT NULL,
  `Notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registration_logs`
--

INSERT INTO `registration_logs` (`LogID`, `RegistrationID`, `Action`, `ActionTimestamp`, `PerformedBy`, `Notes`) VALUES
(1, 1, 'Created', '2025-11-16 13:14:01', 1, 'Student registered for CS101 Fall 2025'),
(2, 1, 'Approved', '2025-11-17 13:14:01', 1, 'Approved by Dr. Alice Johnson'),
(3, 2, 'Created', '2025-11-21 13:14:01', 1, 'Student registered for CS201 Spring 2026'),
(4, 3, 'Created', '2025-11-18 13:14:02', 2, 'Student registered for CS101 Fall 2025'),
(5, 4, 'Created', '2025-12-11 13:14:02', 2, 'Student registered for CS102 Fall 2025'),
(6, 5, 'Created', '2025-11-26 13:14:02', 2, 'Student registered for CS102 Fall 2025'),
(7, 5, 'Approved', '2025-11-26 13:14:02', 2, 'Approved by Prof. Bob Smith'),
(8, 6, 'Created', '2025-11-26 13:14:02', 3, 'Student registered for CS103 Fall 2025'),
(9, 8, 'Created', '2025-12-06 13:14:02', 4, 'Student applied for CS201 Spring 2026'),
(10, 8, 'Rejected', '2025-12-07 13:14:02', 4, 'Rejected due to prerequisite not completed');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('lKoyYCw9BGO3nxDr81z6bvPKoww2AbFDINUuXU2I', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoielBNSmR5UnhRZFFrVmhQOEU4V3RUOGR0bTlDYVg4NGRtUmxNMXBPTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jb3Vyc2VzIjtzOjU6InJvdXRlIjtzOjEzOiJjb3Vyc2VzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765892376);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` bigint(20) UNSIGNED NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Credentials` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `FullName`, `Credentials`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Alice Johnson', 'Ph.D. in Computer Science', '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(2, 'Prof. Bob Smith', 'M.S. in Information Technology', '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(3, 'Dr. Carol White', 'Ph.D. in Software Engineering', '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(4, 'Prof. David Lee', 'M.S. in Computer Science', '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(5, 'Dr. Emma Davis', 'Ph.D. in Artificial Intelligence', '2025-12-16 05:14:01', '2025-12-16 05:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `StudentID` bigint(20) UNSIGNED NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Email` varchar(1000) NOT NULL,
  `Prog` varchar(100) NOT NULL,
  `YearLevel` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`StudentID`, `FirstName`, `LastName`, `Email`, `Prog`, `YearLevel`, `created_at`, `updated_at`) VALUES
(1, 'John', 'Doe', 'john.doe@example.com', 'Computer Science', 1, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(2, 'Jane', 'Smith', 'jane.smith@example.com', 'Information Technology', 2, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(3, 'Michael', 'Johnson', 'michael.johnson@example.com', 'Computer Science', 3, '2025-12-16 05:14:01', '2025-12-16 05:14:01'),
(4, 'Sarah', 'Williams', 'sarah.williams@example.com', 'Software Engineering', 2, '2025-12-16 05:14:01', '2025-12-16 05:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2025-12-16 05:14:00', '$2y$12$gCcH.PxsIuK4grQWp5Ow1O5tfe.b8a43groLRGcMgc.jrQkrs2hlW', 'ZrcPZHQzCy', '2025-12-16 05:14:01', '2025-12-16 05:14:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`CourseID`),
  ADD UNIQUE KEY `courses_coursecode_unique` (`CourseCode`),
  ADD KEY `courses_prerequisiteid_foreign` (`PrerequisiteID`);

--
-- Indexes for table `course_registrations`
--
ALTER TABLE `course_registrations`
  ADD PRIMARY KEY (`RegistrationID`),
  ADD KEY `course_registrations_studentid_foreign` (`StudentID`),
  ADD KEY `course_registrations_sectionid_foreign` (`SectionID`),
  ADD KEY `course_registrations_approvedby_foreign` (`ApprovedBy`);

--
-- Indexes for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD PRIMARY KEY (`SectionID`),
  ADD KEY `course_sections_courseid_foreign` (`CourseID`),
  ADD KEY `course_sections_instructorid_foreign` (`InstructorID`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `registration_logs`
--
ALTER TABLE `registration_logs`
  ADD PRIMARY KEY (`LogID`),
  ADD KEY `registration_logs_registrationid_foreign` (`RegistrationID`),
  ADD KEY `registration_logs_performedby_foreign` (`PerformedBy`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`StudentID`),
  ADD UNIQUE KEY `students_email_unique` (`Email`) USING HASH;

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `CourseID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `course_registrations`
--
ALTER TABLE `course_registrations`
  MODIFY `RegistrationID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `course_sections`
--
ALTER TABLE `course_sections`
  MODIFY `SectionID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `registration_logs`
--
ALTER TABLE `registration_logs`
  MODIFY `LogID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `StudentID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_prerequisiteid_foreign` FOREIGN KEY (`PrerequisiteID`) REFERENCES `courses` (`CourseID`);

--
-- Constraints for table `course_registrations`
--
ALTER TABLE `course_registrations`
  ADD CONSTRAINT `course_registrations_approvedby_foreign` FOREIGN KEY (`ApprovedBy`) REFERENCES `staff` (`StaffID`) ON DELETE SET NULL,
  ADD CONSTRAINT `course_registrations_sectionid_foreign` FOREIGN KEY (`SectionID`) REFERENCES `course_sections` (`SectionID`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_registrations_studentid_foreign` FOREIGN KEY (`StudentID`) REFERENCES `students` (`StudentID`) ON DELETE CASCADE;

--
-- Constraints for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD CONSTRAINT `course_sections_courseid_foreign` FOREIGN KEY (`CourseID`) REFERENCES `courses` (`CourseID`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_sections_instructorid_foreign` FOREIGN KEY (`InstructorID`) REFERENCES `staff` (`StaffID`) ON DELETE CASCADE;

--
-- Constraints for table `registration_logs`
--
ALTER TABLE `registration_logs`
  ADD CONSTRAINT `registration_logs_performedby_foreign` FOREIGN KEY (`PerformedBy`) REFERENCES `staff` (`StaffID`) ON DELETE SET NULL,
  ADD CONSTRAINT `registration_logs_registrationid_foreign` FOREIGN KEY (`RegistrationID`) REFERENCES `course_registrations` (`RegistrationID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
