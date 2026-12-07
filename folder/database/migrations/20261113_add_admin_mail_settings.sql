INSERT INTO settings (setting_key, setting_value) VALUES
  ('mail_driver', 'log'),
  ('mail_from', 'no-reply@example.com'),
  ('mail_from_name', 'Subscription Store')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);
