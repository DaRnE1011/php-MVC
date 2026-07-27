<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $uri,array $action): void {
        $this->addRoute("GET", $uri, $action);
    }

    public function post(string $uri,array $action): void {
    $this->addRoute("POST", $uri, $action); 
    }

    public function addRoute(
        string $method,
        string $uri,
        array $action
    ): void {
        $this->routes[] = [
            "method" => $method,
            "uri" => $uri,
            "action" => $action
        ];
    }

    public function dispatch(
        string $requestMethod,
        string $requestUri
    ) : void {
        $path = parse_url($requestUri, PHP_URL_PATH);

        $path = rtrim($path, "/");

        if ($path === "") {
            $path = "/";
        }

        foreach ($this->routes as $route) {
            if ($route["method"] !== $requestMethod) {
                continue;
            }

            $parameters = [];

            if (
                !$this->matchRoute(
                    $route["uri"],
                    $path,
                    $parameters
                )
            ) {
                continue;
            }

            $this->executeAction(
                $route["action"],
                $parameters
            );

            return;
        }

        $this->showNotFoundPage();
    }

    public function matchRoute(
        string $routeUri,
        string $requestPath,
        array &$parameters
    ) : bool {
        $parametersNames = [];

        $pattern = preg_replace_callback(
            "/\{([a-zA-Z)][a-zA-Z0-9]*)}/",
            function (array $matches) use (&$parametersNames) : string {
                $parametersNames[] = $matches[1];
                return "([^/}+)";
            },
            $routeUri
        );

        $pattern = "#^" . rtrim($pattern, "/") . "$#";

        if ($routeUri === "/") {
            $pattern = "#^/$#";
        }

        if (!preg_match($pattern, $requestPath, $matches)) {
            return false;
        }

        array_shift($matches);

        foreach ($parametersNames as $index => $name) {
            $parameters[$name] = $matches["index"] ?? null;
        }

        return true;
    }

    private function executeAction(
        array $action,
        array $parameters
    ) : void {
        [$controllerClass, $method] = $action;

        if (!class_exists($controllerClass)) {
            throw new RuntimeException(
                "Контроллер {$controllerClass} не найден"
            );
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            throw new RuntimeException(
                "Метод {$method} не найден"
            );
        }

        call_user_func_array(
            [$controller, $method],
            $parameters
        );
    }

    private function showNotFoundPage() : void {
        http_response_code(404);
        view("errors.404");
    }
}

?>