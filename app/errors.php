<?php

declare(strict_types=1);

function render_error_page(int $statusCode, string $title, string $message): void
{
    http_response_code($statusCode);
    require dirname(__DIR__) . '/app/views/error.php';
}

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function (Throwable $exception): void {
    error_log($exception->getMessage());
    render_error_page(
        500,
        'Application Error',
        'An unexpected error occurred. Please try again.'
    );
});
