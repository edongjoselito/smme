-- Names and photos of the admins. Run once, after 2026-12-28-super-admin-and-settings.sql.
-- Only for a host where the site may not add tables itself; see README.txt.

CREATE TABLE admin_profiles (
  admin_id  INT UNSIGNED NOT NULL,
  full_name VARCHAR(80)  NOT NULL DEFAULT '',
  -- A small square JPEG, made from whatever was uploaded.
  photo     MEDIUMBLOB   NULL,
  photo_at  DATETIME     NULL,
  PRIMARY KEY (admin_id),
  CONSTRAINT fk_profile_admin FOREIGN KEY (admin_id) REFERENCES admin_users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
