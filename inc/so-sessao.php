<?php

require_once __DIR__ . '/sessao.php';

if (empty($_SESSION['utilizador'])) {
    $_SESSION['aviso_erro'] = 'Inicia sessão para aceder a esta área.';
    header('Location: entrar.php');
    exit;
}
