<?php

require_once __DIR__ . '/so-sessao.php';

if (($_SESSION['utilizador']['papel'] ?? '') !== 'admin') {
    $_SESSION['aviso_erro'] = 'Área reservada à administração.';
    header('Location: painel.php');
    exit;
}
