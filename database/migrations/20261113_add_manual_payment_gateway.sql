-- Allows admins to record verified offline/manual payments separately from gateway payments.
ALTER TABLE payments
  MODIFY COLUMN gateway ENUM('cashfree','razorpay','paypal','manual') NOT NULL;
