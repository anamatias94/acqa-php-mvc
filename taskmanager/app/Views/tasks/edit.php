<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="page-head">
    <h1>Editar Tarefa</h1>
    <a href="index.php?route=dashboard" class="btn btn-secondary">Voltar</a>
</div>

<div class="card form-card">
    <?php if (!empty($errors)): ?>
        <div class="alert">
            <?php foreach ($errors as $err): ?>
                <p><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?route=tasks.update">
        <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">

        <label class="field">
            <span>Título</span>
            <input type="text" name="title" value="<?= e($task['title']) ?>" required autofocus>
        </label>
        <label class="field">
            <span>Descrição</span>
            <textarea name="description" rows="4"><?= e($task['description']) ?></textarea>
        </label>
        <label class="field">
            <span>Status</span>
            <select name="status">
                <option value="pendente"  <?= $task['status'] === 'pendente'  ? 'selected' : '' ?>>Pendente</option>
                <option value="fazendo"   <?= $task['status'] === 'fazendo'   ? 'selected' : '' ?>>Fazendo</option>
                <option value="concluida" <?= $task['status'] === 'concluida' ? 'selected' : '' ?>>Concluída</option>
            </select>
        </label>
        <div class="form-actions">
            <button type="submit" class="btn">Atualizar</button>
            <a href="index.php?route=dashboard" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
