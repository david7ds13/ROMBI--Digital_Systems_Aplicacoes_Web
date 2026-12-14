<?php
require __DIR__ . '/inc/so-sessao.php';
require __DIR__ . '/bd/ligacao.php';

$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);

$avisoErro = $_SESSION['aviso_erro'] ?? '';
unset($_SESSION['aviso_erro']);

$utilizador = $_SESSION['utilizador'];

$stmtPerfil = $bd->prepare('SELECT * FROM perfis WHERE utilizador_id = ? AND arquivado_em IS NULL ORDER BY id ASC LIMIT 1');
$stmtPerfil->execute([$utilizador['id']]);
$perfil = $stmtPerfil->fetch();

if (!$perfil) {
    $perfil = $bd->query('SELECT * FROM perfis WHERE arquivado_em IS NULL ORDER BY id ASC LIMIT 1')->fetch();
}

$blocos = [];
$totalCliques = 0;
$blocosAtivos = 0;

if ($perfil) {
    $stmtBlocos = $bd->prepare('SELECT * FROM blocos WHERE perfil_id = ? ORDER BY id ASC');
    $stmtBlocos->execute([$perfil['id']]);
    $blocos = $stmtBlocos->fetchAll();

    foreach ($blocos as $b) {
        $totalCliques += (int) $b['cliques'];
        if ((int) $b['ativo'] === 1) {
            $blocosAtivos++;
        }
    }
}

$icones = [
    'menu' => 'imagens/icons/ic--baseline-restaurant-menu.svg',
    'wifi' => 'imagens/icons/ic--baseline-wifi.svg',
    'google' => 'imagens/icons/mdi--google.svg',
    'galeria' => 'imagens/icons/ic--baseline-photo-library.svg',
    'horario' => 'imagens/icons/ic--baseline-schedule.svg',
    'recomendacoes' => 'imagens/icons/ic--baseline-star-azul.svg',
];

$tituloPagina = 'ROMBI - Painel';
$paginaAtual = 'painel';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="contentor">

        <div class="titulo-pagina">
            <h1>Olá, <?= e($utilizador['nome']) ?></h1>
            <?php if ($perfil): ?>
                <p>Resumo do perfil de <strong><?= e($perfil['nome']) ?></strong>.</p>
            <?php else: ?>
                <p>Ainda não tens nenhum perfil ativo.</p>
            <?php endif; ?>
        </div>

        <?php if ($aviso): ?>
            <div class="aviso-sucesso"><?= e($aviso) ?></div>
        <?php endif; ?>
        <?php if ($avisoErro): ?>
            <div class="aviso-erro"><?= e($avisoErro) ?></div>
        <?php endif; ?>

        <?php if ($perfil): ?>
            <div id="estatisticas">
                <div class="estatistica">
                    <div class="valor"><?= (int) $perfil['acessos'] ?></div>
                    <div class="descricao">Acessos ao perfil</div>
                </div>
                <div class="estatistica">
                    <div class="valor"><?= $totalCliques ?></div>
                    <div class="descricao">Cliques nos blocos</div>
                </div>
                <div class="estatistica">
                    <div class="valor"><?= $blocosAtivos ?></div>
                    <div class="descricao">Blocos ativos</div>
                </div>
                <div class="estatistica">
                    <div class="valor"><?= e(ucfirst($perfil['tema'])) ?></div>
                    <div class="descricao">Tema do perfil</div>
                </div>
            </div>

            <div class="colunas">

                <div class="caixa">
                    <h2>Blocos do perfil</h2>
                    <div class="tabela-scroll">
                        <table class="tabela">
                            <tr>
                                <th>Bloco</th>
                                <th>Cliques</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                            <?php foreach ($blocos as $bloco): ?>
                                <tr>
                                    <td>
                                        <img src="<?= e($icones[$bloco['tipo']] ?? 'imagens/icons/ic--baseline-star-azul.svg') ?>" alt="">
                                        <?= e($bloco['titulo']) ?>
                                    </td>
                                    <td><?= (int) $bloco['cliques'] ?></td>
                                    <td class="<?= (int) $bloco['ativo'] === 1 ? 'ativo' : 'inativo' ?>">
                                        <?= (int) $bloco['ativo'] === 1 ? 'Ativo' : 'Inativo' ?>
                                    </td>
                                    <td><a href="criar-perfil.php?id=<?= (int) $perfil['id'] ?>">Editar</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                    <p><a class="botao" href="criar-perfil.php?id=<?= (int) $perfil['id'] ?>">Editar perfil</a></p>
                </div>

                <div class="caixa pequena">
                    <h2>O teu QR Code</h2>
                    <img src="imagens/qr-cafe-mondego.svg" alt="QR Code do perfil <?= e($perfil['nome']) ?>">
                    <p>rombi.pt/p/<?= e($perfil['codigo']) ?></p>
                    <a class="botao" href="imagens/qr-cafe-mondego.svg" download>Descarregar</a>
                    <a class="botao botao-branco" href="perfil.php?codigo=<?= urlencode($perfil['codigo']) ?>">Ver perfil</a>
                </div>

            </div>
        <?php else: ?>
            <p><a class="botao" href="templates.php">Criar o primeiro perfil</a></p>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
