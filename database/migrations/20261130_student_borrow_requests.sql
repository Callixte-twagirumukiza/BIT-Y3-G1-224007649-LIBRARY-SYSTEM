-- MariaDB 10.4 migration for student borrowing requests.
-- Back up the database before applying. This file is intentionally not run by the application.
-- The guard skips a fully applied migration and refuses a partial/unexpected schema.
SET @migration_applied := (
    SELECT
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'is_student_request') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'borrowed_at' AND IS_NULLABLE = 'YES') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'due_date' AND IS_NULLABLE = 'YES') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'created_by' AND IS_NULLABLE = 'YES') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
         WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND CONSTRAINT_NAME IN (
               'chk_borrowings_status', 'chk_borrowings_is_student_request',
               'chk_borrowings_due_date', 'chk_borrowings_request_state',
               'fk_borrowings_created_by_request'
           )) = 5
        AND
        (SELECT COUNT(*) FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND INDEX_NAME = 'idx_borrowings_student_requests') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
         WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND CONSTRAINT_NAME = 'chk_borrowings_return_state') = 0
);

SET @migration_pristine := (
    SELECT
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'is_student_request') = 0
        AND
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'borrowed_at' AND IS_NULLABLE = 'NO') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'due_date' AND IS_NULLABLE = 'NO') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND COLUMN_NAME = 'created_by' AND IS_NULLABLE = 'NO') = 1
        AND
        (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
         WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND CONSTRAINT_NAME IN (
               'chk_borrowings_status', 'chk_borrowings_due_date',
               'chk_borrowings_return_state', 'fk_borrowings_created_by'
           )) = 4
        AND
        (SELECT COUNT(*) FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings'
           AND INDEX_NAME = 'idx_borrowings_student_requests') = 0
);

SET @migration_sql := CASE
    WHEN DATABASE() <> 'school_library'
        THEN 'SELECT * FROM __student_borrow_requests_wrong_database'
    WHEN @migration_applied
        THEN 'SELECT ''Student borrowing request migration already applied'' AS migration_status'
    WHEN @migration_pristine
        THEN 'ALTER TABLE borrowings
            DROP CONSTRAINT chk_borrowings_status,
            DROP CONSTRAINT chk_borrowings_due_date,
            DROP CONSTRAINT chk_borrowings_return_state,
            DROP FOREIGN KEY fk_borrowings_created_by,
            MODIFY COLUMN borrowed_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
            MODIFY COLUMN due_date DATE NULL,
            MODIFY COLUMN created_by INT UNSIGNED NULL,
            ADD COLUMN is_student_request TINYINT(1) NOT NULL DEFAULT 0 AFTER status,
            ADD KEY idx_borrowings_student_requests (is_student_request, status, created_at),
            ADD CONSTRAINT fk_borrowings_created_by_request
                FOREIGN KEY (created_by) REFERENCES users (id)
                ON UPDATE CASCADE ON DELETE RESTRICT,
            ADD CONSTRAINT chk_borrowings_status
                CHECK (status IN (''pending'', ''borrowed'', ''returned'', ''rejected'')),
            ADD CONSTRAINT chk_borrowings_is_student_request
                CHECK (is_student_request IN (0, 1)),
            ADD CONSTRAINT chk_borrowings_due_date
                CHECK (due_date IS NULL OR
                    (borrowed_at IS NOT NULL AND due_date >= DATE(borrowed_at))),
            ADD CONSTRAINT chk_borrowings_request_state
                CHECK (
                    (status IN (''pending'', ''rejected'') AND is_student_request = 1
                        AND borrowed_at IS NULL AND due_date IS NULL AND created_by IS NULL
                        AND returned_at IS NULL AND returned_by IS NULL)
                    OR
                    (status = ''borrowed'' AND borrowed_at IS NOT NULL AND due_date IS NOT NULL
                        AND created_by IS NOT NULL AND returned_at IS NULL AND returned_by IS NULL)
                    OR
                    (status = ''returned'' AND borrowed_at IS NOT NULL AND due_date IS NOT NULL
                        AND created_by IS NOT NULL AND returned_at IS NOT NULL AND returned_by IS NOT NULL)
                )'
    ELSE 'SELECT * FROM __student_borrow_requests_schema_conflict'
END;

PREPARE student_borrow_requests_migration FROM @migration_sql;
EXECUTE student_borrow_requests_migration;
DEALLOCATE PREPARE student_borrow_requests_migration;
