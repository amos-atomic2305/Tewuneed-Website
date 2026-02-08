-- Migration: Add timestamp columns to orders table
-- Run this SQL to add missing columns for order tracking

ALTER TABLE `orders` 
ADD COLUMN `shipped_at` datetime DEFAULT NULL AFTER `tracking_number`,
ADD COLUMN `delivered_at` datetime DEFAULT NULL AFTER `shipped_at`,
ADD COLUMN `completed_at` datetime DEFAULT NULL AFTER `delivered_at`;

-- Add index for better performance
ALTER TABLE `orders` ADD INDEX `idx_shipped_at` (`shipped_at`);
ALTER TABLE `orders` ADD INDEX `idx_delivered_at` (`delivered_at`);
ALTER TABLE `orders` ADD INDEX `idx_completed_at` (`completed_at`);
