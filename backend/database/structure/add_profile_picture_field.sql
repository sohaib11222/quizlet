-- Add profile_picture field to users table
ALTER TABLE `users` 
ADD COLUMN `profile_picture` varchar(255) NULL AFTER `oauth_id`;

