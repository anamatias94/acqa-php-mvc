<?php

namespace App\Core;

/**
 * Controller (base)
 *
 * Classe-mãe de todos os Controllers do sistema.
 * Concentra funções que todo controller precisa: renderizar uma view,
 * redirecionar e exigir login.
 */
class Controller
{
    /**
     * Renderiza uma view (a camada "V" do MVC).
     * Ex.: $this->view('auth.login', ['errors' => $errors])
     */
    protected function view(string $view, array $data = []): void
    {
        // transforma 'auth.login' em 'auth/login'
        $path = str_replace('.', '/', $view);
        $viewFile = dirname(__DIR__) . '/Views/' . $path . '.php';

        if (!file_exists($viewFile)) {
            die("View não encontrada: {$view}");
        }

        // disponibiliza as variáveis ($data) dentro da view
        extract($data);
        require $viewFile;
    }

    /** Redireciona para outra rota */
    protected function redirect(string $route): void
    {
        header('Location: index.php?route=' . $route);
        exit;
    }

    /** Bloqueia o acesso se o usuário não estiver logado */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('login');
        }
    }
}
