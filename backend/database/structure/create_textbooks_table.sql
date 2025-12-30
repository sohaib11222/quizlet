-- Create textbooks table
CREATE TABLE IF NOT EXISTS `textbooks` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `subject_id` INT(11) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `edition` VARCHAR(50) DEFAULT NULL,
    `isbn` VARCHAR(50) NOT NULL UNIQUE,
    `authors` TEXT DEFAULT NULL,
    `cover_image` VARCHAR(255) DEFAULT NULL,
    `description` TEXT DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_subject_id` (`subject_id`),
    INDEX `idx_isbn` (`isbn`),
    INDEX `idx_is_active` (`is_active`),
    CONSTRAINT `fk_textbooks_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create textbook_chapters table
CREATE TABLE IF NOT EXISTS `textbook_chapters` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `textbook_id` INT(11) NOT NULL,
    `chapter_number` INT(11) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `display_order` INT(11) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_textbook_id` (`textbook_id`),
    INDEX `idx_chapter_number` (`chapter_number`),
    CONSTRAINT `fk_textbook_chapters_textbook` FOREIGN KEY (`textbook_id`) REFERENCES `textbooks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create textbook_exercises table
CREATE TABLE IF NOT EXISTS `textbook_exercises` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `textbook_id` INT(11) NOT NULL,
    `chapter_id` INT(11) NOT NULL,
    `page_number` INT(11) NOT NULL,
    `exercise_name` VARCHAR(255) NOT NULL,
    `exercise_number` INT(11) DEFAULT NULL,
    `question` TEXT DEFAULT NULL,
    `rating` DECIMAL(3,1) DEFAULT 0.0,
    `ratings_count` INT(11) DEFAULT 0,
    `answered_date` VARCHAR(50) DEFAULT NULL,
    `is_verified` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_textbook_id` (`textbook_id`),
    INDEX `idx_chapter_id` (`chapter_id`),
    INDEX `idx_page_number` (`page_number`),
    CONSTRAINT `fk_textbook_exercises_textbook` FOREIGN KEY (`textbook_id`) REFERENCES `textbooks` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_textbook_exercises_chapter` FOREIGN KEY (`chapter_id`) REFERENCES `textbook_chapters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create textbook_solution_steps table
CREATE TABLE IF NOT EXISTS `textbook_solution_steps` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `exercise_id` INT(11) NOT NULL,
    `step_number` INT(11) NOT NULL,
    `content` TEXT NOT NULL,
    `display_order` INT(11) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_exercise_id` (`exercise_id`),
    INDEX `idx_step_number` (`step_number`),
    CONSTRAINT `fk_textbook_solution_steps_exercise` FOREIGN KEY (`exercise_id`) REFERENCES `textbook_exercises` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


