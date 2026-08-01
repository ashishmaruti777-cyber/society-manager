<?php
/**
 * Simple front controller / router.
 */
class Router
{
    private array $routes = [];
    private array $groupMiddleware = [];

    public function add(string $method, string $path, callable|array $handler, array $middleware = []): void
    {
        $this->routes[] = compact('method', 'path', 'handler', 'middleware');
    }

    public function get(string $path, $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $base = '/ems';
        if (str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        if ($uri === '' || $uri === false || $uri === '/') {
            header('Location: ' . '/ems/dashboard');
            exit;
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $params = $this->match($route['path'], $uri);
            if ($params === null) {
                continue;
            }
            foreach ($route['middleware'] as $mw) {
                (new $mw())->handle();
            }
            $handler = $route['handler'];
            if (is_array($handler)) {
                [$class, $action] = $handler;
                $instance = new $class();
                call_user_func([$instance, $action], $params);
            } else {
                call_user_func($handler, $params);
            }
            return;
        }
        http_response_code(404);
        echo "404 Not Found";
    }

    private function match(string $path, string $uri): ?array
    {
        $pathParts = explode('/', trim($path, '/'));
        $uriParts = explode('/', trim($uri, '/'));
        if (count($pathParts) !== count($uriParts)) {
            return null;
        }
        $params = [];
        foreach ($pathParts as $i => $part) {
            if (str_starts_with($part, '{') && str_ends_with($part, '}')) {
                $key = trim($part, '{}');
                $params[$key] = $uriParts[$i];
            } elseif ($part !== $uriParts[$i]) {
                return null;
            }
        }
        return $params;
    }
}
