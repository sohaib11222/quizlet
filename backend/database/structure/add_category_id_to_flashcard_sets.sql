-- Add category_id column to flashcard_sets table if it doesn't exist
ALTER TABLE `flashcard_sets` 
ADD COLUMN IF NOT EXISTS `category_id` int(11) DEFAULT NULL AFTER `editable_by`;

-- Add foreign key constraint (optional, can be added if categories table exists)
-- ALTER TABLE `flashcard_sets` 
-- ADD CONSTRAINT `fk_flashcard_sets_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

-- Add index on category_id for better query performance
ALTER TABLE `flashcard_sets` 
ADD INDEX IF NOT EXISTS `idx_category_id` (`category_id`);

