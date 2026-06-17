<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="card auth-card">
    <h1>Entrar</h1>
    <p class="muted">Acesse sua conta para ver suas tarefas.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert">
            <?php foreach ($errors as $err): ?>
                <p><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?route=login.submit">
        <label class="field">
            <span>E-mail</span>
            <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required autofocus>
        </label>
        <label class="field">
            <span>Senha</span>
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn btn-block">Entrar</button>
    </form>

    <p class="muted center">Não tem conta? <a href="index.php?route=register">Cadastre-se</a></p>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
