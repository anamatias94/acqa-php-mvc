<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Task;

/**
 * DashboardController
 *
 * Camada "C" do MVC. Monta a página inicial (Dashboard) com a lista de
 * tarefas do usuário que está logado.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(); // só acessa se estiver logado

        $taskModel = new Task();
        $tasks = $taskModel->allByUser($_SESSION['user_id']);

        $this->view('dashboard.index', ['tasks' => $tasks]);
    }
}
