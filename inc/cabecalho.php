<?php
require_once __DIR__ . '/sessao.php';
$tituloPagina = $tituloPagina ?? 'ROMBI - Perfis Digitais';
$paginaAtual = $paginaAtual ?? '';
$utilizadorAtual = $_SESSION['utilizador'] ?? null;
?>
<!doctype html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina) ?></title>
    <link rel="icon" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=5">
</head>
<body>

    <header>
        <div class="contentor" id="barra">
            <a id="logo" href="index.php"><img src="imagens/logo-rombi.png" alt="logótipo da ROMBI"></a>

            <button type="button" id="menu-botao" aria-expanded="false" aria-controls="menu-principal">
                <span id="menu-icone" aria-hidden="true">☰</span> Menu
            </button>

            <nav id="menu-principal" class="escondido">
                <a class="nav-link<?= $paginaAtual === 'inicio' ? ' activo' : '' ?>" href="index.php">Início</a>
                <a class="nav-link<?= $paginaAtual === 'criar' ? ' activo' : '' ?>" href="templates.php">Criar Perfil</a>
                <a class="nav-link<?= $paginaAtual === 'perfil' ? ' activo' : '' ?>" href="perfil.php">Ver Exemplo</a>
                <a class="nav-link<?= $paginaAtual === 'contactos' ? ' activo' : '' ?>" href="contactos.php">Contactos</a>
                <?php if ($utilizadorAtual): ?>
                    <a class="nav-link<?= $paginaAtual === 'painel' ? ' activo' : '' ?>" href="painel.php">Painel</a>
                    <?php if (($utilizadorAtual['papel'] ?? '') === 'admin'): ?>
                        <a class="nav-link<?= $paginaAtual === 'admin' ? ' activo' : '' ?>" href="admin.php">Admin</a>
                    <?php endif; ?>
                    <form class="form-sair" action="sair.php" method="post">
                        <button type="submit" class="nav-link nav-sair">Sair</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link<?= $paginaAtual === 'entrar' ? ' activo' : '' ?>" href="entrar.php">Entrar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
