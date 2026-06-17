<?php

namespace App\Core;

/**
 * Router
 *
 * DESIGN PATTERN: FRONT CONTROLLER
 * --------------------------------------------------
 * Toda requisição entra por um ÚNICO ponto (public/index.php).
 * Este Router recebe a "rota" e decide qual Controller/método executar.
 * Isso centraliza o controle de fluxo da aplicação.
 */
class Router
{
    /** Lista de rotas: 'nome.da.rota' => [Controller::class, 'metodo'] */
    private array $routes = [];

    /** Registra uma rota */
    public function add(string $route, array $handler): void
    {
        $this->routes[$route] = $handler;
    }

    /** Encontra a rota e chama o Controller correspondente */
    public function dispatch(string $route): void
    {
        $route = $route !== '' ? $route : 'login';

        if (!isset($this->routes[$route])) {
            http_response_code(404);
            echo '404 - Página não encontrada.';
            return;
        }

        [$class, $method] = $this->routes[$route];
        $controller = new $class();
        $controller->$method();
    }
}
