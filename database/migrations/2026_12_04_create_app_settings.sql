-- Run once against the selected Hostinger database when the existing
-- installation was created before the app_settings table was added.
CREATE TABLE IF NOT EXISTS `app_settings` (
    `setting_key`   VARCHAR(120) NOT NULL,
    `setting_value` VARCHAR(255) NOT NULL,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
