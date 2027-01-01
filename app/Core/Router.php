<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    /** @param array{0: class-string, 1: string} $handler */
    public function get(string $path, array $handler): self
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
        return $this;
    }

    /** @param array{0: class-string, 1: string} $handler */
    public function post(string $path, array $handler): self
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
        return $this;
    }

    public function dispatch(string $method, string $uri): void
    {
        $httpMethod = strtoupper($method);
        $path = $this->normalize((string) (parse_url($uri, PHP_URL_PATH) ?: '/'));

        // exact match first
        $handler = $this->routes[$httpMethod][$path] ?? null;
        $params = [];
        if ($handler === null) {
            foreach ($this->routes[$httpMethod] as $route => $h) {
                $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route);
                if ($pattern === $route) {
                    continue;
                }
                if (preg_match('#^' . $pattern . '$#', $path, $m)) {
                    array_shift($m);
                    $params = array_map(static fn ($v): int|string => is_numeric($v) ? (int) $v : $v, $m);
                    $handler = $h;
                    break;
                }
            }
        }

        if ($handler === null) {
            http_response_code(404);
            echo '404 - Halaman tidak ditemukan.';
            return;
        }

        [$controllerClass, $action] = $handler;
        $controller = new $controllerClass();
        $controller->$action(...$params);
    }

    private function normalize(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '/' ? '/' : $trimmed;
    }
}
