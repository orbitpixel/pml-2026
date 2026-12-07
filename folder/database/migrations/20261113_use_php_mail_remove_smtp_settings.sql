INSERT INTO settings (setting_key, setting_value) VALUES
  ('mail_driver', 'log'),
  ('mail_from', 'no-reply@example.com'),
  ('mail_from_name', 'Subscription Store')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);

UPDATE settings
SET setting_value = 'php_mail'
WHERE setting_key = 'mail_driver' AND setting_value = 'smtp';

DELETE FROM settings
WHERE setting_key IN (
  'mail_host',
  'mail_port',
  'mail_user',
  'mail_password_encrypted',
  'mail_secure'
);
