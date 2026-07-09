-- ============================================================================
--  Frank Ibrahim · Farmers Insurance — Database install
--  Run this in cPanel → phpMyAdmin (select the `insuranc_frank` database first,
--  then open the "SQL" tab, paste this whole file, and click "Go").
--  No terminal required.
-- ============================================================================

-- If your phpMyAdmin does not auto-select the database, uncomment the next line:
-- USE `insuranc_frank`;

CREATE TABLE IF NOT EXISTS `quote_submissions` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `coverage`          TEXT             NULL,   -- JSON array of selected coverage types
  `full_name`         VARCHAR(255)     NULL,
  `dob`               VARCHAR(40)      NULL,
  `email`             VARCHAR(255)     NULL,
  `phone`             VARCHAR(60)      NULL,
  `address`           VARCHAR(500)     NULL,
  `state`             VARCHAR(100)     NULL,
  `home_status`       VARCHAR(60)      NULL,
  `best_time`         VARCHAR(100)     NULL,
  `currently_insured` VARCHAR(20)      NULL,
  `current_carrier`   VARCHAR(255)     NULL,
  `drivers`           TEXT             NULL,
  `vehicles`          TEXT             NULL,
  `notes`             TEXT             NULL,
  `declaration_path`  VARCHAR(500)     NULL,   -- stored path (private storage)
  `declaration_name`  VARCHAR(255)     NULL,   -- original uploaded filename
  `ip_address`        VARCHAR(64)      NULL,
  `user_agent`        VARCHAR(500)     NULL,
  `created_at`        TIMESTAMP        NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP        NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
