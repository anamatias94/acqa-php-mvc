<?php
require dirname(__DIR__) . '/layout/header.php';

// rótulos amigáveis para o status
$statusLabels = [
    'pendente'  => 'Pendente',
    'fazendo'   => 'Fazendo',
    'concluida' => 'Concluída',
];
?>

<div class="page-head">
    <h1>Minhas Tarefas</h1>
    <a href="index.php?route=tasks.create" class="btn">+ Nova Tarefa</a>
</div>

<?php if (empty($tasks)): ?>
    <div class="card empty">
        <p>Você ainda não tem tarefas.</p>
        <a href="index.php?route=tasks.create" class="btn">Criar primeira tarefa</a>
    </div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Status</th>
                    <th class="ta-right">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td class="td-title"><?= e($task['title']) ?></td>
                    <td class="muted"><?= e($task['description']) ?></td>
                    <td>
                        <span class="badge badge-<?= e($task['status']) ?>">
                            <?= e($statusLabels[$task['status']] ?? $task['status']) ?>
                        </span>
                    </td>
                    <td class="ta-right actions">
                        <a class="btn btn-sm" href="index.php?route=tasks.edit&id=<?= (int) $task['id'] ?>">Editar</a>
                        <a class="btn btn-sm btn-danger"
                           href="index.php?route=tasks.delete&id=<?= (int) $task['id'] ?>"
                           onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
