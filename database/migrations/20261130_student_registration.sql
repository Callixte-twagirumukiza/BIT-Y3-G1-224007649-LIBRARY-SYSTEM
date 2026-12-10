-- MariaDB 10.4 migration for the existing school_library database.
-- Back up the database before applying. This file is intentionally not run by the application.
ALTER TABLE users
    DROP CONSTRAINT chk_users_role,
    ADD COLUMN student_id INT UNSIGNED NULL AFTER role,
    ADD COLUMN approval_status VARCHAR(10) NOT NULL DEFAULT 'approved' AFTER is_active,
    ADD UNIQUE KEY uq_users_student_id (student_id),
    ADD KEY idx_users_approval_status (role, approval_status, is_active),
    ADD CONSTRAINT chk_users_role
        CHECK (role IN ('librarian', 'student')),
    ADD CONSTRAINT chk_users_approval_status
        CHECK (approval_status IN ('pending', 'approved', 'rejected')),
    ADD CONSTRAINT chk_users_student_link
        CHECK (
            (role = 'librarian' AND student_id IS NULL)
            OR (role = 'student' AND student_id IS NOT NULL)
        ),
    ADD CONSTRAINT fk_users_student
        FOREIGN KEY (student_id) REFERENCES students (id)
        ON UPDATE CASCADE ON DELETE CASCADE;
