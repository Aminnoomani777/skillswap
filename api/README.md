# API Endpoints

All endpoints return JSON and are meant to be called from the frontend.

## Auth
- `POST /api/register.php`
  - Fields: `username`, `email`, `password`
  - Behavior: creates user, then starts a session (auto-login).

- `POST /api/login.php`
  - Fields: `email`, `password`
  - Behavior: verifies email + password, then starts a session.

- `GET /api/me.php`
  - Returns the current logged-in user (based on PHP session cookie).

- `POST /api/logout.php`
  - Ends the current session.

## Skills
- `GET /api/skills.php`
  - Optional query:
    - `limit` (default: 50, max: 100)
    - `q`, `category`, `level`, `sort` (server-side search is supported)
  - Returns: `{ success, data: { skills: [...] } }`

- `POST /api/skills.php`
  - Requires login
  - Fields:
    - `title`
    - `category`
    - `level` (`Beginner|Intermediate|Advanced`)
    - `price`
    - `description` (optional)
    - `time_slots` (JSON string array)

