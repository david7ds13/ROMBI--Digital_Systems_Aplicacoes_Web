<?php

$ficheiroBD = __DIR__ . '/rombi.sqlite';

try {
    $bd = new PDO('sqlite:' . $ficheiroBD);
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bd->exec('PRAGMA foreign_keys = ON');

    $bd->exec(file_get_contents(__DIR__ . '/esquema.sql'));
    $bd->exec(file_get_contents(__DIR__ . '/dados.sql'));

    $utilizadores = $bd->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn();
    $perfis = $bd->query('SELECT COUNT(*) FROM perfis')->fetchColumn();
    $blocos = $bd->query('SELECT COUNT(*) FROM blocos')->fetchColumn();

    $mensagem = "Base de dados criada: $utilizadores utilizadores, $perfis perfis e $blocos blocos.";
} catch (PDOException $erro) {
    http_response_code(500);
    $mensagem = 'Erro ao criar a base de dados: ' . $erro->getMessage();
}

if (PHP_SAPI === 'cli') {
    echo $mensagem . PHP_EOL;
} else {
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Criar base de dados</title>';
    echo '<p>' . htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') . '</p>';
}
