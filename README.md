# ClinicDesk (Core Scope)

ClinicDesk is a private, role-based clinic management dashboard built with pure PHP + MySQL + AdminLTE.

## Requirements

- XAMPP (Apache + MySQL)
- PHP from XAMPP (`C:\xampp\php\php.exe`)
- Browser

## Local URL

- `http://localhost/2026/ClinicDesk/`

## Project Structure

This project uses a front-controller architecture:

- `index.php` handles routing via `?page=...&action=...`
- `controllers/` handles request logic
- `models/` handles database queries (prepared statements)
- `views/` handles UI (AdminLTE partials)

## Database Setup

1. Open phpMyAdmin.
2. Import `database/schema.sql`.
3. Confirm database name is `clinicdesk_db`.

Seeded admin account:

- Email: `admin@clinic.local`
- Password: `Admin@1234`

## Security Controls Included

- Bcrypt password hashing (`password_hash`, `password_verify`)
- CSRF protection for POST forms
- Role checks in controller actions
- Prepared statements for database operations
- XSS-safe output (`htmlspecialchars` via helper `e()`)
- Upload validation:
  - Images via `getimagesize`
  - PDFs via `finfo`
- Prescription files are blocked from direct access (`public/uploads/prescriptions/.htaccess`)

## Notes

- `config/database.php` is git-ignored.
- Do not expose database credentials in commits.
- This implementation covers the core scope (not advanced challenge features).
