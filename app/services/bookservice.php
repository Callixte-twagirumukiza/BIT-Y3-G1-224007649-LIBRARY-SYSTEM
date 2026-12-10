<?php

declare(strict_types=1);

final class BookService
{
    public function __construct(private BookModel $books)
    {
    }

    public function validate(array $input, ?int $exceptId = null): array
    {
        $data = [
            'isbn' => trim(request_string($input, 'isbn')),
            'title' => trim(request_string($input, 'title')),
            'author' => trim(request_string($input, 'author')),
            'category' => trim(request_string($input, 'category')),
            'publisher' => trim(request_string($input, 'publisher')),
            'publication_year' => trim(request_string($input, 'publication_year')),
            'total_copies' => trim(request_string($input, 'total_copies')),
            'available_copies' => trim(request_string($input, 'available_copies')),
            'is_active' => (($input['is_active'] ?? '1') === '1') ? 1 : 0,
        ];
        $errors = [];

        if ($data['isbn'] === '') {
            $errors['isbn'] = 'ISBN is required.';
        } elseif (strlen($data['isbn']) > 20) {
            $errors['isbn'] = 'ISBN must be 20 characters or fewer.';
        } elseif ($this->books->isbnExists($data['isbn'], $exceptId)) {
            $errors['isbn'] = 'This ISBN is already in use.';
        }

        foreach (['title' => 'Title', 'author' => 'Author', 'category' => 'Category'] as $field => $label) {
            if ($data[$field] === '') {
                $errors[$field] = $label . ' is required.';
            }
        }

        $year = null;
        if ($data['publication_year'] !== '') {
            if (!preg_match('/^\d{4}$/', $data['publication_year'])) {
                $errors['publication_year'] = 'Publication year must be a four-digit year.';
            } else {
                $year = (int) $data['publication_year'];
                if ($year < 1000 || $year > 2100) {
                    $errors['publication_year'] = 'Publication year must be between 1000 and 2100.';
                }
            }
        }
        $data['publication_year'] = $year;

        $total = filter_var($data['total_copies'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $available = filter_var($data['available_copies'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($total === false) {
            $errors['total_copies'] = 'Total copies must be a whole number of at least 1.';
        }
        if ($available === false) {
            $errors['available_copies'] = 'Available copies must be a whole number of at least 0.';
        }
        if ($total !== false && $available !== false && $available > $total) {
            $errors['available_copies'] = 'Available copies cannot exceed total copies.';
        }

        $data['total_copies'] = $total === false ? null : (int) $total;
        $data['available_copies'] = $available === false ? null : (int) $available;

        if (strlen($data['publisher']) > 150) {
            $errors['publisher'] = 'Publisher must be 150 characters or fewer.';
        }

        return [$data, $errors];
    }
}