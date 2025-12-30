-- Add image_path column to flashcards table if it doesn't exist
ALTER TABLE `flashcards` 
ADD COLUMN IF NOT EXISTS `image_path` varchar(500) DEFAULT NULL AFTER `definition`;

