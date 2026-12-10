<?php

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function book_cover_asset(string $isbn): string
{
    $normalizedIsbn = strtoupper(preg_replace('/[^0-9X]/', '', $isbn) ?? '');
    if ($normalizedIsbn === '') {
        return '/assets/images/book-cover.svg';
    }

    $imagesDirectory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR .
        'public' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images';
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $extension) {
        $filename = $normalizedIsbn . '.' . $extension;
        $coverPath = $imagesDirectory . DIRECTORY_SEPARATOR . 'book-covers' .
            DIRECTORY_SEPARATOR . $filename;
        if (is_file($coverPath)) {
            return '/assets/images/book-covers/' . $filename;
        }
    }

    return '/assets/images/book-cover.svg';
}

function request_string(array $input, string $key, string $default = ''): string
{
    $value = $input[$key] ?? null;
    return is_string($value) ? $value : $default;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function prepare_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' .
        esc(csrf_token()) . '">';
}

function csrf_is_valid(?string $token): bool
{
    return is_string($token) &&
        isset($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $token);
}

function authenticated_librarian(): ?array
{
    if (empty($_SESSION['librarian']) || !is_array($_SESSION['librarian'])) {
        return null;
    }

    $librarian = $_SESSION['librarian'];
    if (($librarian['role'] ?? null) !== 'librarian' ||
        (int) ($librarian['is_active'] ?? 0) !== 1) {
        return null;
    }

    return $librarian;
}

function require_librarian(): ?array
{
    $librarian = authenticated_librarian();
    if ($librarian === null) {
        redirect('/library-system/public/login');
    }

    return $librarian;
}

function authenticated_student(): ?array
{
    if (empty($_SESSION['student']) || !is_array($_SESSION['student'])) {
        return null;
    }

    $student = $_SESSION['student'];
    if (($student['role'] ?? null) !== 'student' ||
        ($student['approval_status'] ?? null) !== 'approved' ||
        (int) ($student['is_active'] ?? 0) !== 1 ||
        (int) ($student['student_id'] ?? 0) < 1) {
        return null;
    }

    return $student;
}

function require_student(): ?array
{
    $student = authenticated_student();
    if ($student === null) {
        redirect('/library-system/public/student/login');
    }

    return $student;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return $message;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return is_string($value) ? $value : null;
}