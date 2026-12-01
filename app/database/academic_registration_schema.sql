-- Academic Classes, Subjects, Batch Linking & Student Registration Approval Flow

CREATE TABLE IF NOT EXISTS `classes` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `class_name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `class_name` (`class_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subjects` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `class_id` INT(11) NOT NULL,
  `subject_name` VARCHAR(150) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `class_subject` (`class_id`, `subject_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `registration_requests` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `number` VARCHAR(20) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `dob` DATE DEFAULT NULL,
  `city` VARCHAR(100) DEFAULT NULL,
  `class_id` INT(11) DEFAULT NULL,
  `class_name` VARCHAR(100) DEFAULT NULL,
  `subjects_selected` VARCHAR(500) DEFAULT NULL,
  `batch_id` INT(11) DEFAULT NULL,
  `batch_name` VARCHAR(150) DEFAULT NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_remark` VARCHAR(255) DEFAULT NULL,
  `reviewed_by` INT(11) DEFAULT NULL,
  `reviewed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default Classes & Subjects if empty
INSERT IGNORE INTO `classes` (`class_name`, `description`, `display_order`, `is_active`) VALUES
('Class 9', 'Foundation CBSE', 1, 1),
('Class 10', 'Board Exam Preparation', 2, 1),
('Class 11', 'Commerce & Arts Stream', 3, 1),
('Class 12', 'Board + CUET Preparation', 4, 1);

INSERT IGNORE INTO `subjects` (`class_id`, `subject_name`, `is_active`)
SELECT id, 'Mathematics', 1 FROM `classes` WHERE `class_name` IN ('Class 9','Class 10')
UNION ALL
SELECT id, 'Science', 1 FROM `classes` WHERE `class_name` IN ('Class 9','Class 10')
UNION ALL
SELECT id, 'Social Science', 1 FROM `classes` WHERE `class_name` IN ('Class 9','Class 10')
UNION ALL
SELECT id, 'Economics', 1 FROM `classes` WHERE `class_name` IN ('Class 11','Class 12')
UNION ALL
SELECT id, 'Accountancy', 1 FROM `classes` WHERE `class_name` IN ('Class 11','Class 12')
UNION ALL
SELECT id, 'Business Studies', 1 FROM `classes` WHERE `class_name` IN ('Class 11','Class 12')
UNION ALL
SELECT id, 'Political Science', 1 FROM `classes` WHERE `class_name` IN ('Class 11','Class 12');
