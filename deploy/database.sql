-- Creates the website's two tables on the live MySQL database.
--
-- In cPanel: phpMyAdmin > click your database on the left > Import >
-- choose this file > Go. Safe to run more than once.
--
-- Matches the files in database/migrations/.

-- Newsletter subscribers: one row per email address.
CREATE TABLE IF NOT EXISTS `subscribers` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`       VARCHAR(150)    NOT NULL,
    `source_page` VARCHAR(255)    NULL,
    `created_at`  TIMESTAMP       NULL,
    `updated_at`  TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact form inquiries: a copy of every message, kept alongside the email.
-- `emailed` is 1 when the notification email went out, 0 when it failed.
CREATE TABLE IF NOT EXISTS `inquiries` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100)    NOT NULL,
    `email`      VARCHAR(150)    NOT NULL,
    `company`    VARCHAR(100)    NULL,
    `phone`      VARCHAR(30)     NULL,
    `services`   VARCHAR(700)    NULL,
    `budget`     VARCHAR(50)     NULL,
    `message`    TEXT            NOT NULL,
    `emailed`    TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP       NULL,
    `updated_at` TIMESTAMP       NULL,
    PRIMARY KEY (`id`),
    KEY `inquiries_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
