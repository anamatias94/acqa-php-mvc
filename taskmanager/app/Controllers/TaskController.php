<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Task;

/**
 * TaskController
 *
 * Camada "C" do MVC. Faz a ponte entre as telas (Views) e o Model (Task).
 * Implementa o CRUD completo: criar, listar, editar/atualizar e excluir.
 */
class TaskController extends Controller
{
    /** Tela "Nova Tarefa" */
    public function create(): void
    {
        $this->requireAuth();
        $this->view('tasks.create');
    }

    /** Salva a nova tarefa (INSERT) */
    public function store(): void
    {
        $this->requireAuth();

        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status      = $_POST['status'] ?? 'pendente';

        if ($title === '') {
            $this->view('tasks.create', [
                'errors' => ['O título é obrigatório.'],
                'old'    => ['title' => $title, 'description' => $description, 'status' => $status],
            ]);
            return;
        }

        $taskModel = new Task();
        $taskModel->create($_SESSION['user_id'], $title, $description, $status);

        $this->redirect('dashboard');
    }

    /** Tela "Editar Tarefa" */
    public function edit(): void
    {
        $this->requireAuth();

        $id = (int) ($_GET['id'] ?? 0);
        $taskModel = new Task();
        $task = $taskModel->find($id, $_SESSION['user_id']);

        if ($task === null) {
            $this->redirect('dashboard');
        }

        $this->view('tasks.edit', ['task' => $task]);
    }

    /** Salva a edição (UPDATE) */
    public function update(): void
    {
        $this->requireAuth();

        $id          = (int) ($_POST['id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status      = $_POST['status'] ?? 'pendente';

        $taskModel = new Task();

        if ($title === '') {
            $task = $taskModel->find($id, $_SESSION['user_id']);
            $this->view('tasks.edit', [
                'task'   => $task,
                'errors' => ['O título é obrigatório.'],
            ]);
            return;
        }

        $taskModel->update($id, $_SESSION['user_id'], $title, $description, $status);

        $this->redirect('dashboard');
    }

    /** Exclui a tarefa (DELETE) */
    public function delete(): void
    {
        $this->requireAuth();

        $id = (int) ($_GET['id'] ?? 0);
        $taskModel = new Task();
        $taskModel->delete($id, $_SESSION['user_id']);

        $this->redirect('dashboard');
    }
}
