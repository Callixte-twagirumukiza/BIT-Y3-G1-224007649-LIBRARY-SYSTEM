# Database and Submission Notes

## Four-table design

The current application schema consists of four tables:

- `users` stores librarian and student sign-in accounts. A student account can link to one `students` row through `student_id`.
- `students` stores student directory details and active status.
- `books` stores catalogue metadata and copy counts.
- `borrowings` links a student to a book and stores borrowing requests, loan/return state, fines and payment information.

Borrowing history is preserved with restrictive foreign keys for student, book and librarian references. Loan and stock changes are performed in database transactions. Student registrations and student borrowing requests use additional columns and statuses in these same tables; they do not add tables.

`database/schema.sql` describes the current four-table structure. It is intended for a new, empty `school_library` database. Do not import it over a database containing records or treat it as a migration.

## Seed safety and demo login

`database/seed.sql` is a demo fixture, not an upgrade script. It runs `TRUNCATE` on `borrowings`, `books`, `students` and `users`; those statements erase the rows in those tables. Use the seed only in an explicitly disposable database. Do not run it against an existing installation or any database whose records must be preserved.

The fixture uses synthetic student data and a non-working placeholder for the librarian password hash. Before using it in a disposable database, generate a hash locally with PHP's `password_hash()` and replace the placeholder. The matching private password should not be committed or shared. The demo account email is `librarian@school.test`.

## Historical migrations

The two files under `database/migrations` document upgrade steps for older database versions. The current schema already includes the registration and borrowing-request columns they introduce. Do not apply those migration files to a database created from the current `schema.sql`. An upgrade of an older populated database requires a verified backup and a schema-specific migration plan; neither migration was run during this preparation.

## Submission and deployment checks

- Set local database connection values in `config/app.php`; do not commit real credentials. Use a least-privilege database account and a strong password for any shared or deployed environment.
- Keep `app`, `config`, `database`, `docs` and `tests` outside Apache's public document root. The included access-control files are defense in depth, not a substitute for that deployment layout.
- Use HTTPS for deployed sessions. Session cookies are marked `HttpOnly` and `SameSite=Lax`; the `Secure` flag follows whether HTTPS is active.
- The application uses PHP password hashing/verification, prepared PDO statements, CSRF tokens on state-changing forms and role checks on protected routes. The `/test` and `/db-test` diagnostic routes also require librarian authentication.
- See `tests/test_plan.md` for the latest syntax, database and behavior-test status. Behavioral tests that change data must run against a separate disposable database.
