# Database Notes

This project expects a MySQL database named `skillswap`.

## Core SQL

- `database/schema.sql`
  - Creates the full schema (`users` + `skills`).

- `database/migration_add_skills.sql`
  - If you already created `users`, run this to add the `skills` table.

## Recommended flow
1. Ensure the database `skillswap` exists.
2. Import `database/schema.sql` (fresh install).
3. If you already had `users`, run `database/migration_add_skills.sql` instead.

