<?php
class Router {
    private $routes = [];

    public function get($uri, $action)  { $this->routes['GET'][trim($uri, '/')]  = $action; }
    public function post($uri, $action) { $this->routes['POST'][trim($uri, '/')] = $action; }

    public function dispatch($uri, $method) {
        $path = trim(parse_url($uri, PHP_URL_PATH), '/');
        $base = trim(BASE_URL, '/');
        if ($base !== '' && strpos($path, $base) === 0) {
            $path = trim(substr($path, strlen($base)), '/');
        }
        if ($path === 'index.php' || strpos($path, 'index.php/') === 0) {
            $path = trim(substr($path, strlen('index.php')), '/');
        }
        if ($path === '') $path = 'login';

        if (isset($this->routes[$method][$path])) {
            [$controller, $methodName] = $this->routes[$method][$path];
            return (new $controller())->$methodName();
        }

        http_response_code(404);
        require __DIR__ . '/../Views/errors/404.php';
    }
}