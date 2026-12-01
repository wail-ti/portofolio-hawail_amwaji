CREATE DATABASE IF NOT EXISTS portfolio_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE portfolio_db;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    entry_type ENUM('contact', 'comment') NOT NULL DEFAULT 'contact',
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    message TEXT NOT NULL,
    profile_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

SET @entry_type_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contact_messages'
      AND COLUMN_NAME = 'entry_type'
);
SET @entry_type_sql = IF(
    @entry_type_exists = 0,
    'ALTER TABLE contact_messages ADD COLUMN entry_type ENUM(''contact'', ''comment'') NOT NULL DEFAULT ''contact'' AFTER id',
    'SELECT 1'
);
PREPARE entry_type_statement FROM @entry_type_sql;
EXECUTE entry_type_statement;
DEALLOCATE PREPARE entry_type_statement;

SET @profile_image_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'contact_messages'
      AND COLUMN_NAME = 'profile_image'
);
SET @profile_image_sql = IF(
    @profile_image_exists = 0,
    'ALTER TABLE contact_messages ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL',
    'SELECT 1'
);
PREPARE profile_image_statement FROM @profile_image_sql;
EXECUTE profile_image_statement;
DEALLOCATE PREPARE profile_image_statement;
