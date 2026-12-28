-- For a database that was set up before 28 December 2026. Run once.
-- Only for a host where the site may not add tables itself; see README.txt.

ALTER TABLE admin_users
  ADD COLUMN role ENUM('admin', 'super_admin') NOT NULL DEFAULT 'admin' AFTER password_hash;

CREATE TABLE settings (
  name       VARCHAR(60)  NOT NULL,
  value      VARCHAR(255) NOT NULL,
  updated_at DATETIME     NOT NULL,
  PRIMARY KEY (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
