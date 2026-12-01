-- Advanced Multi-Lesson Courses & Multi-Gateway Payments Schema

CREATE TABLE IF NOT EXISTS `course_lessons` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `course_id` INT(11) NOT NULL,
  `lesson_title` VARCHAR(255) NOT NULL,
  `lesson_type` ENUM('video','pdf','link') NOT NULL DEFAULT 'video',
  `content_url` VARCHAR(500) NOT NULL,
  `duration` VARCHAR(50) DEFAULT NULL,
  `is_free_preview` TINYINT(1) NOT NULL DEFAULT 0,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_course_order` (`course_id`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default Payment Gateway settings keys
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('pg_razorpay_enabled', '0', 'payment'),
('pg_razorpay_mode', 'test', 'payment'),
('pg_razorpay_key_id', '', 'payment'),
('pg_razorpay_key_secret', '', 'payment'),
('pg_razorpay_webhook_secret', '', 'payment'),

('pg_cashfree_enabled', '0', 'payment'),
('pg_cashfree_mode', 'sandbox', 'payment'),
('pg_cashfree_app_id', '', 'payment'),
('pg_cashfree_secret_key', '', 'payment'),
('pg_cashfree_webhook_secret', '', 'payment'),

('pg_phonepe_enabled', '0', 'payment'),
('pg_phonepe_mode', 'sandbox', 'payment'),
('pg_phonepe_merchant_id', '', 'payment'),
('pg_phonepe_salt_key', '', 'payment'),
('pg_phonepe_salt_index', '1', 'payment'),

('pg_paytm_enabled', '0', 'payment'),
('pg_paytm_mode', 'staging', 'payment'),
('pg_paytm_mid', '', 'payment'),
('pg_paytm_merchant_key', '', 'payment'),
('pg_paytm_website', 'WEBSTAGING', 'payment');
