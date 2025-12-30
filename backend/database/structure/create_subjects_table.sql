-- Create subjects table for expert solutions
CREATE TABLE IF NOT EXISTS `subjects` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT,
    `icon` VARCHAR(50) DEFAULT 'bi-grid',
    `color` VARCHAR(7) DEFAULT '#3b82f6',
    `image` VARCHAR(255) DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `display_order` INT(11) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_slug` (`slug`),
    INDEX `idx_is_active` (`is_active`),
    INDEX `idx_display_order` (`display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default subjects
INSERT INTO `subjects` (`name`, `slug`, `description`, `icon`, `color`, `display_order`) VALUES
('Chemistry', 'chemistry', 'Chemistry textbooks and solutions', 'bi-flask', '#3b82f6', 1),
('Calculus', 'calculus', 'Calculus textbooks and solutions', 'bi-calculator', '#f59e0b', 2),
('Engineering', 'engineering', 'Engineering textbooks and solutions', 'bi-gear', '#14b8a6', 3),
('Linear Algebra', 'linear-algebra', 'Linear Algebra textbooks and solutions', 'bi-grid', '#a855f7', 4),
('Physics', 'physics', 'Physics textbooks and solutions', 'bi-lightning', '#ef4444', 5),
('Biology', 'biology', 'Biology textbooks and solutions', 'bi-flower1', '#10b981', 6),
('Languages', 'languages', 'Language learning textbooks and solutions', 'bi-chat-dots', '#ec4899', 7),
('Business', 'business', 'Business textbooks and solutions', 'bi-briefcase', '#6366f1', 8);

