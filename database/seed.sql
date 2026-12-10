USE school_library;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE borrowings;
TRUNCATE TABLE books;
TRUNCATE TABLE students;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- Replace this placeholder with a locally generated password_hash() value
-- before using this fixture in a disposable database.
INSERT INTO users (name, email, password_hash, role, is_active) VALUES
('Demo Librarian', 'librarian@school.test',
 'REPLACE_WITH_LOCAL_PASSWORD_HASH',
 'librarian', 1);

INSERT INTO students
(student_number, name, email, phone, department, is_active) VALUES
('DEMO-2026-001', 'Demo Student 01', 'student01@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-002', 'Demo Student 02', 'student02@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-003', 'Demo Student 03', 'student03@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-004', 'Demo Student 04', 'student04@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-005', 'Demo Student 05', 'student05@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-006', 'Demo Student 06', 'student06@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-007', 'Demo Student 07', 'student07@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-008', 'Demo Student 08', 'student08@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-009', 'Demo Student 09', 'student09@example.invalid', NULL, 'Demo Department', 1),
('DEMO-2026-010', 'Demo Student 10', 'student10@example.invalid', NULL, 'Demo Department', 1);

INSERT INTO books
(isbn, title, author, category, publisher, publication_year, total_copies, available_copies, is_active) VALUES
('9780131103627', 'The C Programming Language', 'Brian W. Kernighan and Dennis M. Ritchie', 'Computer Science', 'Prentice Hall', 1988, 3, 3, 1),
('9780201633610', 'Design Patterns', 'Erich Gamma et al.', 'Software Engineering', 'Addison-Wesley', 1994, 2, 2, 1),
('9780321127426', 'Patterns of Enterprise Application Architecture', 'Martin Fowler', 'Software Engineering', 'Addison-Wesley', 2002, 2, 1, 1),
('9780262033848', 'Introduction to Algorithms', 'Thomas H. Cormen et al.', 'Computer Science', 'MIT Press', 2009, 4, 4, 1),
('9780596007126', 'Head First Design Patterns', 'Eric Freeman and Elisabeth Robson', 'Computer Science', 'O''Reilly Media', 2004, 2, 2, 1),
('9780134685991', 'Effective Java', 'Joshua Bloch', 'Programming', 'Addison-Wesley', 2018, 3, 3, 1),
('9780134494166', 'Clean Architecture', 'Robert C. Martin', 'Software Engineering', 'Prentice Hall', 2017, 2, 1, 1),
('9780132350884', 'Clean Code', 'Robert C. Martin', 'Programming', 'Prentice Hall', 2008, 3, 3, 1),
('9780321356680', 'Effective Python', 'Brett Slatkin', 'Programming', 'Addison-Wesley', 2019, 2, 2, 1),
('9780135166307', 'Database System Concepts', 'Silberschatz, Korth, and Sudarshan', 'Databases', 'McGraw Hill', 2020, 3, 3, 1),
('9780321765723', 'The MySQL 8.0 Reference Manual', 'MySQL Documentation Team', 'Databases', 'Oracle', 2021, 2, 2, 1),
('9780134444321', 'A Guide to the Business Analysis Body of Knowledge', 'IIBA', 'Business', 'IIBA', 2015, 2, 2, 1),
('9780071836492', 'Project Management', 'David I. Cleland and Lewis R. Ireland', 'Management', 'McGraw Hill', 2014, 2, 1, 1),
('9780399563889', 'The Innovators', 'Walter Isaacson', 'Technology History', 'Simon and Schuster', 2014, 2, 2, 1),
('9780199227833', 'A Short History of Nearly Everything', 'Bill Bryson', 'Science', 'Oxford University Press', 2016, 2, 1, 1);

-- Six returned records and four currently borrowed records.
-- Seed availability values correspond to the four active loans.
INSERT INTO borrowings
(student_id, book_id, borrowed_at, due_date, returned_at, status,
 fine_amount, fine_paid_amount, fine_assessed_at, fine_daily_rate,
 fine_paid_at, created_by, returned_by) VALUES
-- Returned on time: no fine.
(1, 1, '2026-09-01 09:00:00', '2026-09-15', '2026-09-12 15:30:00', 'returned',
 0.00, 0.00, NULL, 100.00, NULL, 1, 1),
-- Returned after one overdue day: fully paid 100 RWF.
(2, 4, '2026-09-03 10:15:00', '2026-09-17', '2026-09-18 11:00:00', 'returned',
 100.00, 100.00, '2026-09-18 11:00:00', 100.00, '2026-09-20 12:00:00', 1, 1),
-- Other returned transactions returned on time: no fine.
(3, 6, '2026-09-05 13:20:00', '2026-09-19', '2026-09-19 16:45:00', 'returned',
 0.00, 0.00, NULL, 100.00, NULL, 1, 1),
(4, 10, '2026-09-08 08:40:00', '2026-09-22', '2026-09-21 14:10:00', 'returned',
 0.00, 0.00, NULL, 100.00, NULL, 1, 1),
(5, 14, '2026-09-10 11:25:00', '2026-09-24', '2026-09-23 10:30:00', 'returned',
 0.00, 0.00, NULL, 100.00, NULL, 1, 1),
(6, 2, '2026-09-12 14:00:00', '2026-09-26', '2026-09-25 17:20:00', 'returned',
 0.00, 0.00, NULL, 100.00, NULL, 1, 1),
-- Active and not overdue: no fine.
(7, 3, '2026-11-05 09:30:00', '2026-11-19', NULL, 'borrowed',
 0.00, 0.00, NULL, 100.00, NULL, 1, NULL),
(8, 7, '2026-11-07 10:45:00', '2026-11-21', NULL, 'borrowed',
 0.00, 0.00, NULL, 100.00, NULL, 1, NULL),
-- 13 days overdue: unpaid 1300 RWF.
(9, 13, '2026-10-25 12:10:00', '2026-11-08', NULL, 'borrowed',
 1300.00, 0.00, '2026-11-21 12:00:00', 100.00, NULL, 1, NULL),
-- 7 days overdue: 700 RWF assessed and 150 RWF partially paid.
(10, 15, '2026-11-10 15:00:00', '2026-11-14', NULL, 'borrowed',
 700.00, 150.00, '2026-11-21 12:00:00', 100.00, NULL, 1, NULL);