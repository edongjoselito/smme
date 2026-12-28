-- For a database that was set up before 28 December 2026. Run once.
-- New installs do not need this; database/smme.sql already includes it.

ALTER TABLE admin_users
  ADD COLUMN role ENUM('admin', 'super_admin') NOT NULL DEFAULT 'admin' AFTER password_hash;

CREATE TABLE settings (
  name       VARCHAR(60)  NOT NULL,
  value      VARCHAR(255) NOT NULL,
  updated_at DATETIME     NOT NULL,
  PRIMARY KEY (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
