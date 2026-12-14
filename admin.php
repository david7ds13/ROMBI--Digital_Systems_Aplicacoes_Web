<?php
require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/bd/ligacao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        if ($acao === 'arquivar') {
            $bd->prepare("UPDATE perfis SET arquivado_em = datetime('now') WHERE id = ?")->execute([$id]);
            $_SESSION['aviso'] = 'Perfil arquivado.';
        } elseif ($acao === 'reativar') {
            $bd->prepare('UPDATE perfis SET arquivado_em = NULL WHERE id = ?')->execute([$id]);
            $_SESSION['aviso'] = 'Perfil reativado.';
        } elseif ($acao === 'apagar') {
            $bd->prepare('DELETE FROM perfis WHERE id = ?')->execute([$id]);
            $_SESSION['aviso'] = 'Perfil apagado definitivamente.';
        }
    }

    header('Location: admin.php');
    exit;
}

$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);

$totalPerfis = (int) $bd->query('SELECT COUNT(*) FROM perfis')->fetchColumn();
$perfisAtivos = (int) $bd->query('SELECT COUNT(*) FROM perfis WHERE arquivado_em IS NULL')->fetchColumn();
$totalAcessos = (int) $bd->query('SELECT COALESCE(SUM(acessos), 0) FROM perfis')->fetchColumn();

$perfis = $bd->query('
    SELECT p.*, u.nome AS dono_nome
    FROM perfis p
    JOIN utilizadores u ON u.id = p.utilizador_id
    ORDER BY (p.arquivado_em IS NOT NULL) ASC, p.id ASC
')->fetchAll();

$tituloPagina = 'ROMBI - Administração';
$paginaAtual = 'admin';
$scriptPagina = 'js/admin.js';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="contentor">

        <div class="titulo-pagina">
            <h1>Administração</h1>
            <p>Negócios e perfis registados na plataforma.</p>
        </div>

        <?php if ($aviso): ?>
            <div class="aviso-sucesso"><?= e($aviso) ?></div>
        <?php endif; ?>

        <div id="estatisticas">
            <div class="estatistica">
                <div class="valor"><?= $perfisAtivos ?></div>
                <div class="descricao">Perfis ativos</div>
            </div>
            <div class="estatistica">
                <div class="valor"><?= $totalPerfis ?></div>
                <div class="descricao">Total de perfis</div>
            </div>
            <div class="estatistica">
                <div class="valor"><?= $totalAcessos ?></div>
                <div class="descricao">Acessos acumulados</div>
            </div>
        </div>

        <div class="colunas">
            <div class="caixa">
                <h2>Negócios e perfis</h2>
                <div class="tabela-scroll">
                    <table class="tabela">
                        <tr>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>Dono</th>
                            <th>Acessos</th>
                            <th>Estado</th>
                            <th>Ações</th>
                        </tr>
                        <?php foreach ($perfis as $perfil): ?>
                            <?php $arquivado = $perfil['arquivado_em'] !== null; ?>
                            <tr class="<?= $arquivado ? 'linha-arquivada' : '' ?>">
                                <td><?= e($perfil['nome']) ?></td>
                                <td><?= $perfil['tipo'] === 'pessoal' ? 'Pessoal' : 'Negócio' ?></td>
                                <td><?= e($perfil['dono_nome']) ?></td>
                                <td><?= (int) $perfil['acessos'] ?></td>
                                <td class="<?= $arquivado ? 'inativo' : 'ativo' ?>">
                                    <?= $arquivado ? 'Arquivado' : 'Ativo' ?>
                                </td>
                                <td>
                                    <div class="acoes-tabela">
                                        <a class="botao-pequeno" href="perfil.php?codigo=<?= urlencode($perfil['codigo']) ?>">Ver</a>
                                        <a class="botao-pequeno" href="criar-perfil.php?id=<?= (int) $perfil['id'] ?>">Editar</a>
                                        <form action="admin.php" method="post">
                                            <input type="hidden" name="id" value="<?= (int) $perfil['id'] ?>">
                                            <?php if ($arquivado): ?>
                                                <input type="hidden" name="acao" value="reativar">
                                                <button type="submit" class="botao-pequeno">Reativar</button>
                                            <?php else: ?>
                                                <input type="hidden" name="acao" value="arquivar">
                                                <button type="submit" class="botao-pequeno">Arquivar</button>
                                            <?php endif; ?>
                                        </form>
                                        <button type="button" class="botao-pequeno botao-perigo btn-abrir-apagar" data-id="<?= (int) $perfil['id'] ?>" data-nome="<?= e($perfil['nome']) ?>">Apagar</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <p><a class="botao" href="criar-perfil.php">Novo perfil</a></p>
            </div>
        </div>

        <dialog id="dialogo-apagar">
            <h2>Confirmar eliminação</h2>
            <p>Tens a certeza de que queres apagar o perfil <strong id="dialogo-nome"></strong>? Esta ação não pode ser desfeita.</p>
            <form action="admin.php" method="post" class="dialogo-acoes">
                <input type="hidden" name="acao" value="apagar">
                <input type="hidden" name="id" id="dialogo-id" value="">
                <button type="button" class="botao botao-branco" id="dialogo-cancelar">Cancelar</button>
                <button type="submit" class="botao botao-perigo">Apagar</button>
            </form>
        </dialog>

    </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
