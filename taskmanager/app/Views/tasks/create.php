<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="page-head">
    <h1>Nova Tarefa</h1>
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

    <form method="post" action="index.php?route=tasks.store">
        <label class="field">
            <span>Título</span>
            <input type="text" name="title" value="<?= e($old['title'] ?? '') ?>" required autofocus>
        </label>
        <label class="field">
            <span>Descrição</span>
            <textarea name="description" rows="4"><?= e($old['description'] ?? '') ?></textarea>
        </label>
        <label class="field">
            <span>Status</span>
            <select name="status">
                <option value="pendente">Pendente</option>
                <option value="fazendo">Fazendo</option>
                <option value="concluida">Concluída</option>
            </select>
        </label>
        <div class="form-actions">
            <button type="submit" class="btn">Salvar</button>
            <a href="index.php?route=dashboard" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
