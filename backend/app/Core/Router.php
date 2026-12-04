<?php
class Router
{
    private array $routes = [];

    public function add(string $method, string $path, array $handler): void
    {
        $pattern = '#' . str_replace('{id}', '(\d+)', $path) . '/?$#';
        $this->routes[] = [$method, $pattern, $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        foreach ($this->routes as [$routeMethod, $pattern, [$class, $action]]) {
            if ($method === $routeMethod && preg_match($pattern, $path, $match)) {
                (new $class())->$action(...array_map('intval', array_slice($match, 1)));
                return;
            }
        }
        Response::json(['message' => 'Endpoint tidak ditemukan'], 404);
    }
}
