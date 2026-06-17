<?php
/**
 * public/index.php
 *
 * PONTO DE ENTRADA ÚNICO da aplicação (DESIGN PATTERN: FRONT CONTROLLER).
 * Toda requisição passa por aqui. Este arquivo:
 *   1. inicia a sessão
 *   2. registra o autoloader (carrega as classes automaticamente)
 *   3. define funções utilitárias (e() para escapar HTML)
 *   4. registra as rotas e despacha para o Controller certo
 */

session_start();

/**
 * Autoloader PSR-4 (sem precisar de Composer).
 * Converte "App\Core\Database" em ".../app/Core/Database.php".
 */
spl_autoload_register(function (string $class): void {
    $prefix  = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';

    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

/** Escapa HTML para evitar XSS. Use sempre que imprimir dados do usuário. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\TaskController;

$router = new Router();

// ---- Autenticação ----
$router->add('login',           [AuthController::class, 'showLogin']);
$router->add('login.submit',    [AuthController::class, 'login']);
$router->add('register',        [AuthController::class, 'showRegister']);
$router->add('register.submit', [AuthController::class, 'register']);
$router->add('logout',          [AuthController::class, 'logout']);

// ---- Dashboard ----
$router->add('dashboard',       [DashboardController::class, 'index']);

// ---- Tarefas (CRUD) ----
$router->add('tasks.create',    [TaskController::class, 'create']);
$router->add('tasks.store',     [TaskController::class, 'store']);
$router->add('tasks.edit',      [TaskController::class, 'edit']);
$router->add('tasks.update',    [TaskController::class, 'update']);
$router->add('tasks.delete',    [TaskController::class, 'delete']);

// Lê a rota da URL (?route=...) e executa
$route = $_GET['route'] ?? 'login';
$router->dispatch($route);
