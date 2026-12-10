<?php

declare(strict_types=1);

final class AuthMiddleware
{
    public static function librarian(): ?array
    {
        return require_librarian();
    }

    public static function student(): array
    {
        $student = authenticated_student();
        if ($student === null) {
            unset($_SESSION['student']);
            redirect('/library-system/public/student/login');
        }

        $currentAccount = (new UserModel())->findActiveStudentSession((int) $student['id']);
        if ($currentAccount === null) {
            unset($_SESSION['student']);
            redirect('/library-system/public/student/login');
        }

        $_SESSION['student'] = $currentAccount;
        return $currentAccount;
    }
}