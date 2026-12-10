<?php

declare(strict_types=1);

final class RegistrationController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::librarian();
        $users = new UserModel();
        if (!$users->registrationSchemaAvailable()) {
            http_response_code(503);
            render_error_page(
                503,
                'Registration Management Unavailable',
                'Apply the student registration database migration before reviewing applications.'
            );
            return;
        }

        $this->render('registrations/index', [
            'title' => 'Student Registrations',
            'registrations' => $users->pendingStudentRegistrations(),
            'success' => flash('registration_success'),
            'error' => flash('registration_error'),
        ]);
    }

    public function approve(string $id): void
    {
        $this->decide($id, true);
    }

    public function reject(string $id): void
    {
        $this->decide($id, false);
    }

    private function decide(string $id, bool $approve): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('registration_error', 'The application decision request was invalid.');
            redirect('/library-system/public/registrations');
        }

        $userId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            flash('registration_error', 'The application could not be found.');
            redirect('/library-system/public/registrations');
        }

        $users = new UserModel();
        if (!$users->registrationSchemaAvailable()) {
            http_response_code(503);
            render_error_page(
                503,
                'Registration Management Unavailable',
                'Apply the student registration database migration before reviewing applications.'
            );
            return;
        }

        $changed = $users->decidePendingStudentRegistration((int) $userId, $approve);
        if ($changed) {
            flash(
                'registration_success',
                $approve ? 'Student registration approved.' : 'Student registration rejected.'
            );
        } else {
            flash(
                'registration_error',
                $approve
                    ? 'This application is no longer pending or its student record is inactive.'
                    : 'This application is no longer pending.'
            );
        }
        redirect('/library-system/public/registrations');
    }
}
