<?php

declare(strict_types=1);

namespace App\Http;

/**
 * Minimal router: maps HTTP method + path to a handler returning the response body.
 * Placeholders such as {id} match digits and are passed to the handler as named arguments.
 */
final class Router
{
    /** @var array<string, array<string, callable>> Method => [regex => handler] */
    private array $routes = [];

    public function get(string $pattern, callable $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    /**
     * @throws NotFoundException When no route matches
     */
    public function dispatch(string $method, string $uri): string
    {
        // HEAD is answered like GET; Apache drops the body
        $method = $method === 'HEAD' ? 'GET' : $method;
        $path = '/' . trim((string) parse_url($uri, PHP_URL_PATH), '/');

        foreach ($this->routes[$method] ?? [] as $regex => $handler) {
            if (preg_match($regex, $path, $matches)) {
                return $handler(...array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
            }
        }

        throw new NotFoundException("No route for {$method} {$path}");
    }

    private function add(string $method, string $pattern, callable $handler): void
    {
        $regex = preg_replace('/\{(\w+)\}/', '(?<$1>\d+)', $pattern);
        $this->routes[$method]["#^{$regex}$#"] = $handler;
    }
}
