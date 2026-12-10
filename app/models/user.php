<?php

declare(strict_types=1);

final class UserModel extends BaseModel
{
    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, name, email, password_hash, role, is_active
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function registerStudentAccount(
        string $studentNumber,
        string $email,
        string $passwordHash
    ): bool {
        $this->db->beginTransaction();
        try {
            $lockClause = $this->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql'
                ? ' FOR UPDATE'
                : '';
            $studentQuery = $this->db->prepare(
                'SELECT id, name, email
                 FROM students
                 WHERE student_number = :student_number
                   AND email = :email
                   AND is_active = 1
                 LIMIT 1' . $lockClause
            );
            $studentQuery->execute([
                'student_number' => $studentNumber,
                'email' => $email,
            ]);
            $student = $studentQuery->fetch();
            if (!$student) {
                $this->db->rollBack();
                return false;
            }

            $existingAccount = $this->db->prepare(
                'SELECT id FROM users
                 WHERE email = :email OR student_id = :student_id
                 LIMIT 1'
            );
            $existingAccount->execute([
                'email' => $student['email'],
                'student_id' => $student['id'],
            ]);
            if ($existingAccount->fetchColumn() !== false) {
                $this->db->rollBack();
                return false;
            }

            $insert = $this->db->prepare(
                'INSERT INTO users
                    (name, email, password_hash, role, student_id, is_active, approval_status)
                 VALUES
                    (:name, :email, :password_hash, \'student\', :student_id, 0, \'pending\')'
            );
            $insert->execute([
                'name' => $student['name'],
                'email' => $student['email'],
                'password_hash' => $passwordHash,
                'student_id' => $student['id'],
            ]);
            $this->db->commit();
            return true;
        } catch (PDOException $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $errorInfo = $exception->errorInfo ?? [];
            $driver = $this->db->getAttribute(PDO::ATTR_DRIVER_NAME);
            $isMysqlDuplicate = $driver === 'mysql' &&
                ($errorInfo[0] ?? null) === '23000' &&
                (int) ($errorInfo[1] ?? 0) === 1062;
            $isSqliteDuplicate = $driver === 'sqlite' &&
                (int) ($errorInfo[1] ?? 0) === 19 &&
                str_contains((string) ($errorInfo[2] ?? ''), 'UNIQUE constraint failed');
            if ($isMysqlDuplicate || $isSqliteDuplicate) {
                return false;
            }
            throw $exception;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function findStudentForAuthentication(string $email): ?array
    {
        $statement = $this->db->prepare(
            'SELECT u.id, u.name, s.name AS student_name, u.email, u.password_hash,
                    u.role, u.student_id, u.is_active, u.approval_status,
                    s.student_number, s.department,
                    s.is_active AS student_is_active
             FROM users u
             LEFT JOIN students s ON s.id = u.student_id
             WHERE u.email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public function findActiveStudentSession(int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT u.id, s.name, u.email, u.role, u.student_id, u.is_active,
                    u.approval_status, s.student_number, s.department
             FROM users u
             JOIN students s ON s.id = u.student_id
             WHERE u.id = :id
               AND u.role = \'student\'
               AND u.approval_status = \'approved\'
               AND u.is_active = 1
               AND s.is_active = 1
             LIMIT 1'
        );
        $statement->execute(['id' => $userId]);
        $student = $statement->fetch();
        return $student ?: null;
    }

    public function pendingStudentRegistrations(): array
    {
        $statement = $this->db->query(
            'SELECT u.id, s.name, s.student_number, u.email, u.created_at
             FROM users u
             JOIN students s ON s.id = u.student_id
             WHERE u.role = \'student\'
               AND u.approval_status = \'pending\'
             ORDER BY u.created_at ASC, u.id ASC'
        );
        return $statement->fetchAll();
    }

    public function countPendingStudentRegistrations(): int
    {
        $statement = $this->db->query(
            'SELECT COUNT(*)
             FROM users
             WHERE role = \'student\' AND approval_status = \'pending\''
        );
        return (int) $statement->fetchColumn();
    }

    public function decidePendingStudentRegistration(int $userId, bool $approve): bool
    {
        if ($approve) {
            $statement = $this->db->prepare(
                'UPDATE users
                 SET approval_status = \'approved\', is_active = 1
                 WHERE id = :id
                   AND role = \'student\'
                   AND approval_status = \'pending\'
                   AND EXISTS (
                       SELECT 1 FROM students s
                       WHERE s.id = users.student_id AND s.is_active = 1
                   )'
            );
        } else {
            $statement = $this->db->prepare(
                'UPDATE users
                 SET approval_status = \'rejected\', is_active = 0
                 WHERE id = :id
                   AND role = \'student\'
                   AND approval_status = \'pending\''
            );
        }
        $statement->execute(['id' => $userId]);
        return $statement->rowCount() === 1;
    }

    public function registrationSchemaAvailable(): bool
    {
        if ($this->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $statement = $this->db->query(
                'SELECT COUNT(*) FROM pragma_table_info(\'users\')
                 WHERE name IN (\'student_id\', \'approval_status\')'
            );
        } else {
            $statement = $this->db->prepare(
                'SELECT COUNT(DISTINCT COLUMN_NAME)
                 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND TABLE_NAME = \'users\'
                   AND COLUMN_NAME IN (\'student_id\', \'approval_status\')'
            );
            $statement->execute();
        }
        return (int) $statement->fetchColumn() === 2;
    }
}