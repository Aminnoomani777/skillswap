-- Run this if you already created the database from an older schema without `skills`.
-- user_id must match users.id (signed INT vs INT UNSIGNED). If #3780 persists, run:
--   SHOW CREATE TABLE users;
-- then set user_id to the same type as users.id.

USE skillswap;

CREATE TABLE IF NOT EXISTS skills (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL,
  level ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL DEFAULT 'Intermediate',
  price_per_hour INT UNSIGNED NOT NULL,
  description TEXT NULL,
  time_slots TEXT NULL,
  image_url VARCHAR(512) NOT NULL,
  duration VARCHAR(32) NOT NULL DEFAULT '1hr',
  rating DECIMAL(3, 2) NULL DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_skills_category (category),
  KEY idx_skills_level (level),
  KEY idx_skills_created (created_at),
  KEY idx_skills_user (user_id),
  CONSTRAINT fk_skills_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
