<?php

declare(strict_types=1);

final class BorrowingModel extends BaseModel
{
    public function listForStudent(int $studentId, int $limit, int $offset): array
    {
        $statement = $this->db->prepare(
            "SELECT b.id, b.borrowed_at, b.due_date, b.returned_at, b.status,
                    b.fine_amount, b.fine_paid_amount, b.fine_daily_rate,
                    b.fine_assessed_at, bk.title AS book_title, bk.isbn
             FROM borrowings b
             JOIN books bk ON bk.id = b.book_id
             WHERE b.student_id = :student_id
               AND b.status IN ('borrowed', 'returned')
             ORDER BY b.borrowed_at DESC, b.id DESC
             LIMIT :limit OFFSET :offset"
        );
        $statement->bindValue('student_id', $studentId, PDO::PARAM_INT);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function countForStudent(int $studentId): int
    {
        $statement = $this->db->prepare(
            "SELECT COUNT(*) FROM borrowings
             WHERE student_id = :student_id AND status IN ('borrowed', 'returned')"
        );
        $statement->execute(['student_id' => $studentId]);
        return (int) $statement->fetchColumn();
    }

    public function listRequestsForStudent(int $studentId): array
    {
        $statement = $this->db->prepare(
            "SELECT b.id, b.created_at AS requested_at, b.borrowed_at, b.due_date, b.status,
                    CASE WHEN b.status IN ('borrowed', 'returned') THEN 'approved'
                         ELSE b.status END AS request_status,
                    bk.title AS book_title, bk.isbn
             FROM borrowings b
             JOIN books bk ON bk.id = b.book_id
             WHERE b.student_id = :student_id AND b.is_student_request = 1
             ORDER BY b.created_at DESC, b.id DESC"
        );
        $statement->execute(['student_id' => $studentId]);
        return $statement->fetchAll();
    }

    public function listRequests(string $filter, int $limit, int $offset): array
    {
        [$condition, $params] = $this->requestFilter($filter);
        $statement = $this->db->prepare(
            "SELECT b.id, b.created_at AS requested_at, b.borrowed_at, b.due_date, b.status,
                    s.student_number, s.name AS student_name, s.email AS student_email,
                    bk.title AS book_title, bk.isbn, bk.available_copies
             FROM borrowings b
             JOIN students s ON s.id = b.student_id
             JOIN books bk ON bk.id = b.book_id
             WHERE b.is_student_request = 1" . $condition . "
             ORDER BY b.created_at DESC, b.id DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $statement->bindValue($key, $value, PDO::PARAM_STR);
        }
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function countRequests(string $filter = 'all'): int
    {
        [$condition, $params] = $this->requestFilter($filter);
        $statement = $this->db->prepare(
            'SELECT COUNT(*) FROM borrowings b
             WHERE b.is_student_request = 1' . $condition
        );
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    public function pendingRequestBookIds(int $studentId): array
    {
        $statement = $this->db->prepare(
            "SELECT book_id FROM borrowings
             WHERE student_id = :student_id
               AND is_student_request = 1 AND status = 'pending'"
        );
        $statement->execute(['student_id' => $studentId]);
        return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
    }

    private function requestFilter(string $filter): array
    {
        if ($filter === 'pending') {
            return [" AND b.status = 'pending'", []];
        }
        if ($filter === 'approved') {
            return [" AND b.status IN ('borrowed', 'returned')", []];
        }
        if ($filter === 'rejected') {
            return [" AND b.status = 'rejected'", []];
        }

        return ['', []];
    }

    public function list(string $filter = 'all', int $limit = 20, int $offset = 0, string $search = ''): array
    {
        [$where, $params] = $this->buildFilters($filter, $search);
        $statement = $this->db->prepare(
            'SELECT b.*, s.student_number, s.name AS student_name,
                    bk.title AS book_title, bk.isbn
             FROM borrowings b
             JOIN students s ON s.id=b.student_id
             JOIN books bk ON bk.id=b.book_id' . $where . '
             ORDER BY b.borrowed_at DESC, b.id DESC
             LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $key => $value) {
            $statement->bindValue($key, $value, PDO::PARAM_STR);
        }
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function count(string $filter = 'all', string $search = ''): int
    {
        [$where, $params] = $this->buildFilters($filter, $search);
        $statement = $this->db->prepare(
            'SELECT COUNT(*)
             FROM borrowings b
             JOIN students s ON s.id=b.student_id
             JOIN books bk ON bk.id=b.book_id' . $where
        );
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    private function buildFilters(string $filter, string $search): array
    {
        $conditions = ["b.status IN ('borrowed', 'returned')"];
        $params = [];
        if ($filter === 'current') {
            $conditions[] = "b.status='borrowed'";
        } elseif ($filter === 'returned') {
            $conditions[] = "b.status='returned'";
        } elseif ($filter === 'overdue') {
            $conditions[] = "b.status='borrowed' AND b.due_date < CURDATE()";
        }

        $search = trim($search);
        if ($search !== '') {
            $conditions[] = '(s.name LIKE :student_name OR s.student_number LIKE :student_number
                OR bk.title LIKE :book_title OR bk.isbn LIKE :book_isbn)';
            $match = '%' . $search . '%';
            $params = [
                'student_name' => $match,
                'student_number' => $match,
                'book_title' => $match,
                'book_isbn' => $match,
            ];
        }

        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $params];
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT b.*, s.student_number, s.name AS student_name, s.email AS student_email,
                    bk.title AS book_title, bk.isbn
             FROM borrowings b
             JOIN students s ON s.id=b.student_id
             JOIN books bk ON bk.id=b.book_id
             WHERE b.id=:id AND b.status IN (\'borrowed\', \'returned\')'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public function activeStudents(): array
    {
        $statement = $this->db->query(
            'SELECT id, student_number, name, department
             FROM students WHERE is_active=1 ORDER BY name'
        );
        return $statement->fetchAll();
    }

    public function activeBooks(): array
    {
        $statement = $this->db->query(
            'SELECT id, isbn, title, author, available_copies, total_copies
             FROM books WHERE is_active=1 AND available_copies>0 ORDER BY title'
        );
        return $statement->fetchAll();
    }

    public function refreshStudentOverdueFines(int $studentId, float $dailyRate): void
    {
        $statement = $this->db->prepare(
            "SELECT id, due_date, fine_amount, fine_paid_amount
             FROM borrowings
             WHERE student_id=:student_id AND status='borrowed'
             FOR UPDATE"
        );
        $statement->execute(['student_id' => $studentId]);
        $rows = $statement->fetchAll();

        foreach ($rows as $row) {
            $due = new DateTimeImmutable($row['due_date']);
            $today = new DateTimeImmutable('today');
            $days = max(0, (int) $due->diff($today)->format('%r%a'));
            if ($today <= $due) {
                continue;
            }

            $calculated = $days * $dailyRate;
            $preserved = (float) $row['fine_amount'];
            $fine = max($preserved, $calculated);
            $paid = (float) $row['fine_paid_amount'];
            $update = $this->db->prepare(
                'UPDATE borrowings
                 SET fine_amount=:fine_amount,
                     fine_assessed_at=COALESCE(fine_assessed_at, NOW()),
                     fine_daily_rate=:daily_rate,
                     fine_paid_at=:fine_paid_at
                 WHERE id=:id'
            );
            $update->execute([
                'fine_amount' => number_format($fine, 2, '.', ''),
                'daily_rate' => number_format($dailyRate, 2, '.', ''),
                'fine_paid_at' => $paid >= $fine ? date('Y-m-d H:i:s') : null,
                'id' => $row['id'],
            ]);
        }
    }

    public function createBorrowRequest(int $studentId, int $bookId, float $dailyRate): int
    {
        $this->db->beginTransaction();
        try {
            $this->lockApprovedStudentAccount($studentId);
            $this->assertBorrowingAllowed($studentId, $dailyRate);

            $duplicate = $this->db->prepare(
                "SELECT id FROM borrowings
                 WHERE student_id = :student_id AND book_id = :book_id
                   AND is_student_request = 1 AND status = 'pending'
                 FOR UPDATE"
            );
            $duplicate->execute(['student_id' => $studentId, 'book_id' => $bookId]);
            if ($duplicate->fetchColumn()) {
                throw new DomainException('You already have a pending request for this book.');
            }

            $book = $this->db->prepare(
                'SELECT id, is_active, available_copies
                 FROM books WHERE id = :id FOR UPDATE'
            );
            $book->execute(['id' => $bookId]);
            $bookRow = $book->fetch();
            if (!$bookRow || (int) $bookRow['is_active'] !== 1) {
                throw new DomainException('Only active books may be requested.');
            }
            if ((int) $bookRow['available_copies'] <= 0) {
                throw new DomainException('This book is no longer available to request.');
            }

            $insert = $this->db->prepare(
                'INSERT INTO borrowings
                 (student_id, book_id, borrowed_at, due_date, status, is_student_request,
                  fine_amount, fine_paid_amount, fine_assessed_at, fine_daily_rate,
                  fine_paid_at, created_by)
                 VALUES (:student_id, :book_id, NULL, NULL, \'pending\', 1,
                         0.00, 0.00, NULL, :daily_rate, NULL, NULL)'
            );
            $insert->execute([
                'student_id' => $studentId,
                'book_id' => $bookId,
                'daily_rate' => number_format($dailyRate, 2, '.', ''),
            ]);
            $requestId = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $requestId;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function approveBorrowRequest(int $requestId, int $librarianId, float $dailyRate): void
    {
        $this->db->beginTransaction();
        try {
            $request = $this->db->prepare(
                'SELECT id, student_id, book_id, status
                 FROM borrowings
                 WHERE id = :id AND is_student_request = 1
                 FOR UPDATE'
            );
            $request->execute(['id' => $requestId]);
            $row = $request->fetch();
            if (!$row) {
                throw new DomainException('Borrowing request not found.');
            }
            if ($row['status'] !== 'pending') {
                throw new DomainException('This request has already been decided.');
            }

            $this->lockApprovedStudentAccount((int) $row['student_id']);
            $this->assertBorrowingAllowed((int) $row['student_id'], $dailyRate);

            $book = $this->db->prepare(
                'SELECT id, is_active, available_copies
                 FROM books WHERE id = :id FOR UPDATE'
            );
            $book->execute(['id' => $row['book_id']]);
            $bookRow = $book->fetch();
            if (!$bookRow || (int) $bookRow['is_active'] !== 1) {
                throw new DomainException('This book is no longer active.');
            }
            if ((int) $bookRow['available_copies'] <= 0) {
                throw new DomainException('This book is no longer available. The request remains pending.');
            }

            $borrowedAt = new DateTimeImmutable('now');
            $dueDate = $borrowedAt->modify('+14 days')->format('Y-m-d');
            $activate = $this->db->prepare(
                "UPDATE borrowings
                 SET status = 'borrowed', borrowed_at = :borrowed_at, due_date = :due_date,
                     created_by = :created_by, fine_daily_rate = :daily_rate
                 WHERE id = :id AND is_student_request = 1 AND status = 'pending'"
            );
            $activate->execute([
                'borrowed_at' => $borrowedAt->format('Y-m-d H:i:s'),
                'due_date' => $dueDate,
                'created_by' => $librarianId,
                'daily_rate' => number_format($dailyRate, 2, '.', ''),
                'id' => $requestId,
            ]);
            if ($activate->rowCount() !== 1) {
                throw new DomainException('This request could not be approved.');
            }

            $updateBook = $this->db->prepare(
                'UPDATE books SET available_copies = available_copies - 1
                 WHERE id = :id AND available_copies > 0'
            );
            $updateBook->execute(['id' => $row['book_id']]);
            if ($updateBook->rowCount() !== 1) {
                throw new DomainException('This book is no longer available. The request remains pending.');
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function rejectBorrowRequest(int $requestId): void
    {
        $this->db->beginTransaction();
        try {
            $request = $this->db->prepare(
                'SELECT id, status
                 FROM borrowings
                 WHERE id = :id AND is_student_request = 1
                 FOR UPDATE'
            );
            $request->execute(['id' => $requestId]);
            $row = $request->fetch();
            if (!$row) {
                throw new DomainException('Borrowing request not found.');
            }
            if ($row['status'] !== 'pending') {
                throw new DomainException('Only pending requests can be rejected.');
            }

            $update = $this->db->prepare(
                "UPDATE borrowings
                 SET status = 'rejected'
                 WHERE id = :id AND is_student_request = 1 AND status = 'pending'"
            );
            $update->execute(['id' => $requestId]);
            if ($update->rowCount() !== 1) {
                throw new DomainException('This request could not be rejected.');
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    private function lockApprovedStudentAccount(int $studentId): void
    {
        $statement = $this->db->prepare(
            "SELECT s.id, s.is_active, u.is_active AS account_is_active, u.approval_status
             FROM students s
             JOIN users u ON u.student_id = s.id AND u.role = 'student'
             WHERE s.id = :student_id
             FOR UPDATE"
        );
        $statement->execute(['student_id' => $studentId]);
        $row = $statement->fetch();
        if (!$row || (int) $row['is_active'] !== 1 ||
            (int) $row['account_is_active'] !== 1 ||
            $row['approval_status'] !== 'approved') {
            throw new DomainException('An approved, active student account is required.');
        }
    }

    private function assertBorrowingAllowed(int $studentId, float $dailyRate): void
    {
        $this->refreshStudentOverdueFines($studentId, $dailyRate);

        $outstanding = $this->db->prepare(
            "SELECT COALESCE(SUM(fine_amount-fine_paid_amount),0)
             FROM borrowings
             WHERE student_id = :id AND status IN ('borrowed', 'returned')"
        );
        $outstanding->execute(['id' => $studentId]);
        if ((float) $outstanding->fetchColumn() > 0) {
            throw new DomainException('This student has an outstanding fine.');
        }

        $active = $this->db->prepare(
            "SELECT COUNT(*) FROM borrowings
             WHERE student_id = :id AND status = 'borrowed'"
        );
        $active->execute(['id' => $studentId]);
        if ((int) $active->fetchColumn() >= 3) {
            throw new DomainException('This student has reached the 3-book borrowing limit.');
        }
    }

    public function createBorrowing(int $studentId, int $bookId, int $librarianId, float $dailyRate): int
    {
        $this->db->beginTransaction();
        try {
            $student = $this->db->prepare(
                'SELECT id, is_active FROM students WHERE id=:id FOR UPDATE'
            );
            $student->execute(['id' => $studentId]);
            $studentRow = $student->fetch();
            if (!$studentRow || (int) $studentRow['is_active'] !== 1) {
                throw new DomainException('Only active students may borrow books.');
            }

            $this->assertBorrowingAllowed($studentId, $dailyRate);

            $book = $this->db->prepare(
                'SELECT id, is_active, available_copies, total_copies
                 FROM books WHERE id=:id FOR UPDATE'
            );
            $book->execute(['id' => $bookId]);
            $bookRow = $book->fetch();
            if (!$bookRow || (int) $bookRow['is_active'] !== 1) {
                throw new DomainException('Only active books may be borrowed.');
            }
            if ((int) $bookRow['available_copies'] <= 0) {
                throw new DomainException('This book has no available copies.');
            }

            $borrowedAt = new DateTimeImmutable('now');
            $dueDate = $borrowedAt->modify('+14 days')->format('Y-m-d');
            $insert = $this->db->prepare(
                'INSERT INTO borrowings
                 (student_id, book_id, borrowed_at, due_date, status,
                  fine_amount, fine_paid_amount, fine_assessed_at, fine_daily_rate,
                  fine_paid_at, created_by)
                 VALUES
                 (:student_id, :book_id, :borrowed_at, :due_date, \'borrowed\',
                  0.00, 0.00, NULL, :daily_rate, NULL, :created_by)'
            );
            $insert->execute([
                'student_id' => $studentId,
                'book_id' => $bookId,
                'borrowed_at' => $borrowedAt->format('Y-m-d H:i:s'),
                'due_date' => $dueDate,
                'daily_rate' => number_format($dailyRate, 2, '.', ''),
                'created_by' => $librarianId,
            ]);
            $borrowingId = (int) $this->db->lastInsertId();

            $update = $this->db->prepare(
                'UPDATE books
                 SET available_copies=available_copies-1
                 WHERE id=:id AND available_copies>0'
            );
            $update->execute(['id' => $bookId]);
            if ($update->rowCount() !== 1) {
                throw new DomainException('This book is no longer available.');
            }

            $this->db->commit();
            return $borrowingId;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function returnBorrowing(int $id, int $librarianId, float $dailyRate): void
    {
        $this->db->beginTransaction();
        try {
            $borrowing = $this->db->prepare(
                'SELECT id, book_id, due_date, status, fine_amount, fine_paid_amount
                 FROM borrowings WHERE id=:id FOR UPDATE'
            );
            $borrowing->execute(['id' => $id]);
            $row = $borrowing->fetch();
            if (!$row) {
                throw new DomainException('Borrowing record not found.');
            }
            if ($row['status'] !== 'borrowed') {
                throw new DomainException('This borrowing has already been returned.');
            }

            $book = $this->db->prepare(
                'SELECT id, available_copies, total_copies
                 FROM books WHERE id=:id FOR UPDATE'
            );
            $book->execute(['id' => $row['book_id']]);
            $bookRow = $book->fetch();
            if (!$bookRow) {
                throw new DomainException('Borrowed book not found.');
            }
            if ((int) $bookRow['available_copies'] >= (int) $bookRow['total_copies']) {
                throw new DomainException('Book stock is already inconsistent.');
            }

            $returnedAt = new DateTimeImmutable('today');
            $due = new DateTimeImmutable($row['due_date']);
            $overdueDays = $returnedAt > $due
                ? (int) $due->diff($returnedAt)->format('%r%a')
                : 0;
            $calculated = $overdueDays * $dailyRate;
            $fine = max((float) $row['fine_amount'], $calculated);
            $paid = (float) $row['fine_paid_amount'];
            $finePaidAt = $fine > 0 && $paid >= $fine
                ? $returnedAt->format('Y-m-d 23:59:59')
                : null;

            $updateBorrowing = $this->db->prepare(
                'UPDATE borrowings
                 SET returned_at=:returned_at, status=\'returned\', returned_by=:returned_by,
                     fine_amount=:fine_amount, fine_assessed_at=:fine_assessed_at,
                     fine_daily_rate=:daily_rate, fine_paid_at=:fine_paid_at
                 WHERE id=:id'
            );
            $updateBorrowing->execute([
                'returned_at' => $returnedAt->format('Y-m-d H:i:s'),
                'returned_by' => $librarianId,
                'fine_amount' => number_format($fine, 2, '.', ''),
                'fine_assessed_at' => $fine > 0 ? $returnedAt->format('Y-m-d H:i:s') : null,
                'daily_rate' => number_format($dailyRate, 2, '.', ''),
                'fine_paid_at' => $finePaidAt,
                'id' => $id,
            ]);

            $updateBook = $this->db->prepare(
                'UPDATE books SET available_copies=available_copies+1
                 WHERE id=:id AND available_copies<total_copies'
            );
            $updateBook->execute(['id' => $row['book_id']]);
            if ($updateBook->rowCount() !== 1) {
                throw new DomainException('Book stock could not be restored safely.');
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function recordPayment(int $id, float $amount): void
    {
        $this->db->beginTransaction();
        try {
            $statement = $this->db->prepare(
                'SELECT id, fine_amount, fine_paid_amount, fine_assessed_at
                 FROM borrowings WHERE id=:id FOR UPDATE'
            );
            $statement->execute(['id' => $id]);
            $row = $statement->fetch();
            if (!$row) {
                throw new DomainException('Borrowing record not found.');
            }

            $fine = (float) $row['fine_amount'];
            $paid = (float) $row['fine_paid_amount'];
            $outstanding = $fine - $paid;
            if ($fine <= 0 || $row['fine_assessed_at'] === null) {
                throw new DomainException('This borrowing has no assessed fine.');
            }
            if ($outstanding <= 0) {
                throw new DomainException('This fine is already fully paid.');
            }
            if ($amount <= 0) {
                throw new DomainException('Payment amount must be greater than zero.');
            }
            if ($amount > $outstanding) {
                throw new DomainException('Payment exceeds the outstanding balance.');
            }

            $newPaid = $paid + $amount;
            $fullyPaid = abs($newPaid - $fine) < 0.001;
            $update = $this->db->prepare(
                'UPDATE borrowings
                 SET fine_paid_amount=:paid,
                     fine_paid_at=:paid_at
                 WHERE id=:id'
            );
            $update->execute([
                'paid' => number_format($newPaid, 2, '.', ''),
                'paid_at' => $fullyPaid ? date('Y-m-d H:i:s') : null,
                'id' => $id,
            ]);
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}