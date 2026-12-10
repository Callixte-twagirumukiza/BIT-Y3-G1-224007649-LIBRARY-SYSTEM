<?php

declare(strict_types=1);

final class ApiController
{
    public function dashboardStats(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $librarian = authenticated_librarian();
        if ($librarian === null) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'error' => 'Authentication required.',
            ], JSON_UNESCAPED_SLASHES);
            return;
        }

        try {
            $model = new DashboardModel();
            $statistics = $model->statistics();
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'data' => $statistics,
            ], JSON_UNESCAPED_SLASHES);
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Unable to load dashboard statistics.',
            ], JSON_UNESCAPED_SLASHES);
        }
    }
}
