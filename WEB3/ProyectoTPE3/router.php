<?php
require_once 'config.php';
require_once 'controller/ApiAlbumController.php';

class Router {
    private $routes = [];

    public function addRoute($uri, $method, $controllerMethod) {
        $this->routes[] = [
            'uri' => $uri,
            'method' => $method,
            'controllerMethod' => $controllerMethod
        ];
    }

    public function route($uri) {
        $uri = trim($uri, '/');
        $params = [];

        foreach ($this->routes as $route) {
            $routeUri = trim($route['uri'], '/');
            $pattern = preg_replace('/:[a-zA-Z0-9]+/', '([a-zA-Z0-9]+)', $routeUri);

            if (preg_match("#^$pattern$#", $uri, $matches) && $_SERVER['REQUEST_METHOD'] === $route['method']) {
                $params[':ID'] = $matches[1] ?? null;
                $this->callController($route['controllerMethod'], $params);
                return;
            }
        }

        require_once 'views/ApiView.php';
        $view = new ApiView();
        $view->response("Endpoint no encontrado", 404);
    }

    private function callController($controllerMethod, $params = []) {
        list($controllerName, $methodName) = explode('#', $controllerMethod);
        
        if (class_exists($controllerName) && method_exists($controllerName, $methodName)) {
            $controller = new $controllerName();
            $controller->$methodName($params);
        } else {
            require_once 'views/ApiView.php';
            $view = new ApiView();
            $view->response("Error interno: Controlador o método no encontrado", 500);
        }
    }
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$script_name = dirname($_SERVER['SCRIPT_NAME']);
$script_name = str_replace('\\', '/', $script_name); 

if (strpos($uri, $script_name) === 0) {
    $uri = substr($uri, strlen($script_name));
}

$router = new Router();

$router->addRoute('api/albumes', 'GET', 'ApiAlbumController#getAlbumes');
$router->addRoute('api/albumes/:ID', 'GET', 'ApiAlbumController#getAlbum');
$router->addRoute('api/albumes', 'POST', 'ApiAlbumController#createAlbum');
$router->addRoute('api/albumes/:ID', 'PUT', 'ApiAlbumController#updateAlbum');

$router->route($uri);