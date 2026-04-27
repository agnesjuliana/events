<?php
// ============================================================
// Router — Simple URL-based dispatcher
// ============================================================

class Router {
    private array $routes = [];
    private string $basePath;

    public function __construct(string $basePath = '') {
        $this->basePath = rtrim($basePath, '/');
    }

    /**
     * Register a route
     */
    public function add(string $method, string $path, callable|array $handler): void {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => rtrim($path, '/'),
            'handler' => $handler,
        ];
    }

    public function get(string $path, callable|array $handler): void {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void {
        $this->add('POST', $path, $handler);
    }

    /**
     * Dispatch the request
     */
    public function dispatch(): void {
        $method  = $_SERVER['REQUEST_METHOD'];
        $uri     = $_SERVER['REQUEST_URI'];

        // Strip query string
        $uri = strtok($uri, '?');

        // Remove base path
        if ($this->basePath && str_starts_with($uri, $this->basePath)) {
            $uri = substr($uri, strlen($this->basePath));
        }
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route) {
            $params = $this->match($route['path'], $uri);
            if ($params !== false && $route['method'] === $method) {
                $this->callHandler($route['handler'], $params);
                return;
            }
        }

        // 404
        http_response_code(404);
        include __DIR__ . '/../views/errors/404.php';
    }

    /**
     * Match URI against route pattern, extract named params
     * e.g. /admin/users/{id} matches /admin/users/abc-123
     */
    private function match(string $pattern, string $uri): false|array {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';
        if (preg_match($pattern, $uri, $matches)) {
            return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        }
        return false;
    }

    /**
     * Call the route handler
     */
    private function callHandler(callable|array $handler, array $params): void {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
        } elseif (is_array($handler) && count($handler) === 2) {
            [$class, $method] = $handler;
            $controller = new $class();
            call_user_func_array([$controller, $method], $params);
        }
    }

    /**
     * Group routes with a prefix
     */
    public function group(string $prefix, callable $callback): void {
        // Create a "sub-router" that prepends prefix to all routes
        $sub = new class($prefix, $this) {
            public function __construct(private string $prefix, private Router $parent) {}
            public function get(string $path, callable|array $h): void {
                $this->parent->get($this->prefix . $path, $h);
            }
            public function post(string $path, callable|array $h): void {
                $this->parent->post($this->prefix . $path, $h);
            }
        };
        $callback($sub);
    }
}
