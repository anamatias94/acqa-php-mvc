<?php $loggedIn = !empty($_SESSION['user_id']); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="brand-dot"></span> Gerenciador de Tarefas
    </div>
    <?php if ($loggedIn): ?>
    <nav class="nav">
        <span class="nav-user">Olá, <?= e($_SESSION['user_name']) ?></span>
        <a href="index.php?route=dashboard">Dashboard</a>
        <a href="index.php?route=logout" class="nav-logout">Sair</a>
    </nav>
    <?php endif; ?>
</header>
<main class="container">
