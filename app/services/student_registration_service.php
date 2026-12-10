<?php

declare(strict_types=1);

final class StudentRegistrationService
{
    public function __construct(private UserModel $users)
    {
    }

    public function register(array $input): array
    {
        [$data, $errors] = $this->validate($input);
        if ($errors) {
            return [$data, $errors, false];
        }

        $submitted = $this->submit($data);
        unset($data['password'], $data['password_confirmation']);
        return [$data, [], $submitted];
    }

    public function validate(array $input): array
    {
        $data = [
            'student_number' => trim($this->stringInput($input, 'student_number')),
            'email' => strtolower(trim($this->stringInput($input, 'email'))),
            'password' => $this->stringInput($input, 'password'),
            'password_confirmation' => $this->stringInput($input, 'password_confirmation'),
        ];
        $errors = [];

        if ($data['student_number'] === '') {
            $errors['student_number'] = 'Student registration number is required.';
        } elseif (strlen($data['student_number']) > 30) {
            $errors['student_number'] = 'Student registration number must be 30 characters or fewer.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif (strlen($data['email']) > 191) {
            $errors['email'] = 'Email address must be 191 characters or fewer.';
        }

        $passwordLength = strlen($data['password']);
        if ($passwordLength < 8 || $passwordLength > 72) {
            $errors['password'] = 'Password must be between 8 and 72 bytes.';
        }
        if ($data['password_confirmation'] !== $data['password']) {
            $errors['password_confirmation'] = 'Passwords do not match.';
        }

        if ($errors) {
            unset($data['password'], $data['password_confirmation']);
            return [$data, $errors];
        }
        return [$data, []];
    }

    private function stringInput(array $input, string $key): string
    {
        return is_string($input[$key] ?? null) ? $input[$key] : '';
    }

    public function submit(array $data): bool
    {
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
        if (!is_string($passwordHash)) {
            throw new RuntimeException('Unable to secure the student password.');
        }

        return $this->users->registerStudentAccount(
            $data['student_number'],
            $data['email'],
            $passwordHash
        );
    }
}
