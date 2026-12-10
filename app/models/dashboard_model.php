<?php

declare(strict_types=1);

final class DashboardModel extends BaseModel
{
    public function statistics(): array
    {
        $activeStudents = (int) $this->db->query(
            'SELECT COUNT(*) FROM students WHERE is_active=1'
        )->fetchColumn();

        $bookStats = $this->db->query(
            'SELECT
                COUNT(*) AS active_books,
                COALESCE(SUM(available_copies),0) AS available_copies
             FROM books
             WHERE is_active=1'
        )->fetch();

        $borrowingStats = $this->db->query(
            "SELECT
                SUM(status='borrowed') AS currently_borrowed,
                SUM(status='returned') AS returned_books,
                SUM(status='borrowed' AND due_date<CURDATE()) AS overdue_books
             FROM borrowings"
        )->fetch();

        $fineStats = $this->db->query(
            'SELECT
                COALESCE(SUM(fine_amount),0) AS assessed_fines,
                COALESCE(SUM(fine_paid_amount),0) AS paid_fines,
                COALESCE(SUM(fine_amount-fine_paid_amount),0) AS outstanding_fines
             FROM borrowings
             WHERE status IN (\'borrowed\', \'returned\')'
        )->fetch();

        return [
            'active_students' => $activeStudents,
            'active_books' => (int) $bookStats['active_books'],
            'available_copies' => (int) $bookStats['available_copies'],
            'currently_borrowed' => (int) $borrowingStats['currently_borrowed'],
            'returned_books' => (int) $borrowingStats['returned_books'],
            'overdue_books' => (int) $borrowingStats['overdue_books'],
            'assessed_fines' => (float) $fineStats['assessed_fines'],
            'paid_fines' => (float) $fineStats['paid_fines'],
            'outstanding_fines' => (float) $fineStats['outstanding_fines'],
        ];
    }

    public function recentActivity(int $limit = 6): array
    {
        $statement = $this->db->prepare(
            'SELECT b.id,b.status,b.borrowed_at,b.due_date,b.returned_at,
                    s.student_number,s.name AS student_name,
                    bk.title AS book_title
             FROM borrowings b
             JOIN students s ON s.id=b.student_id
             JOIN books bk ON bk.id=b.book_id
             WHERE b.status IN (\'borrowed\', \'returned\')
             ORDER BY COALESCE(b.returned_at,b.borrowed_at) DESC,b.id DESC
             LIMIT :limit'
        );
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function report(array $filters, int $limit, int $offset): array
    {
        $where = ["b.status IN ('borrowed', 'returned')"];
        $params = [];

        if (($filters['student_id'] ?? '') !== '') {
            $where[] = 'b.student_id=:student_id';
            $params['student_id'] = (int) $filters['student_id'];
        }
        if (($filters['book_id'] ?? '') !== '') {
            $where[] = 'b.book_id=:book_id';
            $params['book_id'] = (int) $filters['book_id'];
        }
        if (($filters['status'] ?? '') !== '') {
            $where[] = 'b.status=:status';
            $params['status'] = (string) $filters['status'];
        }
        if (($filters['from_date'] ?? '') !== '') {
            $where[] = 'DATE(b.borrowed_at)>=:from_date';
            $params['from_date'] = (string) $filters['from_date'];
        }
        if (($filters['to_date'] ?? '') !== '') {
            $where[] = 'DATE(b.borrowed_at)<=:to_date';
            $params['to_date'] = (string) $filters['to_date'];
        }

        $fineStatus = (string) ($filters['fine_status'] ?? '');
        if ($fineStatus === 'no_fine') {
            $where[] = 'b.fine_amount=0';
        } elseif ($fineStatus === 'unpaid') {
            $where[] = 'b.fine_amount>0 AND b.fine_paid_amount=0';
        } elseif ($fineStatus === 'partial') {
            $where[] = 'b.fine_paid_amount>0 AND b.fine_paid_amount<b.fine_amount';
        } elseif ($fineStatus === 'paid') {
            $where[] = 'b.fine_amount>0 AND b.fine_paid_amount=b.fine_amount';
        } elseif ($fineStatus === 'outstanding') {
            $where[] = '(b.fine_amount-b.fine_paid_amount)>0';
        } elseif ($fineStatus === 'overdue') {
            $where[] = "b.status='borrowed' AND b.due_date<CURDATE()";
        }

        $sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $count = $this->db->prepare(
            'SELECT COUNT(*) FROM borrowings b' . $sqlWhere
        );
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $sql = 'SELECT b.id,b.student_id,b.book_id,b.borrowed_at,b.due_date,
                       b.returned_at,b.status,b.fine_amount,b.fine_paid_amount,
                       (b.fine_amount-b.fine_paid_amount) AS outstanding,
                       s.student_number,s.name AS student_name,
                       bk.title AS book_title,bk.isbn
                FROM borrowings b
                JOIN students s ON s.id=b.student_id
                JOIN books bk ON bk.id=b.book_id' . $sqlWhere . '
                ORDER BY b.borrowed_at DESC,b.id DESC
                LIMIT :limit OFFSET :offset';
        $statement = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $statement->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return [
            'rows' => $statement->fetchAll(),
            'total' => $total,
        ];
    }

    public function students(): array
    {
        $statement = $this->db->query(
            'SELECT id,student_number,name FROM students ORDER BY name'
        );
        return $statement->fetchAll();
    }

    public function books(): array
    {
        $statement = $this->db->query(
            'SELECT id,title,isbn FROM books ORDER BY title'
        );
        return $statement->fetchAll();
    }
}
