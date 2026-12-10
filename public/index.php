<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

try {
    $router = new Router();
    $router->get('/', [DashboardController::class, 'index']);
    $router->get('/test', [TestController::class, 'index']);
    $router->get('/db-test', [TestController::class, 'database']);
    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->post('/logout', [AuthController::class, 'logout']);
    $router->get('/register', [AuthController::class, 'showRegistration']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->get('/student/login', [AuthController::class, 'showStudentLogin']);
    $router->post('/student/login', [AuthController::class, 'studentLogin']);
    $router->post('/student/logout', [AuthController::class, 'studentLogout']);
    $router->get('/student/dashboard', [StudentPortalController::class, 'dashboard']);
    $router->get('/student/books', [StudentPortalController::class, 'availableBooks']);
    $router->post('/student/borrow-requests', [StudentPortalController::class, 'createBorrowRequest']);
    $router->get('/student/borrowings', [StudentPortalController::class, 'borrowingHistory']);
    $router->get('/registrations', [RegistrationController::class, 'index']);
    $router->post('/registrations/{id}/approve', [RegistrationController::class, 'approve']);
    $router->post('/registrations/{id}/reject', [RegistrationController::class, 'reject']);
    $router->get('/protected', [TestController::class, 'protectedPage']);
    $router->get('/students', [StudentController::class, 'index']);
    $router->get('/students/create', [StudentController::class, 'showCreate']);
    $router->post('/students', [StudentController::class, 'create']);
    $router->get('/students/{id}', [StudentController::class, 'show']);
    $router->get('/students/{id}/edit', [StudentController::class, 'showEdit']);
    $router->post('/students/{id}', [StudentController::class, 'update']);
    $router->post('/students/{id}/delete', [StudentController::class, 'delete']);
    $router->post('/students/{id}/deactivate', [StudentController::class, 'deactivate']);
    $router->get('/books', [BookController::class, 'index']);
    $router->get('/books/create', [BookController::class, 'showCreate']);
    $router->post('/books', [BookController::class, 'create']);
    $router->get('/books/{id}', [BookController::class, 'show']);
    $router->get('/books/{id}/edit', [BookController::class, 'showEdit']);
    $router->post('/books/{id}', [BookController::class, 'update']);
    $router->post('/books/{id}/delete', [BookController::class, 'delete']);
    $router->post('/books/{id}/deactivate', [BookController::class, 'deactivate']);
    $router->get('/borrowings', [BorrowingController::class, 'index']);
    $router->get('/borrowings/create', [BorrowingController::class, 'showCreate']);
    $router->post('/borrowings', [BorrowingController::class, 'create']);
    $router->get('/borrowing-requests', [BorrowingController::class, 'requests']);
    $router->post('/borrowing-requests/{id}/approve', [BorrowingController::class, 'approveRequest']);
    $router->post('/borrowing-requests/{id}/reject', [BorrowingController::class, 'rejectRequest']);
    $router->get('/borrowings/{id}', [BorrowingController::class, 'show']);
    $router->post('/borrowings/{id}/return', [BorrowingController::class, 'returnBook']);
    $router->post('/borrowings/{id}/pay', [BorrowingController::class, 'payFine']);
    $router->get('/dashboard', [DashboardController::class, 'index']);
    $router->get('/reports', [DashboardController::class, 'reports']);
    $router->get('/api/dashboard-stats', [ApiController::class, 'dashboardStats']);
    $router->dispatch();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    render_error_page(
        503,
        'Database Connection Error',
        'The database is currently unavailable.'
    );
}