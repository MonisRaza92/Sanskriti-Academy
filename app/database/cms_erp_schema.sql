-- CMS, CRM, and ERP Schema Extensions for Sanskriti Academy

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `teachers` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `designation` VARCHAR(150) DEFAULT NULL,
  `qualification` VARCHAR(255) DEFAULT NULL,
  `experience` VARCHAR(100) DEFAULT NULL,
  `subject` VARCHAR(150) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `category` VARCHAR(100) DEFAULT 'General',
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `toppers` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `student_name` VARCHAR(150) NOT NULL,
  `class_name` VARCHAR(100) DEFAULT NULL,
  `score` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) DEFAULT NULL,
  `exam_year` VARCHAR(20) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `quote` TEXT DEFAULT NULL,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notices` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `link` VARCHAR(500) DEFAULT NULL,
  `is_pinned` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `expires_at` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `class_interested` VARCHAR(100) DEFAULT NULL,
  `source` VARCHAR(50) NOT NULL DEFAULT 'website',
  `message` TEXT DEFAULT NULL,
  `status` ENUM('new','contacted','follow_up','enrolled','closed') NOT NULL DEFAULT 'new',
  `follow_up_date` DATE DEFAULT NULL,
  `admin_notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `enrollments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `course_id` INT(11) NOT NULL,
  `payment_id` INT(11) DEFAULT NULL,
  `status` ENUM('active','expired','cancelled') NOT NULL DEFAULT 'active',
  `enrolled_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_course` (`user_id`, `course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `batches` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `batch_name` VARCHAR(150) NOT NULL,
  `class_level` VARCHAR(50) DEFAULT NULL,
  `subject` VARCHAR(100) DEFAULT NULL,
  `teacher_id` INT(11) DEFAULT NULL,
  `timing` VARCHAR(100) DEFAULT NULL,
  `monthly_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `start_date` DATE DEFAULT NULL,
  `status` ENUM('active','completed','upcoming') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `student_batches` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `batch_id` INT(11) NOT NULL,
  `roll_no` VARCHAR(50) DEFAULT NULL,
  `joined_at` DATE DEFAULT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_batch` (`user_id`, `batch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `fee_invoices` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `invoice_no` VARCHAR(50) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `batch_id` INT(11) DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `discount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `due_amount` DECIMAL(10,2) NOT NULL,
  `due_date` DATE NOT NULL,
  `status` ENUM('pending','partial','paid','overdue') NOT NULL DEFAULT 'pending',
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_no` (`invoice_no`),
  KEY `idx_user_status` (`user_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `fee_transactions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `receipt_no` VARCHAR(50) NOT NULL,
  `invoice_id` INT(11) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `payment_mode` ENUM('cash','upi','bank_transfer','card','online') NOT NULL DEFAULT 'cash',
  `reference_no` VARCHAR(100) DEFAULT NULL,
  `collected_by` INT(11) DEFAULT NULL,
  `remarks` VARCHAR(255) DEFAULT NULL,
  `paid_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_no` (`receipt_no`),
  KEY `idx_invoice` (`invoice_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `fee_reminders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `invoice_id` INT(11) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `channel` ENUM('email','whatsapp','manual') NOT NULL DEFAULT 'whatsapp',
  `message` TEXT NOT NULL,
  `sent_by` INT(11) DEFAULT NULL,
  `sent_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `batch_id` INT(11) NOT NULL,
  `user_id` INT(11) NOT NULL,
  `attendance_date` DATE NOT NULL,
  `status` ENUM('present','absent','late') NOT NULL DEFAULT 'present',
  `marked_by` INT(11) DEFAULT NULL,
  `remarks` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `batch_user_date` (`batch_id`, `user_id`, `attendance_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL,
  `action` VARCHAR(150) NOT NULL,
  `details` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Site Settings Seed
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('institute_name', 'Sanskriti Academy', 'general'),
('institute_tagline', 'Delhi''s Best Coaching Academy for Commerce & Arts', 'general'),
('header_logo', 'assets/images/Logos/header-logo.jpg', 'general'),
('footer_logo', 'assets/images/Logos/header-logo.jpg', 'general'),
('favicon', 'assets/images/fav-icon.png', 'general'),
('primary_color', '#ff6600', 'theme'),
('secondary_color', '#1a237e', 'theme'),
('phone_1', '+91 7503287067', 'contact'),
('phone_2', '', 'contact'),
('whatsapp_number', '917503287067', 'contact'),
('whatsapp_enabled', '1', 'contact'),
('contact_email', 'support@sanskritiacademy.org', 'contact'),
('address', 'C-419, Block C, New Ashok Nagar, New Delhi', 'contact'),
('maps_url', 'https://maps.app.goo.gl/HtiziHcR5NBHVgWBA?g_st=awb', 'contact'),
('office_hours', 'Mon - Sat: 8:00 AM - 7:00 PM', 'contact'),
('instagram_url', 'https://www.instagram.com/sanskriti_academy01/profilecard/?igsh=YjV1b3F0djY2eG04', 'social'),
('youtube_url', 'https://tr.ee/xbmXOdnAS-', 'social'),
('facebook_url', '', 'social'),
('telegram_url', '', 'social'),
('hero_title', 'Empowering Students for 100% Board & Competitive Success', 'homepage'),
('hero_subtitle', 'Expert faculty for Class 11 & 12 Commerce and Arts with structured notes, regular tests, and personal mentorship.', 'homepage'),
('hero_cta_text', 'Explore Courses', 'homepage'),
('hero_cta_link', '?url=courses', 'homepage'),
('about_title', 'About Sanskriti Academy', 'homepage'),
('about_description', 'Sanskriti Academy is dedicated to delivering top-quality education in Commerce and Arts. We focus on result-oriented teaching with expert faculty.', 'homepage'),
('footer_copyright', '© 2026 Sanskriti Academy. All Rights Reserved.', 'general'),
('meta_description', 'Sanskriti Academy is one of the best coaching academies in Delhi, offering quality education and guidance for students preparing for competitive exams.', 'seo'),
('meta_keywords', 'Sanskriti Academy, Delhi coaching academy, Commerce coaching, Arts coaching', 'seo'),
('maintenance_mode', '0', 'seo');

-- Seed Existing Teachers
INSERT INTO `teachers` (`name`, `designation`, `qualification`, `experience`, `subject`, `bio`, `photo`, `display_order`, `is_active`)
SELECT * FROM (
  SELECT 'Rakesh Gupta' AS name, 'Founder & CEO' AS designation, 'B.COM, MA in Economics, NET, JRF' AS qualification, '9+ Years of Experience' AS experience, 'Economics' AS subject, 'Mr. Rakesh Gupta, Founder and CEO of Sanskriti Academy, is a dedicated Economics educator with 9+ years of experience. With qualifications like B.Com, M.A. in Economics, NET, and JRF, he has a proven track record of 100% results every year and is known for his clear, result-oriented teaching.' AS bio, 'assets/images/Teachers/RakeshGupta.jpg' AS photo, 1 AS display_order, 1 AS is_active
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `teachers` WHERE `name` = 'Rakesh Gupta');

INSERT INTO `teachers` (`name`, `designation`, `qualification`, `experience`, `subject`, `bio`, `photo`, `display_order`, `is_active`)
SELECT * FROM (
  SELECT 'Aman Singh' AS name, 'Co-Founder & Manager' AS designation, 'B.COM, M.COM, CA Intermediate' AS qualification, '5+ Years of Experience' AS experience, 'Accountancy & Commerce' AS subject, 'Mr. Aman Singh, Co-founder and Manager of Sanskriti Academy, is a dedicated educator with over 5 years of experience. With qualifications in B.Com, M.Com, and CA Intermediate, he has consistently delivered 100% results through his focused and practical teaching approach.' AS bio, 'assets/images/Teachers/AmanSingh.jpg' AS photo, 2 AS display_order, 1 AS is_active
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `teachers` WHERE `name` = 'Aman Singh');

-- Seed Existing FAQs
INSERT INTO `faqs` (`question`, `answer`, `category`, `display_order`, `is_active`)
SELECT * FROM (
  SELECT 'Who can join Sanskriti Academy?' AS question, 'We offer coaching for both Arts and Commerce stream students, especially for Class 11 & 12 subjects like Economics, Accountancy, and Business Studies.' AS answer, 'Admissions' AS category, 1 AS display_order, 1 AS is_active
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `faqs` WHERE `question` = 'Who can join Sanskriti Academy?');

INSERT INTO `faqs` (`question`, `answer`, `category`, `display_order`, `is_active`)
SELECT * FROM (
  SELECT 'Are classes available online or offline?' AS question, 'Currently, classes are conducted offline at our center in New Ashok Nagar, New Delhi, along with online courses and test series.' AS answer, 'Classes' AS category, 2 AS display_order, 1 AS is_active
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `faqs` WHERE `question` = 'Are classes available online or offline?');

INSERT INTO `faqs` (`question`, `answer`, `category`, `display_order`, `is_active`)
SELECT * FROM (
  SELECT 'How experienced are the teachers?' AS question, 'Mr. Rakesh Gupta, the Founder & CEO, has over 9 years of experience in teaching Economics. Mr. Aman Singh, the Co-founder & Manager, has over 5 years of experience in Commerce education.' AS answer, 'Faculty' AS category, 3 AS display_order, 1 AS is_active
) AS tmp WHERE NOT EXISTS (SELECT 1 FROM `faqs` WHERE `question` = 'How experienced are the teachers?');
