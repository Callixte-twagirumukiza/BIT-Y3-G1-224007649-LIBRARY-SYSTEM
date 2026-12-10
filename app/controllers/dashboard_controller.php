<?php

declare(strict_types=1);

final class DashboardController extends BaseController
{
    public function index(): void
    {
        $librarian = AuthMiddleware::librarian();
        $model = new DashboardModel();
        $users = new UserModel();
        $pendingRegistrationCount = $users->registrationSchemaAvailable()
            ? $users->countPendingStudentRegistrations()
            : null;
        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'statistics' => $model->statistics(),
            'recent_activity' => $model->recentActivity(),
            'librarian' => $librarian,
            'pendingRegistrationCount' => $pendingRegistrationCount,
            'pendingBorrowingRequestCount' => (new BorrowingModel())->countRequests('pending'),
        ]);
    }

    public function reports(): void
    {
        AuthMiddleware::librarian();

        $status = request_string($_GET, 'status');
        $fineStatus = request_string($_GET, 'fine_status');
        $filters = [
            'student_id' => filter_var(request_string($_GET, 'student_id'), FILTER_VALIDATE_INT) ?: '',
            'book_id' => filter_var(request_string($_GET, 'book_id'), FILTER_VALIDATE_INT) ?: '',
            'status' => in_array($status, ['borrowed', 'returned'], true) ? $status : '',
            'from_date' => $this->validDate(request_string($_GET, 'from_date')),
            'to_date' => $this->validDate(request_string($_GET, 'to_date')),
            'fine_status' => in_array(
                $fineStatus,
                ['no_fine', 'unpaid', 'partial', 'paid', 'outstanding', 'overdue'],
                true
            ) ? $fineStatus : '',
        ];

        $requestedPage = max(1, (int) request_string($_GET, 'page', '1'));
        $page = $requestedPage;
        $perPage = 10;
        $model = new DashboardModel();
        $result = $model->report($filters, $perPage, ($page - 1) * $perPage);
        $pages = max(1, (int) ceil($result['total'] / $perPage));
        $page = min($page, $pages);
        if ($page !== $requestedPage && $result['total'] > 0) {
            $result = $model->report($filters, $perPage, ($page - 1) * $perPage);
        }

        $this->render('reports/index', [
            'title' => 'Reports',
            'rows' => $result['rows'],
            'total' => $result['total'],
            'filters' => $filters,
            'students' => $model->students(),
            'books' => $model->books(),
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    private function validDate(string $value): string
    {
        if ($value === '') {
            return '';
        }
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if (!$date || ($errors !== false && ($errors['warning'] || $errors['error']))) {
            return '';
        }
        return $date->format('Y-m-d');
    }
}
