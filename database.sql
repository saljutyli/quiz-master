-- Quiz Master database
-- Import this file into an empty database (for example `quiz_master`) with phpMyAdmin.
-- All tables use utf8mb4 so Arabic text and emoji are stored correctly.
--
-- Demo accounts (password for both: Aa123)
--   Coach:   test@gmail.com
--   Trainee: tst@gmail.com

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
START TRANSACTION;

-- --------------------------------------------------------
-- Tables
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('trainee','coach') NOT NULL DEFAULT 'trainee',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `emailName` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Scenarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `difficulty` enum('easy','medium','hard') NOT NULL DEFAULT 'easy',
  `points` int(10) NOT NULL DEFAULT 10,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `scenario_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `order_no` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_questions_scenarios` (`scenario_id`),
  CONSTRAINT `fk_questions_scenarios` FOREIGN KEY (`scenario_id`) REFERENCES `Scenarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Choices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_id` int(11) NOT NULL,
  `choice_text` varchar(255) NOT NULL,
  `is_correct` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_choices_questions` (`question_id`),
  CONSTRAINT `fk_choices_questions` FOREIGN KEY (`question_id`) REFERENCES `Questions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `scenario_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `finished_at` datetime DEFAULT NULL,
  `passed` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_attempts_users` (`user_id`),
  KEY `fk_attempts_scenarios` (`scenario_id`),
  CONSTRAINT `fk_attempts_scenarios` FOREIGN KEY (`scenario_id`) REFERENCES `Scenarios` (`id`),
  CONSTRAINT `fk_attempts_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `Attempts_answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `attempt_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `choice_id` int(11) NOT NULL,
  `is_correct` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_answers_attempts` (`attempt_id`),
  KEY `fk_answers_questions` (`question_id`),
  KEY `fk_answers_choices` (`choice_id`),
  CONSTRAINT `fk_answers_attempts` FOREIGN KEY (`attempt_id`) REFERENCES `Attempts` (`id`),
  CONSTRAINT `fk_answers_choices` FOREIGN KEY (`choice_id`) REFERENCES `Choices` (`id`),
  CONSTRAINT `fk_answers_questions` FOREIGN KEY (`question_id`) REFERENCES `Questions` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Demo data
-- --------------------------------------------------------

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`) VALUES
(1, 'المدرب', 'test@gmail.com', '$2y$10$ElHU.GEc855c0OQDH5ZDl.BkKQYpgqSckGhGMIP2DUOA7HrNqg3tK', 'coach'),
(2, 'المتدرب', 'tst@gmail.com', '$2y$10$Qhk3RYGs9Mxu.CyJIzpLaedIIxQWXugFSigxylAs6TjRc1AKuPF7.', 'trainee');

INSERT INTO `Scenarios` (`id`, `title`, `description`, `difficulty`, `points`, `is_active`) VALUES
(1, 'المستوى: مبتدئ', 'بداية الفهم واختبار الأساسيات', 'easy', 10, 1),
(2, 'المستوى: متقدم', 'هل أنت جاهز لرفع المستوى وإثبات قدرتك؟', 'medium', 15, 1),
(3, 'المستوى: محترف', 'هل أنت جاهز للتحدي؟', 'hard', 20, 1);

INSERT INTO `Questions` (`id`, `scenario_id`, `question_text`, `order_no`) VALUES
(1, 1, 'ما هو HTML؟', 1),
(2, 1, 'أي وسم يُستخدم لإضافة رابط في الصفحة؟', 2),
(3, 1, 'ما وظيفة CSS؟', 3),
(4, 2, 'أي خاصية CSS تغيّر لون النص؟', 1),
(5, 2, 'ما دور JavaScript في صفحة الويب؟', 2),
(6, 2, 'أي طريقة ترسل بيانات النموذج داخل جسم الطلب بدل الرابط؟', 3),
(7, 3, 'أي دالة في PHP تبدأ الجلسة (Session)؟', 1),
(8, 3, 'ما أفضل طريقة لحماية الاستعلامات من حقن SQL عند استخدام PDO؟', 2),
(9, 3, 'أي أمر SQL يُستخدم لجلب البيانات من جدول؟', 3);

INSERT INTO `Choices` (`question_id`, `choice_text`, `is_correct`) VALUES
(1, 'لغة برمجة', 0),
(1, 'لغة ترميز لبناء هيكل صفحات الويب', 1),
(1, 'قاعدة بيانات', 0),
(1, 'خادم ويب', 0),
(2, '<link>', 0),
(2, '<a>', 1),
(2, '<href>', 0),
(2, '<url>', 0),
(3, 'تنسيق وتصميم الصفحات', 1),
(3, 'تخزين البيانات', 0),
(3, 'تشغيل الخادم', 0),
(3, 'إدارة الملفات', 0),
(4, 'background', 0),
(4, 'font-color', 0),
(4, 'color', 1),
(4, 'text-color', 0),
(5, 'تنسيق الألوان فقط', 0),
(5, 'إضافة التفاعل والمنطق للصفحة', 1),
(5, 'تخزين الصور', 0),
(5, 'إنشاء قاعدة البيانات', 0),
(6, 'GET', 0),
(6, 'POST', 1),
(6, 'HEAD', 0),
(6, 'LINK', 0),
(7, 'start_session()', 0),
(7, 'session_open()', 0),
(7, 'session_start()', 1),
(7, 'session_begin()', 0),
(8, 'دمج مدخلات المستخدم مباشرة في نص الاستعلام', 0),
(8, 'استخدام prepare() مع تمرير القيم في execute()', 1),
(8, 'إخفاء رسائل الخطأ فقط', 0),
(8, 'استخدام GET بدل POST', 0),
(9, 'INSERT', 0),
(9, 'UPDATE', 0),
(9, 'SELECT', 1),
(9, 'DELETE', 0);

COMMIT;
