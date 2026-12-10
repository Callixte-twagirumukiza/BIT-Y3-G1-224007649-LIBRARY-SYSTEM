<?php

declare(strict_types=1);

final class AuthController extends BaseController
{
    public function showLogin(): void
    {
        if (authenticated_librarian() !== null) {
            redirect('/library-system/public/protected');
        }

        $this->render('auth/login', [
            'title' => 'Librarian Login',
            'error' => $_SESSION['login_error'] ?? null,
        ]);
        unset($_SESSION['login_error']);
    }

    public function showRegistration(): void
    {
        if (authenticated_librarian() !== null) {
            redirect('/library-system/public/protected');
        }
        if (authenticated_student() !== null) {
            AuthMiddleware::student();
            redirect('/library-system/public/student/dashboard');
        }

        $this->render('auth/register', [
            'title' => 'Student Registration',
            'registration' => [],
            'errors' => [],
            'error' => flash('registration_error'),
            'submitted' => false,
        ]);
    }

    public function register(): void
    {
        if (authenticated_librarian() !== null) {
            redirect('/library-system/public/protected');
        }
        if (authenticated_student() !== null) {
            AuthMiddleware::student();
            redirect('/library-system/public/student/dashboard');
        }
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('registration_error', 'The registration request was invalid. Please try again.');
            redirect('/library-system/public/register');
        }

        $users = new UserModel();
        $service = new StudentRegistrationService($users);
        [$registration, $errors] = $service->validate($_POST);
        $submitted = false;
        if (!$errors && !$users->registrationSchemaAvailable()) {
            $errors['general'] =
                'Student registration is not available until the registration database migration is applied.';
            unset($registration['password'], $registration['password_confirmation']);
        } elseif (!$errors) {
            $service->submit($registration);
            unset($registration['password'], $registration['password_confirmation']);
            $submitted = true;
        }

        $this->render('auth/register', [
            'title' => 'Student Registration',
            'registration' => $registration,
            'errors' => $errors,
            'error' => null,
            'submitted' => $submitted,
        ]);
    }

    public function showStudentLogin(): void
    {
        if (authenticated_librarian() !== null) {
            redirect('/library-system/public/protected');
        }
        if (authenticated_student() !== null) {
            AuthMiddleware::student();
            redirect('/library-system/public/student/dashboard');
        }

        $this->render('auth/student_login', [
            'title' => 'Student Login',
            'error' => flash('student_login_error'),
        ]);
    }

    public function studentLogin(): void
    {
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('student_login_error', 'The login request was invalid. Please try again.');
            redirect('/library-system/public/student/login');
        }

        $users = new UserModel();
        if (!$users->registrationSchemaAvailable()) {
            flash(
                'student_login_error',
                'Student sign-in is not available until the registration database migration is applied.'
            );
            redirect('/library-system/public/student/login');
        }

        $emailInput = $_POST['email'] ?? null;
        $passwordInput = $_POST['password'] ?? null;
        $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';
        $password = is_string($passwordInput) ? $passwordInput : '';
        if ($email === '' || $password === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('student_login_error', 'Invalid email or password, or the account is not approved.');
            redirect('/library-system/public/student/login');
        }

        $student = (new AuthService($users))->authenticateStudent($email, $password);
        if ($student === null) {
            flash('student_login_error', 'Invalid email or password, or the account is not approved.');
            redirect('/library-system/public/student/login');
        }

        session_regenerate_id(true);
        unset($_SESSION['librarian']);
        $_SESSION['student'] = $student;
        unset($_SESSION['student_login_error']);
        redirect('/library-system/public/student/dashboard');
    }

    public function login(): void
    {
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            $_SESSION['login_error'] = 'The login request was invalid. Please try again.';
            redirect('/library-system/public/login');
        }

        $email = trim(request_string($_POST, 'email'));
        $password = request_string($_POST, 'password');

        if ($email === '' || $password === '') {
            $_SESSION['login_error'] = 'Email and password are required.';
            redirect('/library-system/public/login');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['login_error'] = 'Invalid email or password.';
            redirect('/library-system/public/login');
        }

        $service = new AuthService(new UserModel());
        $librarian = $service->authenticate($email, $password);

        if ($librarian === null) {
            $_SESSION['login_error'] = 'Invalid email or password.';
            redirect('/library-system/public/login');
        }

        session_regenerate_id(true);
        unset($_SESSION['student']);
        $_SESSION['librarian'] = $librarian;
        unset($_SESSION['login_error']);
        redirect('/library-system/public/protected');
    }

    public function logout(): void
    {
        require_librarian();

        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            render_error_page(400, 'Invalid Request', 'The logout request was invalid.');
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();
        redirect('/library-system/public/login');
    }

    public function studentLogout(): void
    {
        if (authenticated_student() === null) {
            redirect('/library-system/public/student/login');
        }
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            render_error_page(400, 'Invalid Request', 'The logout request was invalid.');
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();
        redirect('/library-system/public/student/login');
    }
}
