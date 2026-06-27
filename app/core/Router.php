<?php
/**
 * Router - simple pattern-based router with {param} support.
 */
class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $pattern, $handler): void
    {
        $this->routes['GET'][$pattern] = $handler;
    }

    public function post(string $pattern, $handler): void
    {
        $this->routes['POST'][$pattern] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = '/' . trim($uri, '/');
        if ($uri === '/') {
            $uri = '/';
        }

        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            $regex = $this->compile($pattern);
            if (preg_match($regex, $uri, $matches)) {
                $params = array_filter(
                    $matches,
                    fn($k) => !is_int($k),
                    ARRAY_FILTER_USE_KEY
                );
                $this->invoke($handler, $params);
                return;
            }
        }

        $this->notFound();
    }

    private function compile(string $pattern): string
    {
        $pattern = '/' . trim($pattern, '/');
        $regex = preg_replace('#\{([a-zA-Z_]+)\}#', '(?P<$1>[^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }

    private function invoke($handler, array $params): void
    {
        // $handler = 'Controller@method' or 'Admin\Controller@method'
        [$class, $action] = explode('@', $handler);

        if (!class_exists($class)) {
            $this->loadController($class);
        }

        $controller = new $class();
        call_user_func_array([$controller, $action], $params);
    }

    private function loadController(string $class): void
    {
        $base = dirname(__DIR__) . '/controllers/';
        $path = $base . str_replace('\\', '/', $class) . '.php';
        if (is_file($path)) {
            require $path;
        }
    }

    private function notFound(): void
    {
        http_response_code(404);
        $controller = new \PageController();
        $controller->notFound();
    }
}
