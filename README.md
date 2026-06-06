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
2. Create/import the database using `database/schema.sql`.
3. Copy `config/database.example.php` to `config/database.php`.
4. Confirm the constants match your local XAMPP database:
   - `DB_HOST=localhost`
   - `DB_USER=root`
   - `DB_PASS=`
   - `DB_NAME=clinicdesk_db`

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

## Submission Package

The bundled AdminLTE folder was reduced to only the files used by the app:

- `dist/css/adminlte.min.css`
- `dist/js/adminlte.min.js`
- `plugins/jquery/jquery.min.js`
- `plugins/bootstrap/js/bootstrap.bundle.min.js`
- `plugins/datatables/jquery.dataTables.min.js`
- `plugins/datatables-bs4/css/dataTables.bootstrap4.min.css`
- `plugins/datatables-bs4/js/dataTables.bootstrap4.min.js`
- `plugins/fontawesome-free/css/all.min.css`
- FontAwesome `.woff2` webfonts
- AdminLTE `LICENSE`

The submission zip excludes `.git`, local DB credentials, uploaded files, and the original instructions document.
