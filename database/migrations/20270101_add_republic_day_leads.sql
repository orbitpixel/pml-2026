CREATE TABLE IF NOT EXISTS republic_day_leads (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  campaign VARCHAR(64) NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(24) NOT NULL,
  company VARCHAR(150) NOT NULL DEFAULT '',
  service VARCHAR(32) NOT NULL,
  details TEXT NOT NULL,
  utm_source VARCHAR(32) NOT NULL DEFAULT '',
  utm_medium VARCHAR(32) NOT NULL DEFAULT '',
  consent_at DATETIME NOT NULL,
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_campaign_email (campaign, email),
  KEY campaign_submitted (campaign, submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
