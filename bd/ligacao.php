<?php

$ficheiroBD = __DIR__ . '/rombi.sqlite';

if (!file_exists($ficheiroBD)) {
    http_response_code(500);
    echo 'Base de dados não encontrada. Corre primeiro bd/criar-bd.php.';
    exit;
}

$bd = new PDO('sqlite:' . $ficheiroBD);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$bd->exec('PRAGMA foreign_keys = ON');
