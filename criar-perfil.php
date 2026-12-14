<?php
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/bd/ligacao.php';

function gerarCodigoSlug(PDO $bd, string $nome): string
{
    $mapa = [
        'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
        'é' => 'e', 'ê' => 'e', 'í' => 'i',
        'ó' => 'o', 'õ' => 'o', 'ô' => 'o',
        'ú' => 'u', 'ç' => 'c',
    ];
    $texto = strtr(mb_strtolower($nome, 'UTF-8'), $mapa);
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', $texto), '-');
    if ($slug === '') {
        $slug = 'perfil';
    }

    $candidato = $slug;
    $contador = 2;
    $stmt = $bd->prepare('SELECT COUNT(*) FROM perfis WHERE codigo = ?');
    while (true) {
        $stmt->execute([$candidato]);
        if ((int) $stmt->fetchColumn() === 0) {
            return $candidato;
        }
        $candidato = $slug . '-' . $contador;
        $contador++;
    }
}

$conteudosPadrao = [
    'menu' => ['Menu', 'Produto principal - 2,00 €|Serviço base - 5,00 €'],
    'wifi' => ['Wi-Fi grátis', 'Rede_Clientes|rombi2026'],
    'horario' => ['Horário', 'Segunda a sexta|09:00 - 19:00;Sábado|09:00 - 13:00;Domingo|Fechado'],
    'google' => ['Avaliar no Google', 'Gostou da visita? Deixe a sua avaliação no Google.'],
    'galeria' => ['Galeria', 'Foto 1|Foto 2|Foto 3|Foto 4'],
];

$blocosPermitidos = array_keys($conteudosPadrao);

$idEdicao = null;
if (isset($_GET['id']) || isset($_POST['id'])) {
    $idEdicao = filter_var($_POST['id'] ?? $_GET['id'], FILTER_VALIDATE_INT);
    if (!$idEdicao || $idEdicao < 1) {
        http_response_code(404);
        $tituloPagina = 'ROMBI - Perfil não encontrado';
        $paginaAtual = 'criar';
        require __DIR__ . '/inc/cabecalho.php';
        echo '<main class="contentor"><div class="titulo-pagina"><h1>Perfil não encontrado</h1><p><a class="botao" href="templates.php">Voltar</a></p></div></main>';
        require __DIR__ . '/inc/rodape.php';
        exit;
    }
}

$perfilAtual = null;
$dados = [
    'tipo' => 'negocio',
    'nome' => '',
    'categoria' => '',
    'bio' => '',
    'telefone' => '',
    'email' => '',
    'morada' => '',
    'instagram' => '',
    'facebook' => '',
    'linkedin' => '',
    'google_url' => '',
    'tema' => 'claro',
];
$blocosSelecionados = ['menu'];

if ($idEdicao !== null) {
    $stmt = $bd->prepare('SELECT * FROM perfis WHERE id = ?');
    $stmt->execute([$idEdicao]);
    $perfilAtual = $stmt->fetch();

    if (!$perfilAtual) {
        http_response_code(404);
        $tituloPagina = 'ROMBI - Perfil não encontrado';
        $paginaAtual = 'criar';
        require __DIR__ . '/inc/cabecalho.php';
        echo '<main class="contentor"><div class="titulo-pagina"><h1>Perfil não encontrado</h1><p><a class="botao" href="templates.php">Voltar</a></p></div></main>';
        require __DIR__ . '/inc/rodape.php';
        exit;
    }

    foreach ($dados as $chave => $valor) {
        $dados[$chave] = $perfilAtual[$chave] ?? '';
    }

    $stmtBlocos = $bd->prepare('SELECT tipo FROM blocos WHERE perfil_id = ? AND ativo = 1');
    $stmtBlocos->execute([$idEdicao]);
    $blocosSelecionados = $stmtBlocos->fetchAll(PDO::FETCH_COLUMN);
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados['tipo'] = ($_POST['tipo'] ?? '') === 'pessoal' ? 'pessoal' : 'negocio';
    $dados['nome'] = trim($_POST['nome'] ?? '');
    $dados['categoria'] = trim($_POST['categoria'] ?? '');
    $dados['bio'] = trim($_POST['bio'] ?? '');
    $dados['telefone'] = trim($_POST['telefone'] ?? '');
    $dados['email'] = trim($_POST['email'] ?? '');
    $dados['morada'] = trim($_POST['morada'] ?? '');
    $dados['instagram'] = trim($_POST['instagram'] ?? '');
    $dados['facebook'] = trim($_POST['facebook'] ?? '');
    $dados['linkedin'] = trim($_POST['linkedin'] ?? '');
    $dados['google_url'] = trim($_POST['google'] ?? '');
    $dados['tema'] = ($_POST['tema'] ?? '') === 'escuro' ? 'escuro' : 'claro';

    $listaBruta = explode(',', $_POST['blocos_escolhidos'] ?? '');
    $blocosSelecionados = [];
    foreach ($listaBruta as $item) {
        $limpo = trim($item);
        if (in_array($limpo, $blocosPermitidos, true) && !in_array($limpo, $blocosSelecionados, true)) {
            $blocosSelecionados[] = $limpo;
        }
    }

    if (mb_strlen($dados['nome']) < 2) {
        $erros['nome'] = 'Indica o nome do perfil (mínimo 2 caracteres).';
    }
    if ($dados['telefone'] === '') {
        $erros['telefone'] = 'Indica um número de telemóvel.';
    }
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Indica um email válido.';
    }

    if (!$erros) {
        if ($perfilAtual) {
            $sql = 'UPDATE perfis SET nome = ?, tipo = ?, categoria = ?, bio = ?, telefone = ?, email = ?, morada = ?, instagram = ?, facebook = ?, linkedin = ?, google_url = ?, tema = ? WHERE id = ?';
            $bd->prepare($sql)->execute([
                $dados['nome'],
                $dados['tipo'],
                $dados['categoria'] ?: 'Negócio local',
                $dados['bio'] ?: 'Perfil digital criado na ROMBI.',
                $dados['telefone'],
                $dados['email'],
                $dados['morada'],
                $dados['instagram'],
                $dados['facebook'],
                $dados['linkedin'],
                $dados['google_url'],
                $dados['tema'],
                $perfilAtual['id'],
            ]);

            foreach ($blocosPermitidos as $tipoBloco) {
                $estaAtivo = in_array($tipoBloco, $blocosSelecionados, true) ? 1 : 0;
                $stmtExiste = $bd->prepare('SELECT id FROM blocos WHERE perfil_id = ? AND tipo = ?');
                $stmtExiste->execute([$perfilAtual['id'], $tipoBloco]);
                $blocoExistente = $stmtExiste->fetchColumn();

                if ($blocoExistente) {
                    $bd->prepare('UPDATE blocos SET ativo = ? WHERE id = ?')->execute([$estaAtivo, $blocoExistente]);
                } elseif ($estaAtivo === 1) {
                    $padrao = $conteudosPadrao[$tipoBloco];
                    $bd->prepare('INSERT INTO blocos (perfil_id, tipo, titulo, conteudo, cliques, ativo) VALUES (?, ?, ?, ?, 0, 1)')
                        ->execute([$perfilAtual['id'], $tipoBloco, $padrao[0], $padrao[1]]);
                }
            }

            $_SESSION['aviso'] = 'Perfil "' . $dados['nome'] . '" atualizado com sucesso.';
            if (($_SESSION['utilizador']['papel'] ?? '') === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: perfil.php?codigo=' . urlencode($perfilAtual['codigo']));
            }
            exit;
        } else {
            $codigo = gerarCodigoSlug($bd, $dados['nome']);
            $utilizadorId = (int) ($_SESSION['utilizador']['id'] ?? 2);

            $sql = 'INSERT INTO perfis (utilizador_id, codigo, nome, tipo, categoria, bio, telefone, email, morada, instagram, facebook, linkedin, google_url, tema, acessos) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)';
            $bd->prepare($sql)->execute([
                $utilizadorId,
                $codigo,
                $dados['nome'],
                $dados['tipo'],
                $dados['categoria'] ?: 'Negócio local',
                $dados['bio'] ?: 'Perfil digital criado na ROMBI.',
                $dados['telefone'],
                $dados['email'],
                $dados['morada'],
                $dados['instagram'],
                $dados['facebook'],
                $dados['linkedin'],
                $dados['google_url'],
                $dados['tema'],
            ]);

            $novoId = (int) $bd->lastInsertId();
            $stmtBloco = $bd->prepare('INSERT INTO blocos (perfil_id, tipo, titulo, conteudo, cliques, ativo) VALUES (?, ?, ?, ?, 0, 1)');
            foreach ($blocosSelecionados as $tipoBloco) {
                $padrao = $conteudosPadrao[$tipoBloco];
                $stmtBloco->execute([$novoId, $tipoBloco, $padrao[0], $padrao[1]]);
            }

            $_SESSION['aviso'] = 'Perfil criado e guardado na base de dados!';
            header('Location: perfil.php?codigo=' . urlencode($codigo));
            exit;
        }
    }
}

$emEdicao = $perfilAtual !== null;
$tituloPagina = $emEdicao ? 'ROMBI - Editar Perfil' : 'ROMBI - Criar Perfil';
$paginaAtual = 'criar';
$scriptPagina = 'js/criar-perfil.js';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="contentor">

        <div class="titulo-pagina">
            <h1><?= $emEdicao ? 'Editar perfil digital' : 'Cria o teu perfil digital' ?></h1>
            <p>Preenche os dados. Do lado direito vês como o perfil vai ficar no telemóvel.</p>
        </div>

        <?php if ($erros): ?>
            <div class="aviso-erro">Verifica os campos assinalados antes de guardar.</div>
        <?php endif; ?>

        <div id="criar">

            <form class="formulario" id="form-criar-perfil" action="criar-perfil.php" method="post" data-editar="<?= $emEdicao ? '1' : '0' ?>">
                <?php if ($emEdicao): ?>
                    <input type="hidden" name="id" value="<?= (int) $perfilAtual['id'] ?>">
                <?php endif; ?>
                <input type="hidden" id="blocos-escolhidos" name="blocos_escolhidos" value="<?= e(implode(',', $blocosSelecionados)) ?>">

                <fieldset>
                    <legend>Tipo de perfil</legend>
                    <input type="radio" id="negocio" name="tipo" value="negocio"<?= $dados['tipo'] === 'negocio' ? ' checked' : '' ?>>
                    <label for="negocio">Negócio</label>
                    <input type="radio" id="pessoal" name="tipo" value="pessoal"<?= $dados['tipo'] === 'pessoal' ? ' checked' : '' ?>>
                    <label for="pessoal">Pessoal</label>
                </fieldset>

                <fieldset>
                    <legend>Dados principais</legend>
                    <div class="linha">
                        <div class="campo">
                            <label for="nome">Nome <span class="obrigatorio">*</span></label>
                            <input type="text" id="nome" name="nome" placeholder="Ex.: Café Mondego" value="<?= e($dados['nome']) ?>" class="<?= isset($erros['nome']) ? 'campo-erro' : '' ?>" required>
                            <?php if (isset($erros['nome'])): ?>
                                <p class="erro-campo"><?= e($erros['nome']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="campo">
                            <label for="categoria">Categoria</label>
                            <input type="text" id="categoria" name="categoria" placeholder="Ex.: Café e Pastelaria" value="<?= e($dados['categoria']) ?>">
                        </div>
                    </div>
                    <div class="campo">
                        <label for="bio">Descrição</label>
                        <textarea id="bio" name="bio" rows="3" placeholder="Uma ou duas frases sobre o negócio"><?= e($dados['bio']) ?></textarea>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Contactos</legend>
                    <div class="linha">
                        <div class="campo">
                            <label for="telefone">Telemóvel <span class="obrigatorio">*</span></label>
                            <input type="tel" id="telefone" name="telefone" placeholder="912345678" value="<?= e($dados['telefone']) ?>" class="<?= isset($erros['telefone']) ? 'campo-erro' : '' ?>" required>
                            <?php if (isset($erros['telefone'])): ?>
                                <p class="erro-campo"><?= e($erros['telefone']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="campo">
                            <label for="email">Email <span class="obrigatorio">*</span></label>
                            <input type="email" id="email" name="email" placeholder="nome@exemplo.pt" value="<?= e($dados['email']) ?>" class="<?= isset($erros['email']) ? 'campo-erro' : '' ?>" required>
                            <?php if (isset($erros['email'])): ?>
                                <p class="erro-campo"><?= e($erros['email']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="campo">
                        <label for="morada">Morada</label>
                        <input type="text" id="morada" name="morada" placeholder="Ex.: Rua Ferreira Borges, Coimbra" value="<?= e($dados['morada']) ?>">
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Redes sociais</legend>
                    <div class="linha">
                        <div class="campo">
                            <label for="instagram">Instagram</label>
                            <input type="url" id="instagram" name="instagram" placeholder="https://instagram.com/..." value="<?= e($dados['instagram']) ?>">
                        </div>
                        <div class="campo">
                            <label for="facebook">Facebook</label>
                            <input type="url" id="facebook" name="facebook" placeholder="https://facebook.com/..." value="<?= e($dados['facebook']) ?>">
                        </div>
                        <div class="campo">
                            <label for="linkedin">LinkedIn</label>
                            <input type="url" id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/..." value="<?= e($dados['linkedin']) ?>">
                        </div>
                    </div>
                    <div class="campo">
                        <label for="google">Link das avaliações Google</label>
                        <input type="url" id="google" name="google" placeholder="https://g.page/..." value="<?= e($dados['google_url']) ?>">
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Tema do perfil</legend>
                    <input type="radio" id="claro" name="tema" value="claro"<?= $dados['tema'] === 'claro' ? ' checked' : '' ?>>
                    <label for="claro">Claro</label>
                    <input type="radio" id="escuro" name="tema" value="escuro"<?= $dados['tema'] === 'escuro' ? ' checked' : '' ?>>
                    <label for="escuro">Escuro</label>
                </fieldset>

                <button type="submit" class="botao"><?= $emEdicao ? 'Guardar Alterações' : 'Criar Perfil' ?></button>
                <?php if (!$emEdicao): ?>
                    <button type="reset" class="botao botao-branco">Limpar</button>
                <?php endif; ?>
            </form>

            <div id="pre-visualizacao">
                <h2>Pré-visualização</h2>
                <div class="telemovel">
                    <div class="perfil<?= $dados['tema'] === 'escuro' ? ' tema-escuro' : '' ?>" id="preview-perfil">
                        <div class="capa"></div>
                        <img class="avatar" src="imagens/avatares/avatar-padrao.svg" alt="avatar do perfil">
                        <h2 id="preview-nome"><?= e($dados['nome'] ?: 'O teu nome') ?></h2>
                        <p class="categoria" id="preview-categoria"><?= e($dados['categoria'] ?: 'Categoria') ?></p>
                        <p class="bio" id="preview-bio"><?= e($dados['bio'] ?: 'A descrição aparece aqui.') ?></p>
                        <div class="lista-botoes" id="preview-blocos">
                            <div class="botao-link principal">Guardar Contacto</div>
                            <div class="botao-link"><img src="imagens/icons/ic--baseline-restaurant-menu.svg" alt="">Ver Menu</div>
                        </div>
                        <button type="button" class="adicionar-bloco" id="btn-adicionar-bloco"><span>+</span>Adicionar bloco</button>
                        <div class="painel-blocos escondido" id="painel-blocos">
                            <p>Escolhe os blocos do perfil:</p>
                            <div class="lista-opcoes-blocos">
                                <button type="button" class="opcao-bloco" data-bloco="menu">Menu</button>
                                <button type="button" class="opcao-bloco" data-bloco="wifi">Wi-Fi</button>
                                <button type="button" class="opcao-bloco" data-bloco="horario">Horário</button>
                                <button type="button" class="opcao-bloco" data-bloco="google">Google</button>
                                <button type="button" class="opcao-bloco" data-bloco="galeria">Galeria</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
