<?php

declare(strict_types=1);

namespace Framework;

use Throwable;

final class App
{
    private array $routes = [];

    public function __construct(private Container $container) {}

    public function get(string $path, array $controller, array $middleware = []): self
    {
        return $this->addRoute('GET', $path, $controller, $middleware);
    }

    public function post(string $path, array $controller, array $middleware = []): self
    {
        return $this->addRoute('POST', $path, $controller, $middleware);
    }

    private function addRoute(string $method, string $path, array $controller, array $middleware): self
    {
        $pattern = preg_replace_callback(
            '/\{([a-zA-Z][a-zA-Z0-9_]*)\}/',
            static fn(array $match): string => '(?P<' . $match[1] . '>[^/]+)',
            rtrim($path, '/') ?: '/'
        );

        $this->routes[] = [
            'method' => $method,
            'pattern' => '#^' . $pattern . '/?$#',
            'controller' => $controller,
            'middleware' => $middleware
        ];

        return $this;
    }

    public function run(): void
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || !preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            $params = array_filter($matches, static fn($key): bool => is_string($key), ARRAY_FILTER_USE_KEY);
            try {
                [$class, $action] = $route['controller'];
                $controller = $this->container->get($class);
                $next = static fn() => $controller->{$action}($params);

                foreach (array_reverse($route['middleware']) as $middlewareClass) {
                    $middleware = $this->container->get($middlewareClass);
                    $next = static fn() => $middleware->process($next);
                }

                $next();
            } catch (Throwable $exception) {
                error_log((string) $exception);
                http_response_code(500);
                echo 'An unexpected error occurred. Please try again later.';
            }
            return;
        }

        http_response_code(404);
        echo 'Page not found.';
    }
}
