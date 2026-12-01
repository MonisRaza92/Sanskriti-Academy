-- Upgrade Schema for Parent/Student Multi-Child Accounts, Subject-Attached Batches & Doubts

ALTER TABLE `users`
  MODIFY COLUMN `role` ENUM('admin','user','parent','teacher') NOT NULL DEFAULT 'user';

-- Add username and parent_id to users if not present (handled safely in PHP/CLI)
-- CREATE TABLE student_doubts
CREATE TABLE IF NOT EXISTS `student_doubts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `subject_name` VARCHAR(150) DEFAULT NULL,
  `question` TEXT NOT NULL,
  `reply` TEXT DEFAULT NULL,
  `replied_by` INT(11) DEFAULT NULL,
  `status` ENUM('open','answered') NOT NULL DEFAULT 'open',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed sample subject-attached batches if batches table is empty
INSERT INTO `batches` (`batch_name`, `class_id`, `class_level`, `subject_id`, `subject`, `timing`, `monthly_fee`, `status`)
SELECT * FROM (
  SELECT 'Eco Morning Regular' AS batch_name, c.id AS class_id, c.class_name AS class_level, s.id AS subject_id, s.subject_name AS subject, '8:00 AM - 9:00 AM' AS timing, 1500.00 AS monthly_fee, 'active' AS status
  FROM classes c JOIN subjects s ON s.class_id = c.id
  WHERE c.class_name = 'Class 12' AND s.subject_name = 'Economics' LIMIT 1
) AS tmp1 WHERE NOT EXISTS (SELECT 1 FROM `batches` WHERE `batch_name` = 'Eco Morning Regular');

INSERT INTO `batches` (`batch_name`, `class_id`, `class_level`, `subject_id`, `subject`, `timing`, `monthly_fee`, `status`)
SELECT * FROM (
  SELECT 'Eco Evening Fast-Track' AS batch_name, c.id AS class_id, c.class_name AS class_level, s.id AS subject_id, s.subject_name AS subject, '5:00 PM - 6:30 PM' AS timing, 2000.00 AS monthly_fee, 'active' AS status
  FROM classes c JOIN subjects s ON s.class_id = c.id
  WHERE c.class_name = 'Class 12' AND s.subject_name = 'Economics' LIMIT 1
) AS tmp2 WHERE NOT EXISTS (SELECT 1 FROM `batches` WHERE `batch_name` = 'Eco Evening Fast-Track');

INSERT INTO `batches` (`batch_name`, `class_id`, `class_level`, `subject_id`, `subject`, `timing`, `monthly_fee`, `status`)
SELECT * FROM (
  SELECT 'Accounts Pro Batch' AS batch_name, c.id AS class_id, c.class_name AS class_level, s.id AS subject_id, s.subject_name AS subject, '4:00 PM - 5:00 PM' AS timing, 1600.00 AS monthly_fee, 'active' AS status
  FROM classes c JOIN subjects s ON s.class_id = c.id
  WHERE c.class_name = 'Class 12' AND s.subject_name = 'Accountancy' LIMIT 1
) AS tmp3 WHERE NOT EXISTS (SELECT 1 FROM `batches` WHERE `batch_name` = 'Accounts Pro Batch');
