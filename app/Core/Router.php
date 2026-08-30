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
        $route = null;
        $params = [];

        foreach ($this->routes[$method] ?? [] as $routeUri => $candidate) {
            $pattern = preg_replace_callback(
                '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
                fn (array $match) => '(?P<' . $match[1] . '>[^/]+)',
                $routeUri
            );

            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                $route = $candidate;
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                break;
            }
        }

        if (!$route) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $_GET = array_merge($_GET, $params);

        // Middleware, mendukung sintaks "RoleGuard:ADMIN"
        foreach ($route['middleware'] as $middleware) {
            [$class, $param] = array_pad(explode(':', $middleware, 2), 2, null);
            (new $class())->handle($param);
        }

        [$controllerClass, $methodName] = $route['action'];
        (new $controllerClass())->$methodName();
    }
}