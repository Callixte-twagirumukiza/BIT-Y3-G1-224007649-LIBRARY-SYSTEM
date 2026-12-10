<?php

declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->register('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->register('POST', $path, $handler);
    }

    private function register(string $method, string $path, callable|array $handler): void
    {
        $this->routes[$method][$this->normalize($path)] = $handler;
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $scriptDirectory = rtrim($scriptDirectory, '/');
        if ($scriptDirectory !== '' && $scriptDirectory !== '/' &&
            str_starts_with($path, $scriptDirectory)) {
            $path = substr($path, strlen($scriptDirectory));
        }

        $path = $this->normalize($path);
        $handler = null;
        $params = [];

        foreach ($this->routes[$method] ?? [] as $route => $candidate) {
            $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $path, $matches)) {
                $handler = $candidate;
                array_shift($matches);
                preg_match_all('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', $route, $names);
                $params = array_combine($names[1], $matches) ?: [];
                break;
            }
        }

        if ($handler === null) {
            http_response_code(404);
            $config = $GLOBALS['config'];
            require dirname(__DIR__) . '/app/views/error.php';
            return;
        }

        if (is_array($handler)) {
            [$className, $methodName] = $handler;
            $controller = new $className($GLOBALS['config']);
            $controller->{$methodName}(...array_values($params));
            return;
        }

        $handler();
    }
}
