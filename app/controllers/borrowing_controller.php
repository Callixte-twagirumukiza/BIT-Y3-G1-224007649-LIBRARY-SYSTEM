<?php

declare(strict_types=1);

final class BorrowingController extends BaseController
{
    private BorrowingModel $borrowings;
    private BorrowingService $service;

    public function __construct(array $config)
    {
        parent::__construct($config);
        $this->borrowings = new BorrowingModel();
        $this->service = new BorrowingService((float) $config['fine_daily_rate_rwf']);
    }

    public function index(): void
    {
        AuthMiddleware::librarian();
        $filter = request_string($_GET, 'filter', 'all');
        if (!in_array($filter, ['all', 'current', 'returned', 'overdue'], true)) {
            $filter = 'all';
        }
        $search = trim(request_string($_GET, 'search'));
        $page = max(1, (int) request_string($_GET, 'page', '1'));
        $perPage = 20;
        $total = $this->borrowings->count($filter, $search);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $rows = $this->borrowings->list($filter, $perPage, ($page - 1) * $perPage, $search);
        foreach ($rows as &$row) {
            $row['overdue_days'] = $this->service->overdueDays($row);
            $row['fine_details'] = $this->service->fineState($row);
        }
        unset($row);

        $this->render('borrowings/index', [
            'title' => 'Borrowings & Fines',
            'borrowings' => $rows,
            'filter' => $filter,
            'search' => $search,
            'page' => $page,
            'pages' => $pages,
            'per_page' => $perPage,
            'total' => $total,
            'success' => flash('borrowing_success'),
            'error' => flash('borrowing_error'),
        ]);
    }

    public function requests(): void
    {
        AuthMiddleware::librarian();
        $filter = request_string($_GET, 'filter', 'all');
        if (!in_array($filter, ['all', 'pending', 'approved', 'rejected'], true)) {
            $filter = 'all';
        }
        $page = max(1, (int) request_string($_GET, 'page', '1'));
        $perPage = 20;
        $total = $this->borrowings->countRequests($filter);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $this->render('borrowings/requests', [
            'title' => 'Borrowing Requests',
            'requests' => $this->borrowings->listRequests(
                $filter,
                $perPage,
                ($page - 1) * $perPage
            ),
            'filter' => $filter,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'per_page' => $perPage,
            'pending_count' => $this->borrowings->countRequests('pending'),
            'success' => flash('borrowing_success'),
            'error' => flash('borrowing_error'),
        ]);
    }

    public function approveRequest(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('borrowing_error', 'The approval request was invalid.');
            redirect('/library-system/public/borrowing-requests');
        }

        $requestId = filter_var($id, FILTER_VALIDATE_INT);
        if ($requestId === false || $requestId < 1) {
            flash('borrowing_error', 'Borrowing request not found.');
            redirect('/library-system/public/borrowing-requests');
        }

        $librarian = authenticated_librarian();
        try {
            $this->borrowings->approveBorrowRequest(
                (int) $requestId,
                (int) $librarian['id'],
                (float) $this->config['fine_daily_rate_rwf']
            );
            flash('borrowing_success', 'Borrowing request approved and loan activated.');
        } catch (DomainException $exception) {
            flash('borrowing_error', $exception->getMessage());
        }
        redirect('/library-system/public/borrowing-requests');
    }

    public function rejectRequest(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('borrowing_error', 'The rejection request was invalid.');
            redirect('/library-system/public/borrowing-requests');
        }

        $requestId = filter_var($id, FILTER_VALIDATE_INT);
        if ($requestId === false || $requestId < 1) {
            flash('borrowing_error', 'Borrowing request not found.');
            redirect('/library-system/public/borrowing-requests');
        }

        try {
            $this->borrowings->rejectBorrowRequest((int) $requestId);
            flash('borrowing_success', 'Borrowing request rejected.');
        } catch (DomainException $exception) {
            flash('borrowing_error', $exception->getMessage());
        }
        redirect('/library-system/public/borrowing-requests');
    }

    public function showCreate(): void
    {
        AuthMiddleware::librarian();
        $this->render('borrowings/create', [
            'title' => 'Record New Borrowing',
            'students' => $this->borrowings->activeStudents(),
            'books' => $this->borrowings->activeBooks(),
            'error' => flash('borrowing_error'),
        ]);
    }

    public function create(): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('borrowing_error', 'The borrowing request was invalid.');
            redirect('/library-system/public/borrowings/create');
        }

        $studentId = filter_var(request_string($_POST, 'student_id'), FILTER_VALIDATE_INT);
        $bookId = filter_var(request_string($_POST, 'book_id'), FILTER_VALIDATE_INT);
        if ($studentId === false || $bookId === false) {
            flash('borrowing_error', 'Select both a student and a book.');
            redirect('/library-system/public/borrowings/create');
        }

        $librarian = authenticated_librarian();
        try {
            $id = $this->borrowings->createBorrowing(
                (int) $studentId,
                (int) $bookId,
                (int) $librarian['id'],
                (float) $this->config['fine_daily_rate_rwf']
            );
            flash('borrowing_success', 'Borrowing recorded successfully.');
            redirect('/library-system/public/borrowings/' . $id);
        } catch (DomainException $exception) {
            flash('borrowing_error', $exception->getMessage());
            redirect('/library-system/public/borrowings/create');
        }
    }

    public function show(string $id): void
    {
        AuthMiddleware::librarian();
        $borrowing = $this->borrowings->find((int) $id);
        if (!$borrowing) {
            http_response_code(404);
            render_error_page(404, 'Borrowing Not Found', 'The requested borrowing does not exist.');
            return;
        }
        $this->render('borrowings/show', [
            'title' => 'Borrowing Details',
            'borrowing' => $borrowing,
            'overdue_days' => $this->service->overdueDays($borrowing),
            'fine_details' => $this->service->fineState($borrowing),
            'success' => flash('borrowing_success'),
            'error' => flash('borrowing_error'),
        ]);
    }

    public function returnBook(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('borrowing_error', 'The return request was invalid.');
            redirect('/library-system/public/borrowings/' . $id);
        }
        $librarian = authenticated_librarian();
        try {
            $this->borrowings->returnBorrowing(
                (int) $id,
                (int) $librarian['id'],
                (float) $this->config['fine_daily_rate_rwf']
            );
            flash('borrowing_success', 'Book returned successfully.');
        } catch (DomainException $exception) {
            flash('borrowing_error', $exception->getMessage());
        }
        redirect('/library-system/public/borrowings/' . $id);
    }

    public function payFine(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('borrowing_error', 'The payment request was invalid.');
            redirect('/library-system/public/borrowings/' . $id);
        }

        $borrowing = $this->borrowings->find((int) $id);
        if (!$borrowing) {
            flash('borrowing_error', 'Borrowing record not found.');
            redirect('/library-system/public/borrowings');
        }
        $borrowing['fine_details'] = $this->service->fineState($borrowing);
        [$payment, $error] = $this->service->validatePayment(
            request_string($_POST, 'payment_amount'),
            $borrowing
        );
        if ($error !== null) {
            flash('borrowing_error', $error);
            redirect('/library-system/public/borrowings/' . $id);
        }

        try {
            $this->borrowings->recordPayment((int) $id, (float) $payment);
            flash('borrowing_success', 'Fine payment recorded successfully.');
        } catch (DomainException $exception) {
            flash('borrowing_error', $exception->getMessage());
        }
        redirect('/library-system/public/borrowings/' . $id);
    }
}
