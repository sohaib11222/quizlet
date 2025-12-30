-- Add status column to flashcard_sets table if it doesn't exist
ALTER TABLE `flashcard_sets` 
ADD COLUMN IF NOT EXISTS `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending' AFTER `editable_by`;

-- Add index on status for better query performance
ALTER TABLE `flashcard_sets` 
ADD INDEX IF NOT EXISTS `idx_status` (`status`);

