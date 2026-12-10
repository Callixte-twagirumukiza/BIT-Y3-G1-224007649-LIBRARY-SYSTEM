<?php

declare(strict_types=1);

final class TestController extends BaseController
{
    public function index(): void
    {
        AuthMiddleware::librarian();

        $this->render('test', [
            'title' => 'Routing Test',
            'message' => 'Routing is working.',
        ]);
    }

    public function database(): void
    {
        AuthMiddleware::librarian();

        $model = new class extends BaseModel {
        };

        $connected = $model->testConnection();

        $this->render('test', [
            'title' => 'Database Connection Test',
            'message' => $connected
                ? 'PDO successfully connected to the school_library database.'
                : 'The PDO connection test failed.',
        ]);
    }

    public function protectedPage(): void
    {
        AuthMiddleware::librarian();
        redirect($this->config['base_url'] . '/dashboard');
    }
}
