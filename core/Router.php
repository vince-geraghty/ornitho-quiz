<?php

class Router {
    private $routes = [];

    public function add($method, $url, $controller, $action) {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'url'        => $url,
            'controller' => $controller,
            'action'     => $action
        ];
    }

    public function dispatch($url) {
        $httpMethod = $_SERVER['REQUEST_METHOD'];
        // parse_url() prend « //feed/ » pour un nom de domaine : l'accueil serait servi en 200.
        if(str_starts_with($url, '//')){
            throw new NotFoundException('Page inconnue : ' . $url);
        }

        $url = parse_url($url, PHP_URL_PATH);
        $url = rtrim($url, '/') ?: '/';

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/:([a-z]+)/', '([^/]+)', $route['url']);
            if (
                ($route['method'] === $httpMethod || ($httpMethod ==='HEAD' && $route['method'] === 'GET')) &&
                preg_match('#^' . $pattern . '$#', $url, $matches)
            ) {
                array_shift($matches);
                $controllerName = $route['controller'];
                $actionName     = $route['action'];

                if (!class_exists($controllerName)) {
                    throw new LogicException('Controleur introuvable : ' . $controllerName);
                }

                $controller = new $controllerName();

                if (!method_exists($controller, $actionName)) {
                    throw new LogicException('Méthode introuvable : ' . $actionName);
                }

                return $controller->$actionName(...$matches);
            }
        }

        throw new NotFoundException('Route inconnue : ' . $url);
    }
}