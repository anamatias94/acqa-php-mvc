<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="card auth-card">
    <h1>Criar conta</h1>
    <p class="muted">Preencha os dados para se cadastrar.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert">
            <?php foreach ($errors as $err): ?>
                <p><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?route=register.submit">
        <label class="field">
            <span>Nome</span>
            <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" required autofocus>
        </label>
        <label class="field">
            <span>E-mail</span>
            <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
        </label>
        <label class="field">
            <span>Senha (mín. 6 caracteres)</span>
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn btn-block">Cadastrar</button>
    </form>

    <p class="muted center">Já tem conta? <a href="index.php?route=login">Entrar</a></p>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
