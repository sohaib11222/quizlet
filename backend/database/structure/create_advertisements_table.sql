-- Drop table if exists to avoid conflicts (comment out if you want to keep existing data)
-- DROP TABLE IF EXISTS `advertisements`;
-- DROP TABLE IF EXISTS `ad_placements`;

-- Create ad_placements table to define where ads can be placed
CREATE TABLE IF NOT EXISTS `ad_placements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `width` int(11) DEFAULT 728,
  `height` int(11) DEFAULT 90,
  `location` varchar(255) NOT NULL COMMENT 'Page location where ad appears',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `ad_placements` ADD UNIQUE KEY `unique_code` (`code`);

INSERT IGNORE INTO `ad_placements` (`name`, `code`, `description`, `width`, `height`, `location`) VALUES
('Dashboard Banner 1', 'dashboard_banner_1', 'Horizontal banner ad on dashboard (top)', 728, 90, 'dashboard.php'),
('Dashboard Banner 2', 'dashboard_banner_2', 'Horizontal banner ad on dashboard (middle)', 728, 90, 'dashboard.php'),
('Dashboard Banner 3', 'dashboard_banner_3', 'Horizontal banner ad on dashboard (bottom)', 728, 90, 'dashboard.php'),
('Subject Results Banner', 'subject_results_banner', 'Horizontal banner ad on subject results page', 728, 90, 'subject-results.php'),
('Test Page Banner', 'test_page_banner', 'Horizontal banner ad on test page', 728, 90, 'test.php'),
('Flashcard View Banner 1', 'flashcard_view_banner', 'Horizontal banner ad on flashcard view page (top)', 728, 90, 'flashcard-view.php'),
('Flashcard View Banner 2', 'flashcard_view_banner_2', 'Horizontal banner ad on flashcard view page (bottom)', 728, 90, 'flashcard-view.php'),
('Flashcards Page Banner 1', 'flashcards_banner_1', 'Horizontal banner ad on flashcards create page (top)', 728, 90, 'flashcards.php'),
('Flashcards Page Banner 2', 'flashcards_banner_2', 'Horizontal banner ad on flashcards create page (bottom)', 728, 90, 'flashcards.php'),
('Learn Page Banner', 'learn_page_banner', 'Horizontal banner ad on learn page (bottom)', 728, 90, 'learn.php'),
('Sidebar Ad', 'sidebar_ad', 'Vertical sidebar advertisement', 300, 250, 'sidebar');

CREATE TABLE IF NOT EXISTS `advertisements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `placement_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `link_url` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `clicks` int(11) DEFAULT 0,
  `impressions` int(11) DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `placement_id` (`placement_id`),
  KEY `created_by` (`created_by`),
  KEY `is_active` (`is_active`),
  CONSTRAINT `fk_ads_placement` FOREIGN KEY (`placement_id`) REFERENCES `ad_placements` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ads_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

