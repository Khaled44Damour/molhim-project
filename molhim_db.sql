-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 04 أغسطس 2026 الساعة 23:22
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `molhim_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `code_challenges`
--

CREATE TABLE `code_challenges` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `challenge_title` varchar(255) NOT NULL,
  `challenge_desc` text NOT NULL,
  `language` varchar(50) NOT NULL,
  `difficulty` varchar(50) DEFAULT 'مبتدئ',
  `status` varchar(50) DEFAULT 'قيد الحل',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `code_challenges`
--

INSERT INTO `code_challenges` (`id`, `user_id`, `challenge_title`, `challenge_desc`, `language`, `difficulty`, `status`, `created_at`) VALUES
(1, 2, 'ubjk', 'kjbkj', 'C++', 'مبتدئ', 'قيد الحل', '2026-08-04 18:34:31');

-- --------------------------------------------------------

--
-- بنية الجدول `code_snippets`
--

CREATE TABLE `code_snippets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `snippet_title` varchar(255) NOT NULL,
  `programming_language` varchar(50) NOT NULL,
  `code_content` text NOT NULL,
  `snippet_desc` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `code_snippets`
--

INSERT INTO `code_snippets` (`id`, `user_id`, `snippet_title`, `programming_language`, `code_content`, `snippet_desc`, `created_at`) VALUES
(1, 2, 'login', 'php', '<?php\r\nsession_start();\r\nrequire_once \'db.php\';\r\n\r\nif ($_SERVER[\'REQUEST_METHOD\'] == \'POST\') {\r\n    // استقبال الحقول بالأسماء الجديدة التي تستخدمها في صفحة index.php\r\n    $username = trim($_POST[\'user_login_xyz\']);\r\n    $password = $_POST[\'pass_login_xyz\'];\r\n\r\n    if (!empty($username) && !empty($password)) {\r\n        // البحث عن المستخدم في قاعدة البيانات (بواسطة اسم المستخدم أو البريد)\r\n        $stmt = $conn->prepare(\"SELECT * FROM users WHERE username = ? OR email = ?\");\r\n        $stmt->execute([$username, $username]);\r\n        $user = $stmt->fetch(PDO::FETCH_ASSOC);\r\n\r\n        if ($user && password_verify($password, $user[\'password\'])) {\r\n            // تسجيل الدخول ناجح - حفظ البيانات في الجلسة\r\n            $_SESSION[\'user_id\'] = $user[\'id\'];\r\n            $_SESSION[\'username\'] = $user[\'username\'];\r\n            \r\n            // تحويله مباشرة إلى لوحة التحكم dashboard.php\r\n            header(\"Location: dashboard.php\");\r\n            exit();\r\n        } else {\r\n            echo \"<script>alert(\'خطأ: اسم المستخدم أو كلمة المرور غير صحيحة!\'); window.location.href=\'index.php\';</script>\";\r\n            exit();\r\n        }\r\n    } else {\r\n        echo \"<script>alert(\'الرجاء ملء جميع الحقول!\'); window.location.href=\'index.php\';</script>\";\r\n        exit();\r\n    }\r\n}\r\n?>', 'كود تسجيل دخول المصباح', '2026-08-04 15:52:14');

-- --------------------------------------------------------

--
-- بنية الجدول `deadlines`
--

CREATE TABLE `deadlines` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `target_date` date NOT NULL,
  `category` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `deadlines`
--

INSERT INTO `deadlines` (`id`, `user_id`, `title`, `target_date`, `category`, `created_at`) VALUES
(4, 2, 'تسليم مشروع ويب 3 للدكتورة عفراء', '2026-08-20', 'مشروع ويب', '2026-08-04 19:16:27');

-- --------------------------------------------------------

--
-- بنية الجدول `english_tracker`
--

CREATE TABLE `english_tracker` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `word_or_term` varchar(255) NOT NULL,
  `meaning_arabic` text NOT NULL,
  `example_sentence` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'قيد التعلم',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `english_tracker`
--

INSERT INTO `english_tracker` (`id`, `user_id`, `word_or_term`, `meaning_arabic`, `example_sentence`, `status`, `created_at`) VALUES
(1, 2, 'open', 'افتح', 'open the door', 'قيد التعلم', '2026-08-04 15:56:07');

-- --------------------------------------------------------

--
-- بنية الجدول `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'نشط'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `projects`
--

INSERT INTO `projects` (`id`, `user_id`, `title`, `description`, `created_at`, `status`) VALUES
(1, 2, 'مشروع متجر الكتروني', 'عبارة عم مشروع يعرض منتجات', '2026-08-04 14:28:46', 'غير نشط'),
(2, 2, 'معمل', 'صناعة ادوات', '2026-08-04 14:29:11', 'غير نشط'),
(3, 2, 'صناعة سيارات', '0', '2026-08-04 14:29:33', 'نشط'),
(5, 2, 'شسيبشسيب', 'بشسيبشسيب', '2026-08-04 20:12:15', 'نشط'),
(6, 2, 'شسثب', 'سي', '2026-08-04 20:12:19', 'نشط'),
(7, 2, 'شسيبسيب', '', '2026-08-04 20:12:21', 'نشط'),
(8, 2, 'شسيبشسبشسيبشيسب', '', '2026-08-04 20:12:23', 'نشط'),
(9, 2, 'شسيبشسيب', '', '2026-08-04 20:12:25', 'نشط'),
(10, 2, 'اقف', '', '2026-08-04 20:12:27', 'نشط'),
(11, 2, 'ئسير', 'رير', '2026-08-04 20:26:35', 'نشط'),
(12, 2, 'c', 'c', '2026-08-04 21:20:04', 'نشط');

-- --------------------------------------------------------

--
-- بنية الجدول `study_resources`
--

CREATE TABLE `study_resources` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `resource_title` varchar(255) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `resource_desc` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `study_resources`
--

INSERT INTO `study_resources` (`id`, `user_id`, `resource_title`, `course_name`, `file_path`, `resource_desc`, `created_at`) VALUES
(1, 2, 'المحاضرة الاولى والثانية', 'بنية سحابية', 'uploads/1785860303_01_&_02_الفصل_الأول_والثاني_المبادئ_الأساسية_للحوسبة_السحابية_v1.pdf', '', '2026-08-04 16:18:23'),
(2, 2, 'المحاضرة السابعة', 'بنية سحابية', 'uploads/1785860653_07_الفصل_السابع_التقنية_الافتراضية_Virtualization_v1_0_2_pdf_.pdf', '', '2026-08-04 16:24:13'),
(3, 2, 'انكليزي (3-5)', 'English', 'uploads/1785860714_Unit 4_6-May-2026.docx', '', '2026-08-04 16:25:14');

-- --------------------------------------------------------

--
-- بنية الجدول `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_title` varchar(255) NOT NULL,
  `task_desc` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'قيد التنفيذ',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `task_title`, `task_desc`, `status`, `created_at`) VALUES
(8, 6, 'v', 'v', 'مكتملة', '2026-08-04 20:34:46');

-- --------------------------------------------------------

--
-- بنية الجدول `troubleshooting_log`
--

CREATE TABLE `troubleshooting_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `error_title` varchar(255) NOT NULL,
  `error_description` text NOT NULL,
  `solution` text NOT NULL,
  `technology` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `troubleshooting_log`
--

INSERT INTO `troubleshooting_log` (`id`, `user_id`, `error_title`, `error_description`, `solution`, `technology`, `created_at`) VALUES
(1, 2, 'خطأ sentax', 'يريد استدعاء الOpgect', 'استعيتها', 'js', '2026-08-04 15:46:24');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'khaled', 'khaled2004@gmail.com', '$2y$10$B/SxRyK9HGDGKPidZWiBB.DeXdhCkYVK/XvQyVMpovDrxJyolaEYG', '2026-08-04 13:44:01'),
(2, 'khaled1', 'khaled1@gmail.com', '$2y$10$37MeTfvD0whk2lbKmnvLfuPkojBtz5yDxty9Z1VFoe411wVFlFMai', '2026-08-04 13:45:27'),
(3, 'kh', 'kj@gmail.com', '$2y$10$P6ucyaJgJSsmnZ.JPQqcEel/ooyMReCjqI/2p6zo1YfmCvTQpSOjK', '2026-08-04 13:53:31'),
(4, 's', 'ss@gmail.com', '$2y$10$/SUkjkV7qAtDRR2slQNPAuRU9QkEHR3sER7jqELwLr5tG3yKrKGuW', '2026-08-04 19:25:33'),
(5, 'khelo', 'khelo@gmail.com', '$2y$10$Mk/WA1HHNL4dt39JCkj0WeEKgTnpPfNlcsZ5oIGGw1RT9Aj9rrhxy', '2026-08-04 20:20:06'),
(6, 'afraa', 'afraa@gmail.com', '$2y$10$uynToI0NXlC8wxPBzcM9eeAYcIUy.LetsU/CDQFtuyOfNEydWIxTy', '2026-08-04 20:32:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `code_challenges`
--
ALTER TABLE `code_challenges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `code_snippets`
--
ALTER TABLE `code_snippets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `deadlines`
--
ALTER TABLE `deadlines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `english_tracker`
--
ALTER TABLE `english_tracker`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `study_resources`
--
ALTER TABLE `study_resources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `troubleshooting_log`
--
ALTER TABLE `troubleshooting_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `code_challenges`
--
ALTER TABLE `code_challenges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `code_snippets`
--
ALTER TABLE `code_snippets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `deadlines`
--
ALTER TABLE `deadlines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `english_tracker`
--
ALTER TABLE `english_tracker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `study_resources`
--
ALTER TABLE `study_resources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `troubleshooting_log`
--
ALTER TABLE `troubleshooting_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `code_snippets`
--
ALTER TABLE `code_snippets`
  ADD CONSTRAINT `code_snippets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `deadlines`
--
ALTER TABLE `deadlines`
  ADD CONSTRAINT `deadlines_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `english_tracker`
--
ALTER TABLE `english_tracker`
  ADD CONSTRAINT `english_tracker_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `study_resources`
--
ALTER TABLE `study_resources`
  ADD CONSTRAINT `study_resources_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `troubleshooting_log`
--
ALTER TABLE `troubleshooting_log`
  ADD CONSTRAINT `troubleshooting_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
