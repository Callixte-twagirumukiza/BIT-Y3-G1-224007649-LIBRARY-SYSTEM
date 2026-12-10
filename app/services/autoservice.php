<?php

declare(strict_types=1);

final class AuthService
{
    public function __construct(private UserModel $users)
    {
    }

    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail($email);

        if ($user === null ||
            (int) $user['is_active'] !== 1 ||
            $user['role'] !== 'librarian' ||
            !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'is_active' => 1,
        ];
    }

    public function authenticateStudent(string $email, string $password): ?array
    {
        $user = $this->users->findStudentForAuthentication($email);

        if ($user === null ||
            $user['role'] !== 'student' ||
            $user['approval_status'] !== 'approved' ||
            (int) $user['is_active'] !== 1 ||
            (int) $user['student_is_active'] !== 1 ||
            !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return [
            'id' => (int) $user['id'],
            'student_id' => (int) $user['student_id'],
            'name' => $user['student_name'],
            'email' => $user['email'],
            'role' => 'student',
            'is_active' => 1,
            'approval_status' => 'approved',
            'student_number' => $user['student_number'],
            'department' => $user['department'],
        ];
    }
}