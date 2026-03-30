USE skillswap;

ALTER TABLE users
  ADD COLUMN bio VARCHAR(280) NULL AFTER credits,
  ADD COLUMN avatar_url VARCHAR(512) NULL AFTER bio;

