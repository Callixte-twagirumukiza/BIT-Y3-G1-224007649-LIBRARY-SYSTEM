<?php

declare(strict_types=1);

final class StudentService
{
    public function __construct(private StudentModel $students)
    {
    }

    public function validate(array $input, ?int $exceptId = null): array
    {
        $data = [
            'student_number' => trim(request_string($input, 'student_number')),
            'name' => trim(request_string($input, 'name')),
            'email' => trim(request_string($input, 'email')),
            'phone' => trim(request_string($input, 'phone')),
            'department' => trim(request_string($input, 'department')),
            'is_active' => (($input['is_active'] ?? '1') === '1') ? 1 : 0,
        ];
        $errors = [];

        if ($data['student_number'] === '') {
            $errors['student_number'] = 'Student number is required.';
        } elseif (strlen($data['student_number']) > 30) {
            $errors['student_number'] = 'Student number must be 30 characters or fewer.';
        } elseif ($this->students->studentNumberExists($data['student_number'], $exceptId)) {
            $errors['student_number'] = 'This student number is already in use.';
        }

        if ($data['name'] === '') {
            $errors['name'] = 'Student name is required.';
        } elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'Student name must be 100 characters or fewer.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif (strlen($data['email']) > 191) {
            $errors['email'] = 'Email must be 191 characters or fewer.';
        } elseif ($this->students->emailExists($data['email'], $exceptId)) {
            $errors['email'] = 'This email is already in use.';
        } elseif ($this->students->accountEmailExists($data['email'], $exceptId)) {
            $errors['email'] = 'This email is already in use.';
        }

        if (strlen($data['phone']) > 30) {
            $errors['phone'] = 'Phone number must be 30 characters or fewer.';
        }
        if ($data['department'] === '') {
            $errors['department'] = 'Department is required.';
        } elseif (strlen($data['department']) > 100) {
            $errors['department'] = 'Department must be 100 characters or fewer.';
        }

        return [$data, $errors];
    }
}