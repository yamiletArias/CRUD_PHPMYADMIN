<?php

class Router {
    private $routes = [];

    public function get($path, $action) {
        $this->addRoute('GET', $path, $action);
    }

    public function post($path, $action) {
        $this->addRoute('POST', $path, $action);
    }

    private function addRoute($method, $path, $action) {
        $this->routes[] = [
            'method' => $method,
            'path'   => $path,
            'action' => $action
        ];
    }

    public function run() {
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        // Quitar el prefijo "/backend/public"
        $basePath = '/backend/public';
        if (str_starts_with($requestUri, $basePath)) {
            $requestUri = substr($requestUri, strlen($basePath));
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $route['path'] === $requestUri) {
                return $this->dispatch($route['action']);
            }
        }

        http_response_code(404);
        echo json_encode(['error' => 'Ruta no encontrada']);
    }


    private function dispatch($action) {
        list($controllerName, $methodName) = explode('@', $action);

        $controllerFile = __DIR__ . '/../app/Controllers/' . $controllerName . '.php';
        if (!file_exists($controllerFile)) {
            throw new Exception("Controlador $controllerName no encontrado");
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        return $controller->$methodName($data);
    }
}
