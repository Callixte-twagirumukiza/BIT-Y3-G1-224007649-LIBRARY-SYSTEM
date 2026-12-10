<?php

declare(strict_types=1);

final class StudentModel extends BaseModel
{
    public function search(string $search, int $limit, int $offset): array
    {
        $search = trim($search);
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = ' WHERE (student_number LIKE :student_number_search OR name LIKE :name_search OR email LIKE :email_search OR department LIKE :department_search)';
            $match = '%' . $search . '%';
            $params = [
                'student_number_search' => $match,
                'name_search' => $match,
                'email_search' => $match,
                'department_search' => $match,
            ];
        }

        $params['limit'] = $limit;
        $params['offset'] = $offset;
        $statement = $this->db->prepare(
            'SELECT id, student_number, name, email, phone, department, is_active, created_at, updated_at
             FROM students' . $where . '
             ORDER BY name ASC
             LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $key => $value) {
            $statement->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->execute();
        return $statement->fetchAll();
    }

    public function count(string $search): int
    {
        $search = trim($search);
        $params = [];
        $where = '';
        if ($search !== '') {
            $where = ' WHERE (student_number LIKE :student_number_search OR name LIKE :name_search OR email LIKE :email_search OR department LIKE :department_search)';
            $match = '%' . $search . '%';
            $params = [
                'student_number_search' => $match,
                'name_search' => $match,
                'email_search' => $match,
                'department_search' => $match,
            ];
        }
        $statement = $this->db->prepare('SELECT COUNT(*) FROM students' . $where);
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM students WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO students (student_number, name, email, phone, department, is_active)
             VALUES (:student_number, :name, :email, :phone, :department, :is_active)'
        );
        $statement->execute([
            'student_number' => $data['student_number'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] !== '' ? $data['phone'] : null,
            'department' => $data['department'],
            'is_active' => $data['is_active'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $this->db->beginTransaction();
        try {
            $statement = $this->db->prepare(
                'UPDATE students
                 SET student_number=:student_number, name=:name, email=:email, phone=:phone,
                     department=:department, is_active=:is_active
                 WHERE id=:id'
            );
            $updated = $statement->execute([
                'id' => $id,
                'student_number' => $data['student_number'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] !== '' ? $data['phone'] : null,
                'department' => $data['department'],
                'is_active' => $data['is_active'],
            ]);

            if ($this->hasStudentAccountLinks()) {
                $account = $this->db->prepare(
                    'UPDATE users
                     SET name = :name, email = :email
                     WHERE student_id = :student_id'
                );
                $account->execute([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'student_id' => $id,
                ]);
            }

            $this->db->commit();
            return $updated;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function studentNumberExists(string $studentNumber, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM students WHERE student_number = :student_number';
        $params = ['student_number' => $studentNumber];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :except_id';
            $params['except_id'] = $exceptId;
        }
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM students WHERE email = :email';
        $params = ['email' => $email];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :except_id';
            $params['except_id'] = $exceptId;
        }
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    public function accountEmailExists(string $email, ?int $exceptStudentId = null): bool
    {
        if (!$this->hasStudentAccountLinks()) {
            return false;
        }

        $sql = 'SELECT COUNT(*) FROM users WHERE email = :email';
        $params = ['email' => $email];
        if ($exceptStudentId !== null) {
            $sql .= ' AND (student_id IS NULL OR student_id <> :student_id)';
            $params['student_id'] = $exceptStudentId;
        }
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    private function hasStudentAccountLinks(): bool
    {
        if ($this->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $statement = $this->db->query(
                'SELECT COUNT(*) FROM pragma_table_info(\'users\')
                 WHERE name = \'student_id\''
            );
        } else {
            $statement = $this->db->prepare(
                'SELECT COUNT(*)
                 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND TABLE_NAME = \'users\'
                   AND COLUMN_NAME = \'student_id\''
            );
            $statement->execute();
        }
        return (int) $statement->fetchColumn() === 1;
    }

    public function borrowingCount(int $id): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM borrowings WHERE student_id = :id');
        $statement->execute(['id' => $id]);
        return (int) $statement->fetchColumn();
    }

    public function deactivate(int $id): bool
    {
        $statement = $this->db->prepare('UPDATE students SET is_active=0 WHERE id=:id');
        return $statement->execute(['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM students WHERE id=:id');
        return $statement->execute(['id' => $id]);
    }
}