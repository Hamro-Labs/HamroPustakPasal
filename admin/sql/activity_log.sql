-- Activity Log Table for Audit Trail
-- Run this SQL to create the activity_log table

CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_table_record` (`table_name`,`record_id`),
  KEY `idx_action` (`action`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add foreign key to users table if it exists
-- ALTER TABLE activity_log ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- Sample query to view recent activity
-- SELECT al.*, u.name as user_name 
-- FROM activity_log al 
-- LEFT JOIN users u ON al.user_id = u.id 
-- ORDER BY al.created_at DESC 
-- LIMIT 50;
