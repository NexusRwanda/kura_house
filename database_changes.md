# Database Changes Documentation

This document tracks all modifications made to the original database schema.

## Original Schema
The original `database.sql` file provided the following tables:
- `users` - Admin credentials
- `events` - Event information
- `event_areas` - Event mapping areas
- `projects` - Project information
- `project_attachments` - Project document attachments
- `team_members` - Team member information
- `contacts` - Contact form submissions
- `password_resets` - Password reset tokens
- `media` - Media file management

## Modifications Made

### 1. Users Table
**Changes:**
- Added `role` column (ENUM: 'admin', 'super_admin') with default 'admin'
- Purpose: Support role-based authorization system

**Original:**
```sql
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `last_login` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Modified:**
```sql
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `role` ENUM('admin', 'super_admin') DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `last_login` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 2. Events Table
**Changes:**
- Added `slug` column (VARCHAR(255), UNIQUE) - URL-friendly identifier
- Added `description` column (TEXT) - Full description
- Changed `event_date` from DATETIME to DATE
- Added `event_time` column (TIME) - Separate time field
- Added `image` column (VARCHAR(255)) - Event image filename
- Added `status` column (ENUM: 'draft', 'published') with default 'draft'
- Added index on `status` column for better query performance

**Purpose:** Support SEO-friendly URLs, separate date/time, image management, and draft/publish workflow

**Original:**
```sql
CREATE TABLE `events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `event_date` DATETIME NOT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `summary` VARCHAR(512) DEFAULT NULL,
  `content` TEXT,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_events_date` (`event_date`),
  CONSTRAINT `fk_events_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Modified:**
```sql
CREATE TABLE `events` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `description` TEXT,
  `event_date` DATE NOT NULL,
  `event_time` TIME DEFAULT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('draft', 'published') DEFAULT 'draft',
  `summary` VARCHAR(512) DEFAULT NULL,
  `content` TEXT,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_events_date` (`event_date`),
  KEY `idx_events_status` (`status`),
  CONSTRAINT `fk_events_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 3. Projects Table
**Changes:**
- Added `slug` column (VARCHAR(255), UNIQUE) - URL-friendly identifier
- Added `description` column (TEXT) - Full description
- Added `category` column (VARCHAR(100)) - Project category
- Added `image` column (VARCHAR(255)) - Project image filename
- Added `status` column (ENUM: 'draft', 'published') with default 'draft'
- Added index on `status` column for better query performance

**Purpose:** Support SEO-friendly URLs, categorization, image management, and draft/publish workflow

**Original:**
```sql
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `summary` VARCHAR(512) DEFAULT NULL,
  `description` TEXT,
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'planned',
  `location` VARCHAR(255) DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_projects_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Modified:**
```sql
CREATE TABLE `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `description` TEXT,
  `category` VARCHAR(100) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('draft', 'published') DEFAULT 'draft',
  `summary` VARCHAR(512) DEFAULT NULL,
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_projects_status` (`status`),
  CONSTRAINT `fk_projects_user` FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 4. Team Members Table
**Changes:**
- Renamed `role` column to `position` (VARCHAR(150))
- Renamed `photo` column to `image` (VARCHAR(255))
- Removed `social_links` JSON column
- Added individual social media columns: `facebook`, `instagram`, `linkedin` (all VARCHAR(255))
- Added `email` column (VARCHAR(255))

**Purpose:** Simplify social media storage and add email field

**Original:**
```sql
CREATE TABLE `team_members` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `role` VARCHAR(150) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT,
  `social_links` JSON DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Modified:**
```sql
CREATE TABLE `team_members` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `position` VARCHAR(150) DEFAULT NULL,
  `bio` TEXT,
  `image` VARCHAR(255) DEFAULT NULL,
  `facebook` VARCHAR(255) DEFAULT NULL,
  `instagram` VARCHAR(255) DEFAULT NULL,
  `linkedin` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 5. Contacts Table
**Changes:**
- Added `phone` column (VARCHAR(50)) - Contact phone number

**Purpose:** Capture phone number from contact forms

**Original:**
```sql
CREATE TABLE `contacts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `subject` VARCHAR(255) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `is_read` TINYINT(1) DEFAULT 0,
  `handled_by` INT UNSIGNED DEFAULT NULL,
  CONSTRAINT `fk_contacts_user` FOREIGN KEY (`handled_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Modified:**
```sql
CREATE TABLE `contacts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `subject` VARCHAR(255) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `is_read` TINYINT(1) DEFAULT 0,
  `handled_by` INT UNSIGNED DEFAULT NULL,
  CONSTRAINT `fk_contacts_user` FOREIGN KEY (`handled_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 6. Settings Table (New)
**Changes:**
- Added new table for website settings

**Purpose:** Store website configuration settings

**New Table:**
```sql
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_name` VARCHAR(255) NOT NULL DEFAULT 'Kura House',
  `logo` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `about` TEXT DEFAULT NULL,
  `facebook` VARCHAR(255) DEFAULT NULL,
  `instagram` VARCHAR(255) DEFAULT NULL,
  `linkedin` VARCHAR(255) DEFAULT NULL,
  `youtube` VARCHAR(255) DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Default Data:**
```sql
INSERT INTO `settings` (`site_name`, `email`, `phone`, `address`, `facebook`, `instagram`, `linkedin`, `youtube`) 
VALUES ('Kura House', 'info@kurahouse.org', '+012 345 67890', 'Kigali - Rwanda', NULL, NULL, NULL, NULL);
```

## Migration Notes

If you have an existing database with the original schema, you can apply these changes using the following SQL commands:

```sql
-- Add role column to users
ALTER TABLE `users` ADD COLUMN `role` ENUM('admin', 'super_admin') DEFAULT 'admin' AFTER `is_active`;

-- Modify events table
ALTER TABLE `events` ADD COLUMN `slug` VARCHAR(255) NOT NULL UNIQUE AFTER `title`;
ALTER TABLE `events` ADD COLUMN `description` TEXT AFTER `slug`;
ALTER TABLE `events` CHANGE COLUMN `event_date` `event_date` DATE NOT NULL;
ALTER TABLE `events` ADD COLUMN `event_time` TIME DEFAULT NULL AFTER `event_date`;
ALTER TABLE `events` ADD COLUMN `image` VARCHAR(255) DEFAULT NULL AFTER `event_time`;
ALTER TABLE `events` ADD COLUMN `status` ENUM('draft', 'published') DEFAULT 'draft' AFTER `image`;
ALTER TABLE `events` ADD INDEX `idx_events_status` (`status`);

-- Modify projects table
ALTER TABLE `projects` ADD COLUMN `slug` VARCHAR(255) NOT NULL UNIQUE AFTER `title`;
ALTER TABLE `projects` ADD COLUMN `description` TEXT AFTER `slug`;
ALTER TABLE `projects` ADD COLUMN `category` VARCHAR(100) DEFAULT NULL AFTER `description`;
ALTER TABLE `projects` ADD COLUMN `image` VARCHAR(255) DEFAULT NULL AFTER `category`;
ALTER TABLE `projects` CHANGE COLUMN `status` `status` ENUM('draft', 'published') DEFAULT 'draft';
ALTER TABLE `projects` ADD INDEX `idx_projects_status` (`status`);

-- Modify team_members table
ALTER TABLE `team_members` CHANGE COLUMN `role` `position` VARCHAR(150) DEFAULT NULL;
ALTER TABLE `team_members` CHANGE COLUMN `photo` `image` VARCHAR(255) DEFAULT NULL;
ALTER TABLE `team_members` DROP COLUMN `social_links`;
ALTER TABLE `team_members` ADD COLUMN `facebook` VARCHAR(255) DEFAULT NULL AFTER `image`;
ALTER TABLE `team_members` ADD COLUMN `instagram` VARCHAR(255) DEFAULT NULL AFTER `facebook`;
ALTER TABLE `team_members` ADD COLUMN `linkedin` VARCHAR(255) DEFAULT NULL AFTER `instagram`;
ALTER TABLE `team_members` ADD COLUMN `email` VARCHAR(255) DEFAULT NULL AFTER `linkedin`;

-- Add phone column to contacts
ALTER TABLE `contacts` ADD COLUMN `phone` VARCHAR(50) DEFAULT NULL AFTER `email`;

-- Create settings table
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_name` VARCHAR(255) NOT NULL DEFAULT 'Kura House',
  `logo` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `about` TEXT DEFAULT NULL,
  `facebook` VARCHAR(255) DEFAULT NULL,
  `instagram` VARCHAR(255) DEFAULT NULL,
  `linkedin` VARCHAR(255) DEFAULT NULL,
  `youtube` VARCHAR(255) DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`site_name`, `email`, `phone`, `address`, `facebook`, `instagram`, `linkedin`, `youtube`) 
VALUES ('Kura House', 'info@kurahouse.org', '+012 345 67890', 'Kigali - Rwanda', NULL, NULL, NULL, NULL);
```

## Important Notes

1. **Slug Generation**: After adding slug columns, you'll need to generate slugs for existing records. This can be done via a PHP script or manually.

2. **Status Migration**: The original projects table had a `status` column with VARCHAR(50). This has been changed to ENUM('draft', 'published'). Existing values may need to be mapped appropriately.

3. **Social Links**: The team_members table previously used JSON for social links. This has been changed to individual columns. You'll need to migrate existing JSON data to the new columns.

4. **Backup**: Always backup your database before applying schema changes.

5. **Testing**: Test the migration on a development/staging environment before applying to production.
