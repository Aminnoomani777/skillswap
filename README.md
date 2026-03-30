# Skillswap (Vanilla PHP + MySQL)

This project is built with **vanilla PHP + MySQL** (no framework).

## What runs in this repository (current / working setup)

### Frontend (HTML/CSS/JS)
The actual website pages are located at the **project root**:
- `index.html`
- `learn.html`
- `teach.html`
- `auth.html`

Static assets:
- CSS: `css/styles.css`
- JS: `js/main.js` and `js/session-nav.js`
- Images: `assets/`

### Backend (API / PHP)
API endpoints are in `api/`:
- `api/login.php`
- `api/register.php`
- `api/me.php`
- `api/logout.php`
- `api/skills.php`

Shared backend code:
- DB config: `config/db.php`
- Helpers: `includes/helpers.php`

### Database
SQL files are in `database/`:
- `database/schema.sql` (full schema)
- `database/migration_add_skills.sql` (add the `skills` table)

## Legacy / unused directory

There is also a nested folder `skillswap/` (template/placeholder code).
It is **not used** by the running frontend pages and API endpoints at the project root.

Recommended: ignore it in the editor to avoid confusion.

