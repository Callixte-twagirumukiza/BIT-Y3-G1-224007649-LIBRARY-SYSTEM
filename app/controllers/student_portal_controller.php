<?php

declare(strict_types=1);

final class StudentPortalController extends BaseController
{
    public function dashboard(): void
    {
        $student = AuthMiddleware::student();
        $this->render('student/dashboard', [
            'title' => 'Student Dashboard',
            'student' => $student,
        ]);
    }

    public function availableBooks(): void
    {
        $student = AuthMiddleware::student();
        $books = new BookModel();
        $borrowings = new BorrowingModel();
        $page = max(1, (int) request_string($_GET, 'page', '1'));
        $perPage = 12;
        $total = $books->availableForStudentsCount();
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $this->render('student/books', [
            'title' => 'Available Books',
            'books' => $books->availableForStudents($perPage, ($page - 1) * $perPage),
            'page' => $page,
            'pages' => $pages,
            'pendingRequestBookIds' => $borrowings->pendingRequestBookIds((int) $student['student_id']),
            'success' => flash('student_borrowing_success'),
            'error' => flash('student_borrowing_error'),
        ]);
    }

    public function createBorrowRequest(): void
    {
        $student = AuthMiddleware::student();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('student_borrowing_error', 'The borrowing request was invalid.');
            redirect('/library-system/public/student/books');
        }

        $bookId = filter_var(request_string($_POST, 'book_id'), FILTER_VALIDATE_INT);
        if ($bookId === false || $bookId < 1) {
            flash('student_borrowing_error', 'Select a valid book to request.');
            redirect('/library-system/public/student/books');
        }

        try {
            (new BorrowingModel())->createBorrowRequest(
                (int) $student['student_id'],
                (int) $bookId,
                (float) $this->config['fine_daily_rate_rwf']
            );
            flash('student_borrowing_success', 'Your borrowing request was submitted for librarian review.');
        } catch (DomainException $exception) {
            flash('student_borrowing_error', $exception->getMessage());
        }

        redirect('/library-system/public/student/books');
    }

    public function borrowingHistory(): void
    {
        $student = AuthMiddleware::student();
        $borrowings = new BorrowingModel();
        $page = max(1, (int) request_string($_GET, 'page', '1'));
        $perPage = 12;
        $total = $borrowings->countForStudent((int) $student['student_id']);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $rows = $borrowings->listForStudent(
            (int) $student['student_id'],
            $perPage,
            ($page - 1) * $perPage
        );
        $fineService = new BorrowingService((float) $this->config['fine_daily_rate_rwf']);
        foreach ($rows as &$row) {
            $row['fine_details'] = $fineService->fineState($row);
        }
        unset($row);

        $this->render('student/borrowings', [
            'title' => 'Borrowing History',
            'borrowings' => $rows,
            'requests' => $borrowings->listRequestsForStudent((int) $student['student_id']),
            'page' => $page,
            'pages' => $pages,
        ]);
    }
}
