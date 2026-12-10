# University of Butare Library Borrowing System

A PHP and MySQL web application for a school library. Librarians manage the catalogue, student records, borrowing and returns, fine payments, registration approvals and reports. Students can register, request books and review their borrowing history.

## Objectives

- Replace manual library records with a consistent digital catalogue and borrowing history.
- Help librarians manage inventory, student accounts, loan requests, returns and fines.
- Give students a self-service portal for book requests and borrowing history.
- Preserve borrowing records and keep book stock accurate through transactional updates.

## Technologies

- PHP 8.0 or later
- MySQL 8 or MariaDB 10.4 or later
- PDO with the `pdo_mysql` extension
- HTML5, CSS3 and vanilla JavaScript
- PHP sessions and JSON for the dashboard API

No frontend or PHP framework is used.

## Features

- Librarian login and student registration, sign-in and approval
- Student and book catalogue management
- Student book requests and librarian approval or rejection
- Borrowing, returns, inventory counts and overdue fines
- Dashboard statistics, searchable reports and an authenticated JSON API
- CSRF protection for state-changing forms

## Project structure

- `app/controllers`, `app/models`, `app/services` - request handling, database access and business rules
- `app/views` - pages and shared layouts
- `app/helpers`, `app/middleware` - escaping, session, CSRF and access-control helpers
- `config/app.php` - local application and database configuration
- `database/schema.sql` - current four-table schema
- `database/seed.sql` - optional demo fixtures for a disposable database
- `database/migrations` - historical upgrade scripts for older installations
- `public` - web entry point and static assets
- `tests/test_plan.md` - manual test plan and execution status
- `docs` - database and submission notes

The database has exactly four tables: `users`, `students`, `books` and `borrowings`. See [docs/database-and-submission.md](docs/database-and-submission.md) for their relationships and safe database setup notes.

## Installation (XAMPP)

1. Install XAMPP with PHP 8.0+ and the `pdo_mysql` extension enabled.
2. Place the project at `C:\xampp\htdocs\library-system`.
3. Start Apache and MySQL from the XAMPP control panel.
4. For a **new, empty local database only**, import `database/schema.sql` using phpMyAdmin. It creates/selects `school_library` and creates the four tables.
5. Configure the local connection settings in `config/app.php`. Keep real credentials out of source control; use a restricted database account and a non-empty password outside a disposable local environment.
6. Open `http://127.0.0.1/library-system/public/`.

### Demo account

The optional seed fixture creates the librarian account `librarian@school.test`. Its password hash is intentionally a placeholder: choose a private local password, generate its hash with PHP `password_hash()`, and replace the placeholder in `database/seed.sql` before seeding a disposable database. Use that locally chosen password to sign in. The password is not included in this project documentation or source.

**Do not run the seed against an existing or valuable database.** It contains `TRUNCATE` statements for all four tables. Skip seeding when existing records must be preserved. See [docs/database-and-submission.md](docs/database-and-submission.md).

## Main routes

- `/login` - librarian login
- `/dashboard` - librarian dashboard
- `/students` - student management
- `/books` - book management
- `/borrowings` - borrowing and return management
- `/student/login` - student login
- `/student/books` - student book catalogue and requests
- `/reports` - borrowing and fine reports
- `/api/dashboard-stats` - authenticated JSON dashboard API
- `/logout` - POST-only logout

The diagnostic `/test` and `/db-test` routes require librarian authentication.

## Testing

See [tests/test_plan.md](tests/test_plan.md) for expected behavior and the latest run status. The project currently has no automated test framework. Do not run data-changing manual tests against a database whose records must be preserved; use a separate disposable database.

## Apache DocumentRoot note

For local development, the project can remain at `C:\xampp\htdocs\library-system` and run from `public/`. For deployment, configure Apache's `DocumentRoot` to the project's `public` directory and keep application code, configuration, SQL files, documentation and tests outside the web root. Use HTTPS and deployment-specific database credentials.
## Demonstration Video

Watch the project demonstration:

[▶ Watch Library System Demonstration](demonstration/library-system-demo.mp4)