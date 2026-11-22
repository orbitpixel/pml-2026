-- Adds a record-only refund state; refunds must already be processed by the payment provider.
ALTER TABLE orders
  MODIFY COLUMN status ENUM('pending','paid','failed','cancelled','refunded') NOT NULL DEFAULT 'pending';

ALTER TABLE payments
  MODIFY COLUMN status ENUM('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
  ADD COLUMN refund_reference VARCHAR(100) NULL AFTER raw_response,
  ADD COLUMN refunded_at DATETIME NULL AFTER refund_reference;
