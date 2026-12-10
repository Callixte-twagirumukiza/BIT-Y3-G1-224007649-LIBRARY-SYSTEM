<?php

declare(strict_types=1);

final class BookController extends BaseController
{
    private BookModel $books;
    private BookService $service;

    public function __construct(array $config)
    {
        parent::__construct($config);
        $this->books = new BookModel();
        $this->service = new BookService($this->books);
    }

    public function index(): void
    {
        AuthMiddleware::librarian();
        $search = trim(request_string($_GET, 'search'));
        $page = max(1, (int) request_string($_GET, 'page', '1'));
        $perPage = 10;
        $total = $this->books->count($search);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);

        $this->render('books/index', [
            'title' => 'Books',
            'books' => $this->books->search($search, $perPage, ($page - 1) * $perPage),
            'search' => $search,
            'page' => $page,
            'pages' => $pages,
            'success' => flash('book_success'),
            'error' => flash('book_error'),
        ]);
    }

    public function showCreate(): void
    {
        AuthMiddleware::librarian();
        $this->render('books/create', [
            'title' => 'Add Book',
            'book' => [],
            'errors' => [],
            'error' => flash('book_error'),
        ]);
    }

    public function create(): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('book_error', 'The form request was invalid. Please try again.');
            redirect('/library-system/public/books/create');
        }
        [$data, $errors] = $this->service->validate($_POST);
        if ($errors) {
            $this->render('books/create', [
                'title' => 'Add Book',
                'book' => $data,
                'errors' => $errors,
                'error' => null,
            ]);
            return;
        }
        $this->books->create($data);
        flash('book_success', 'Book created successfully.');
        redirect('/library-system/public/books');
    }

    public function show(string $id): void
    {
        AuthMiddleware::librarian();
        $book = $this->books->find((int) $id);
        if ($book === null) {
            http_response_code(404);
            render_error_page(404, 'Book Not Found', 'The requested book does not exist.');
            return;
        }
        $this->render('books/show', [
            'title' => 'Book Details',
            'book' => $book,
            'borrowingCount' => $this->books->borrowingCount((int) $id),
            'success' => flash('book_success'),
            'error' => flash('book_error'),
        ]);
    }

    public function showEdit(string $id): void
    {
        AuthMiddleware::librarian();
        $book = $this->books->find((int) $id);
        if ($book === null) {
            http_response_code(404);
            render_error_page(404, 'Book Not Found', 'The requested book does not exist.');
            return;
        }
        $this->render('books/edit', [
            'title' => 'Edit Book',
            'book' => $book,
            'errors' => [],
            'error' => flash('book_error'),
        ]);
    }

    public function update(string $id): void
    {
        AuthMiddleware::librarian();
        $bookId = (int) $id;
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('book_error', 'The form request was invalid. Please try again.');
            redirect('/library-system/public/books/' . $bookId . '/edit');
        }
        [$data, $errors] = $this->service->validate($_POST, $bookId);
        $activeLoans = $this->books->activeLoanCount($bookId);
        if ($data['total_copies'] !== null && $data['total_copies'] < $activeLoans) {
            $errors['total_copies'] = 'Total copies cannot be lower than the number of active loans.';
        }
        if ($data['total_copies'] !== null &&
            $data['available_copies'] !== null &&
            $data['available_copies'] > $data['total_copies'] - $activeLoans) {
            $errors['available_copies'] =
                'Available copies cannot exceed copies not currently loaned.';
        }
        if ($errors) {
            $data['id'] = $bookId;
            $this->render('books/edit', [
                'title' => 'Edit Book',
                'book' => $data,
                'errors' => $errors,
                'error' => null,
            ]);
            return;
        }
        $this->books->update($bookId, $data);
        flash('book_success', 'Book updated successfully.');
        redirect('/library-system/public/books/' . $bookId);
    }

    public function delete(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('book_error', 'The delete request was invalid.');
            redirect('/library-system/public/books/' . $id);
        }
        $bookId = (int) $id;
        if ($this->books->borrowingCount($bookId) > 0) {
            flash('book_error', 'Book deletion is rejected because borrowing history exists. Deactivate the book instead.');
            redirect('/library-system/public/books/' . $bookId);
        }
        $this->books->delete($bookId);
        flash('book_success', 'Book deleted successfully.');
        redirect('/library-system/public/books');
    }

    public function deactivate(string $id): void
    {
        AuthMiddleware::librarian();
        if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
            flash('book_error', 'The deactivate request was invalid.');
            redirect('/library-system/public/books/' . $id);
        }
        $this->books->deactivate((int) $id);
        flash('book_success', 'Book deactivated successfully.');
        redirect('/library-system/public/books/' . $id);
    }
}
