<?php
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/bd/ligacao.php';

$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);

$codigo = trim($_GET['codigo'] ?? 'cafe-mondego');
if ($codigo === '') {
    $codigo = 'cafe-mondego';
}

$stmt = $bd->prepare('SELECT * FROM perfis WHERE codigo = ?');
$stmt->execute([$codigo]);
$perfil = $stmt->fetch();

if (!$perfil) {
    http_response_code(404);
    $tituloPagina = 'ROMBI - Perfil não encontrado';
    $paginaAtual = 'perfil';
    require __DIR__ . '/inc/cabecalho.php';
    ?>
    <main class="contentor">
        <div class="titulo-pagina">
            <h1>Perfil não encontrado</h1>
            <p>O perfil pedido não existe ou foi removido.</p>
            <p><a class="botao" href="index.php">Voltar ao início</a></p>
        </div>
    </main>
    <?php
    require __DIR__ . '/inc/rodape.php';
    exit;
}

$bd->prepare('UPDATE perfis SET acessos = acessos + 1 WHERE id = ?')->execute([$perfil['id']]);

$stmtBlocos = $bd->prepare('SELECT * FROM blocos WHERE perfil_id = ? AND ativo = 1 ORDER BY id ASC');
$stmtBlocos->execute([$perfil['id']]);
$blocos = $stmtBlocos->fetchAll();

$temMenu = false;
foreach ($blocos as $b) {
    if ($b['tipo'] === 'menu') {
        $temMenu = true;
        break;
    }
}

$avatarSrc = $perfil['codigo'] === 'cafe-mondego'
    ? 'imagens/avatares/cafe-mondego.svg'
    : 'imagens/avatares/avatar-padrao.svg';

$classeTema = $perfil['tema'] === 'escuro' ? ' tema-escuro' : '';
?>
<!doctype html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($perfil['nome']) ?></title>
    <link rel="icon" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/style.css?v=5">
</head>
<body>

    <main id="pagina-perfil">
        <?php if ($aviso): ?>
            <div class="aviso-sucesso"><?= e($aviso) ?></div>
        <?php endif; ?>

        <div class="perfil<?= $classeTema ?>">
            <div class="capa"></div>
            <img class="avatar" src="<?= e($avatarSrc) ?>" alt="logótipo de <?= e($perfil['nome']) ?>">
            <h1><?= e($perfil['nome']) ?></h1>
            <p class="categoria"><?= e($perfil['categoria']) ?></p>
            <p class="bio"><?= e($perfil['bio']) ?></p>

            <div class="acoes">
                <a href="tel:<?= e($perfil['telefone']) ?>"><img src="imagens/icons/ic--baseline-phone.svg" alt="ligar"></a>
                <a href="https://wa.me/351<?= e(preg_replace('/\D+/', '', $perfil['telefone'])) ?>" target="_blank"><img src="imagens/icons/ic--baseline-whatsapp.svg" alt="whatsapp"></a>
                <?php if (!empty($perfil['morada'])): ?>
                    <a href="https://maps.google.com/?q=<?= urlencode($perfil['morada']) ?>" target="_blank"><img src="imagens/icons/ic--baseline-directions.svg" alt="direções"></a>
                <?php endif; ?>
            </div>

            <div class="lista-botoes">
                <?php if ($perfil['codigo'] === 'cafe-mondego'): ?>
                    <a class="botao-link principal" href="contactos/cafe-mondego.vcf" download>Guardar Contacto</a>
                <?php else: ?>
                    <a class="botao-link principal" href="mailto:<?= e($perfil['email']) ?>">Enviar Email</a>
                <?php endif; ?>
                <?php if ($temMenu): ?>
                    <a class="botao-link" href="#bloco-menu"><img src="imagens/icons/ic--baseline-restaurant-menu.svg" alt="">Ver Menu</a>
                <?php endif; ?>
            </div>

            <?php foreach ($blocos as $bloco): ?>
                <?php if ($bloco['tipo'] === 'google'): ?>
                    <div class="bloco-perfil">
                        <h2><img src="imagens/icons/mdi--google.svg" alt=""> <?= e($bloco['titulo']) ?></h2>
                        <p class="estrelas">★★★★★</p>
                        <p><?= e($bloco['conteudo']) ?></p>
                        <a class="botao" href="<?= e($perfil['google_url'] ?: 'https://www.google.com/maps') ?>" target="_blank">Avaliar no Google</a>
                    </div>
                <?php elseif ($bloco['tipo'] === 'menu'): ?>
                    <div class="bloco-perfil" id="bloco-menu">
                        <h2><img src="imagens/icons/ic--baseline-restaurant-menu.svg" alt=""> <?= e($bloco['titulo']) ?></h2>
                        <ul class="lista-menu">
                            <?php foreach (explode('|', $bloco['conteudo']) as $linha): ?>
                                <?php $partes = explode(' - ', $linha, 2); ?>
                                <li>
                                    <span><?= e($partes[0]) ?></span>
                                    <span><?= e($partes[1] ?? '') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php elseif ($bloco['tipo'] === 'recomendacoes'): ?>
                    <div class="bloco-perfil">
                        <h2><img src="imagens/icons/ic--baseline-star-azul.svg" alt=""> <?= e($bloco['titulo']) ?></h2>
                        <ul class="lista-menu">
                            <?php foreach (explode('|', $bloco['conteudo']) as $linha): ?>
                                <?php $partes = explode(' - ', $linha, 2); ?>
                                <li>
                                    <span><?= e($partes[0]) ?></span>
                                    <span><?= e($partes[1] ?? '') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php elseif ($bloco['tipo'] === 'wifi'): ?>
                    <?php $wifi = explode('|', $bloco['conteudo'], 2); ?>
                    <div class="bloco-perfil">
                        <h2><img src="imagens/icons/ic--baseline-wifi.svg" alt=""> <?= e($bloco['titulo']) ?></h2>
                        <p>Rede: <strong><?= e($wifi[0] ?? '') ?></strong></p>
                        <p>Palavra-passe: <strong><?= e($wifi[1] ?? '') ?></strong></p>
                    </div>
                <?php elseif ($bloco['tipo'] === 'horario'): ?>
                    <div class="bloco-perfil">
                        <h2><img src="imagens/icons/ic--baseline-schedule.svg" alt=""> <?= e($bloco['titulo']) ?></h2>
                        <table class="tabela-horario">
                            <?php foreach (explode(';', $bloco['conteudo']) as $linha): ?>
                                <?php $dias = explode('|', $linha, 2); ?>
                                <tr>
                                    <td><?= e($dias[0] ?? '') ?></td>
                                    <td><?= e($dias[1] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php elseif ($bloco['tipo'] === 'galeria'): ?>
                    <div class="bloco-perfil">
                        <h2><img src="imagens/icons/ic--baseline-photo-library.svg" alt=""> <?= e($bloco['titulo']) ?></h2>
                        <div id="galeria">
                            <div class="foto foto1"><img src="imagens/icons/mdi--coffee-branco.svg" alt="galeria 1"></div>
                            <div class="foto foto2"><img src="imagens/icons/mdi--food-croissant-branco.svg" alt="galeria 2"></div>
                            <div class="foto foto3"><img src="imagens/icons/mdi--cake-variant-branco.svg" alt="galeria 3"></div>
                            <div class="foto foto4"><img src="imagens/icons/ic--baseline-store-branco.svg" alt="galeria 4"></div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="acoes">
                <?php if (!empty($perfil['instagram'])): ?>
                    <a href="<?= e($perfil['instagram']) ?>" target="_blank"><img src="imagens/icons/mdi--instagram.svg" alt="instagram"></a>
                <?php endif; ?>
                <?php if (!empty($perfil['facebook'])): ?>
                    <a href="<?= e($perfil['facebook']) ?>" target="_blank"><img src="imagens/icons/mdi--facebook.svg" alt="facebook"></a>
                <?php endif; ?>
            </div>

            <p class="rodape-perfil">Perfil criado com <a href="index.php">ROMBI</a></p>
        </div>
    </main>

</body>
</html>
