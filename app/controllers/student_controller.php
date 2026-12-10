<?php

declare(strict_types=1);

final class StudentController extends BaseController
{
    private StudentModel $students;
    private StudentService $service;

    public function __construct(array $config)
    {
        parent::__construct($config);
        $this->students = new StudentModel();
        $this->service = new StudentService($this->students);
    }

    public function index(): void
    {
        AuthMiddleware::librarian();
        $search = trim(request_string($_GET, 'search'));
        $page = max(1, (int) request_string($_GET, 'page', '1'));
        $perPage = 10;
        $total = $this->students->count($search);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $this->render('students/index', [
            'title' => 'Students',
            'students' => $this->students->search($search, $perPage, ($page - 1) * $perPage),
            'search' => $search,
            'page' => $page,
            'pages' => $pages,
            'success' => flash('student_success'),
            'error' => flash('student_error'),
        ]);
    }

    public function showCreate(): void
    {
        AuthMiddleware::librarian();
        $this->render('students/create', [
            'title' => 'Add Student',
            'student' => [],
            'errors' => [],
            'error' => flash('student_error'),
        ]);
    }

    public function create(): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('student_error', 'The form request was invalid. Please try again.');
            redirect('/library-system/public/students/create');
        }
        [$data, $errors] = $this->service->validate($_POST);
        if ($errors) {
            $this->render('students/create', [
                'title' => 'Add Student',
                'student' => $data,
                'errors' => $errors,
                'error' => null,
            ]);
            return;
        }
        $this->students->create($data);
        flash('student_success', 'Student created successfully.');
        redirect('/library-system/public/students');
    }

    public function show(string $id): void
    {
        AuthMiddleware::librarian();
        $student = $this->students->find((int) $id);
        if ($student === null) {
            http_response_code(404);
            render_error_page(404, 'Student Not Found', 'The requested student does not exist.');
            return;
        }
        $this->render('students/show', [
            'title' => 'Student Details',
            'student' => $student,
            'borrowingCount' => $this->students->borrowingCount((int) $id),
            'success' => flash('student_success'),
            'error' => flash('student_error'),
        ]);
    }

    public function showEdit(string $id): void
    {
        AuthMiddleware::librarian();
        $student = $this->students->find((int) $id);
        if ($student === null) {
            http_response_code(404);
            render_error_page(404, 'Student Not Found', 'The requested student does not exist.');
            return;
        }
        $this->render('students/edit', [
            'title' => 'Edit Student',
            'student' => $student,
            'errors' => [],
            'error' => flash('student_error'),
        ]);
    }

    public function update(string $id): void
    {
        AuthMiddleware::librarian();
        $studentId = (int) $id;
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('student_error', 'The form request was invalid. Please try again.');
            redirect('/library-system/public/students/' . $studentId . '/edit');
        }
        [$data, $errors] = $this->service->validate($_POST, $studentId);
        if ($errors) {
            $data['id'] = $studentId;
            $this->render('students/edit', [
                'title' => 'Edit Student',
                'student' => $data,
                'errors' => $errors,
                'error' => null,
            ]);
            return;
        }
        $this->students->update($studentId, $data);
        flash('student_success', 'Student updated successfully.');
        redirect('/library-system/public/students/' . $studentId);
    }

    public function delete(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('student_error', 'The delete request was invalid.');
            redirect('/library-system/public/students/' . $id);
        }
        $studentId = (int) $id;
        if ($this->students->borrowingCount($studentId) > 0) {
            flash('student_error', 'Student deletion is rejected because borrowing history exists. Deactivate the student instead.');
            redirect('/library-system/public/students/' . $studentId);
        }
        $this->students->delete($studentId);
        flash('student_success', 'Student deleted successfully.');
        redirect('/library-system/public/students');
    }

    public function deactivate(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('student_error', 'The deactivate request was invalid.');
            redirect('/library-system/public/students/' . $id);
        }
        $this->students->deactivate((int) $id);
        flash('student_success', 'Student deactivated successfully.');
        redirect('/library-system/public/students/' . $id);
    }
}
