ALTER TABLE orders
  MODIFY COLUMN gateway ENUM('cashfree','razorpay','paypal') NOT NULL,
  ADD COLUMN gateway_session_id VARCHAR(255) NULL AFTER gateway_order_id;

ALTER TABLE payments
  MODIFY COLUMN gateway ENUM('cashfree','razorpay','paypal','manual') NOT NULL;

UPDATE orders SET status = 'cancelled'
WHERE gateway = 'razorpay' AND status IN ('pending', 'failed');

INSERT INTO settings (setting_key, setting_value) VALUES
  ('cashfree_enabled', '1'),
  ('razorpay_enabled', '0')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
