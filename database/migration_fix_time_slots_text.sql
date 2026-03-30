-- If you already created `skills` with a JSON column and MySQL complains, run this once:

USE skillswap;

ALTER TABLE skills MODIFY time_slots TEXT NULL;
