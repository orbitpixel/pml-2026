-- Existing installations: run this once before deploying Google sign-in.
-- New installations already receive this column and index from database/schema.sql.
ALTER TABLE users
  ADD COLUMN google_subject VARCHAR(255) NULL AFTER password_hash,
  ADD UNIQUE KEY uq_users_google_subject (google_subject);
