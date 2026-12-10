CREATE DATABASE IF NOT EXISTS school_library
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE school_library;

-- Librarian and approved/pending student accounts used for authentication.
-- Password values must be produced by PHP password_hash().
CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'librarian',
    student_id INT UNSIGNED NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    approval_status VARCHAR(10) NOT NULL DEFAULT 'approved',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_student_id (student_id),
    KEY idx_users_approval_status (role, approval_status, is_active),
    CONSTRAINT chk_users_role CHECK (role IN ('librarian', 'student')),
    CONSTRAINT chk_users_is_active CHECK (is_active IN (0, 1)),
    CONSTRAINT chk_users_approval_status
        CHECK (approval_status IN ('pending', 'approved', 'rejected')),
    CONSTRAINT chk_users_student_link
        CHECK (
            (role = 'librarian' AND student_id IS NULL)
            OR (role = 'student' AND student_id IS NOT NULL)
        )
) ENGINE=InnoDB
  DEFAULT CHARACTER SET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- Students are deactivated rather than deleted when they have transaction history.
CREATE TABLE students (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_number VARCHAR(30) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL,
    phone VARCHAR(30) NULL,
    department VARCHAR(100) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_students_student_number (student_number),
    UNIQUE KEY uq_students_email (email),
    KEY idx_students_is_active (is_active),
    CONSTRAINT chk_students_is_active CHECK (is_active IN (0, 1))
) ENGINE=InnoDB
  DEFAULT CHARACTER SET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

ALTER TABLE users
    ADD CONSTRAINT fk_users_student
        FOREIGN KEY (student_id) REFERENCES students (id)
        ON UPDATE CASCADE ON DELETE CASCADE;

-- available_copies is maintained atomically with borrowings by PDO transactions.
CREATE TABLE books (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    isbn VARCHAR(20) NOT NULL,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    publisher VARCHAR(150) NULL,
    publication_year SMALLINT UNSIGNED NULL,
    total_copies INT UNSIGNED NOT NULL DEFAULT 1,
    available_copies INT UNSIGNED NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_books_isbn (isbn),
    KEY idx_books_title (title),
    KEY idx_books_is_active (is_active),
    CONSTRAINT chk_books_total_copies CHECK (total_copies >= 1),
    CONSTRAINT chk_books_available_copies
        CHECK (available_copies <= total_copies),
    CONSTRAINT chk_books_publication_year
        CHECK (publication_year IS NULL OR publication_year BETWEEN 1000 AND 2100),
    CONSTRAINT chk_books_is_active CHECK (is_active IN (0, 1))
) ENGINE=InnoDB
  DEFAULT CHARACTER SET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- Borrowings is the associative entity between students and books.
-- RESTRICT foreign keys preserve borrowing history instead of cascading deletions.
CREATE TABLE borrowings (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    borrowed_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    due_date DATE NULL,
    returned_at TIMESTAMP NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'borrowed',
    is_student_request TINYINT(1) NOT NULL DEFAULT 0,
    fine_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    fine_paid_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    fine_assessed_at TIMESTAMP NULL,
    fine_daily_rate DECIMAL(10,2) NOT NULL DEFAULT 100.00,
    fine_paid_at TIMESTAMP NULL,
    created_by INT UNSIGNED NULL,
    returned_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_borrowings_student_status (student_id, status),
    KEY idx_borrowings_book_status (book_id, status),
    KEY idx_borrowings_due_status (due_date, status),
    KEY idx_borrowings_created_by (created_by),
    KEY idx_borrowings_returned_by (returned_by),
    KEY idx_borrowings_student_requests (is_student_request, status, created_at),
    CONSTRAINT fk_borrowings_student
        FOREIGN KEY (student_id) REFERENCES students (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_borrowings_created_by_request
        FOREIGN KEY (created_by) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_borrowings_returned_by
        FOREIGN KEY (returned_by) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_borrowings_status
        CHECK (status IN ('pending', 'borrowed', 'returned', 'rejected')),
    CONSTRAINT chk_borrowings_is_student_request CHECK (is_student_request IN (0, 1)),
    CONSTRAINT chk_borrowings_fine_nonnegative CHECK (fine_amount >= 0),
    CONSTRAINT chk_borrowings_fine_paid_nonnegative CHECK (fine_paid_amount >= 0),
    CONSTRAINT chk_borrowings_fine_payment_limit
        CHECK (fine_paid_amount <= fine_amount),
    CONSTRAINT chk_borrowings_fine_daily_rate
        CHECK (fine_daily_rate >= 0),
    CONSTRAINT chk_borrowings_due_date
        CHECK (due_date IS NULL OR
            (borrowed_at IS NOT NULL AND due_date >= DATE(borrowed_at))),
    CONSTRAINT chk_borrowings_request_state
        CHECK (
            (status IN ('pending', 'rejected') AND is_student_request = 1
                AND borrowed_at IS NULL AND due_date IS NULL AND created_by IS NULL
                AND returned_at IS NULL AND returned_by IS NULL)
            OR
            (status = 'borrowed' AND borrowed_at IS NOT NULL AND due_date IS NOT NULL
                AND created_by IS NOT NULL AND returned_at IS NULL AND returned_by IS NULL)
            OR
            (status = 'returned' AND borrowed_at IS NOT NULL AND due_date IS NOT NULL
                AND created_by IS NOT NULL AND returned_at IS NOT NULL AND returned_by IS NOT NULL)
        ),
    CONSTRAINT chk_borrowings_fine_state
        CHECK (
            (fine_amount = 0 AND fine_paid_amount = 0
                AND fine_assessed_at IS NULL AND fine_paid_at IS NULL)
            OR
            (fine_amount > 0 AND fine_assessed_at IS NOT NULL
                AND ((fine_paid_amount = 0 AND fine_paid_at IS NULL)
                    OR (fine_paid_amount > 0
                        AND fine_paid_amount < fine_amount
                        AND fine_paid_at IS NULL)
                    OR (fine_paid_amount = fine_amount
                        AND fine_paid_at IS NOT NULL)))
        )
) ENGINE=InnoDB
  DEFAULT CHARACTER SET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
