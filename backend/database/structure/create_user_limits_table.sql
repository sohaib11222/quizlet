-- Create user_limits table to store limits for different user roles
CREATE TABLE IF NOT EXISTS `user_limits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` enum('student','admin') NOT NULL DEFAULT 'student',
  `max_sets` int(11) NOT NULL DEFAULT 30,
  `max_folders` int(11) NOT NULL DEFAULT 10,
  `max_quizzes` int(11) NOT NULL DEFAULT 15,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default limits for students
INSERT INTO `user_limits` (`role`, `max_sets`, `max_folders`, `max_quizzes`) 
VALUES ('student', 30, 10, 15)
ON DUPLICATE KEY UPDATE `max_sets`=30, `max_folders`=10, `max_quizzes`=15;

-- Insert default limits for admins (teachers)
INSERT INTO `user_limits` (`role`, `max_sets`, `max_folders`, `max_quizzes`) 
VALUES ('admin', 100, 50, 75)
ON DUPLICATE KEY UPDATE `max_sets`=100, `max_folders`=50, `max_quizzes`=75;

