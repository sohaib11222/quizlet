-- Add OAuth support to users table
ALTER TABLE `users` 
ADD COLUMN `oauth_provider` varchar(50) NULL AFTER `password`,
ADD COLUMN `oauth_id` varchar(255) NULL AFTER `oauth_provider`,
MODIFY COLUMN `password` varchar(255) NULL;

-- Add index for OAuth lookups
ALTER TABLE `users` 
ADD INDEX `oauth_lookup` (`oauth_provider`, `oauth_id`);

