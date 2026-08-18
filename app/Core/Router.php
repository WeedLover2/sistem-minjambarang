<?php
namespace App\Core;

class Router
{
    protected array $routes = [];

    public function get(string $uri, array $action, array $middleware = []): void
    {
        $this->routes['GET'][$this->normalize($uri)] = compact('action', 'middleware');
    }

    public function post(string $uri, array $action, array $middleware = []): void
    {
        $this->routes['POST'][$this->normalize($uri)] = compact('action', 'middleware');
    }

    protected function normalize(string $uri): string
    {
        return '/' . trim($uri, '/');
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = $this->normalize((string) parse_url($uri, PHP_URL_PATH));
        $route = $this->routes[$method][$uri] ?? null;

        if (!$route) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        // Middleware, mendukung sintaks "RoleGuard:ADMIN"
        foreach ($route['middleware'] as $middleware) {
            [$class, $param] = array_pad(explode(':', $middleware, 2), 2, null);
            (new $class())->handle($param);
        }

        [$controllerClass, $methodName] = $route['action'];
        (new $controllerClass())->$methodName();
    }
}