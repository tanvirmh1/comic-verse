<?php
// app/Core/Router.php
class Router {
    private $routes = [];

    public function get($uri, $action)  { $this->routes['GET'][$uri]  = $action; }
    public function post($uri, $action) { $this->routes['POST'][$uri] = $action; }

    public function dispatch($uri, $method) {
        $uri = trim(parse_url($uri, PHP_URL_PATH), '/');
        // Strip base path if needed
        $base = trim(BASE_URL, '/');
        if ($base && strpos($uri, $base) === 0) {
            $uri = trim(substr($uri, strlen($base)), '/');
        }
        if ($uri === '') $uri = 'login';

        if (isset($this->routes[$method][$uri])) {
            [$controller, $methodName] = $this->routes[$method][$uri];
            $obj = new $controller();
            return $obj->$methodName();
        }

        http_response_code(404);
        require __DIR__ . '/../Views/errors/404.php';
    }
}