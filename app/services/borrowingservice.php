<?php

declare(strict_types=1);

final class BorrowingService
{
    public function __construct(private float $dailyRate)
    {
    }

    public function overdueDays(array $borrowing): int
    {
        $due = new DateTimeImmutable($borrowing['due_date']);
        $applicable = $borrowing['status'] === 'returned' && $borrowing['returned_at']
            ? new DateTimeImmutable(substr((string) $borrowing['returned_at'], 0, 10))
            : new DateTimeImmutable('today');
        return $applicable > $due
            ? (int) $due->diff($applicable)->format('%r%a')
            : 0;
    }

    public function estimatedFine(array $borrowing): float
    {
        if ($borrowing['status'] === 'returned') {
            return (float) $borrowing['fine_amount'];
        }

        $dynamic = $this->overdueDays($borrowing) * (float) $borrowing['fine_daily_rate'];
        return max((float) $borrowing['fine_amount'], $dynamic);
    }

    public function fineState(array $borrowing): array
    {
        $fine = $this->estimatedFine($borrowing);
        $paid = (float) $borrowing['fine_paid_amount'];
        $outstanding = max(0.0, $fine - $paid);

        if ($fine <= 0) {
            $state = 'No fine';
        } elseif ($paid <= 0) {
            $state = 'Unpaid';
        } elseif ($outstanding > 0) {
            $state = 'Partially paid';
        } else {
            $state = 'Fully paid';
        }

        return [
            'fine' => $fine,
            'paid' => $paid,
            'outstanding' => $outstanding,
            'state' => $state,
        ];
    }

    public function validatePayment(string $amount, array $borrowing): array
    {
        $errors = [];
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', trim($amount))) {
            return [null, 'Enter a valid payment amount.'];
        }
        $payment = (float) $amount;
        $fine = $this->fineState($borrowing);
        if ($payment <= 0) {
            $errors[] = 'Payment amount must be greater than zero.';
        } elseif ($fine['fine'] <= 0) {
            $errors[] = 'This borrowing has no assessed fine.';
        } elseif ($fine['outstanding'] <= 0) {
            $errors[] = 'This fine is already fully paid.';
        } elseif ($payment > $fine['outstanding']) {
            $errors[] = 'Payment exceeds the outstanding balance.';
        }
        return [$errors ? null : $payment, $errors ? implode(' ', $errors) : null];
    }
}