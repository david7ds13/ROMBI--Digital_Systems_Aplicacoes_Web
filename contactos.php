<?php
require __DIR__ . '/inc/sessao.php';

$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);

$nome = '';
$email = '';
$assunto = 'Dúvida sobre o perfil';
$mensagem = '';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if (mb_strlen($nome) < 2) {
        $erros['nome'] = 'Indica o teu nome (mínimo 2 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Indica um endereço de email válido.';
    }
    if (mb_strlen($mensagem) < 10) {
        $erros['mensagem'] = 'Escreve uma mensagem com pelo menos 10 caracteres.';
    }

    if (!$erros) {
        $_SESSION['aviso'] = 'Mensagem enviada com sucesso. Obrigado pelo contacto!';
        header('Location: contactos.php');
        exit;
    }
}

$tituloPagina = 'ROMBI - Contactos';
$paginaAtual = 'contactos';
$scriptPagina = 'js/contactos.js';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="contentor">

        <div class="titulo-pagina">
            <h1>Contactos</h1>
            <p>Vê as perguntas frequentes ou envia-nos uma mensagem.</p>
        </div>

        <?php if ($aviso): ?>
            <div class="aviso-sucesso"><?= e($aviso) ?></div>
        <?php endif; ?>

        <div id="contactos">

            <div id="perguntas">
                <h2>Perguntas frequentes</h2>
                <div class="pergunta">
                    <h3>O que é uma placa NFC?</h3>
                    <p>É uma placa com um pequeno chip. Quando se aproxima um telemóvel, o perfil abre sozinho, sem instalar nenhuma app.</p>
                </div>
                <div class="pergunta">
                    <h3>Funciona em todos os telemóveis?</h3>
                    <p>Quase todos os telemóveis recentes têm NFC. Para os outros, a placa tem também um QR Code.</p>
                </div>
                <div class="pergunta">
                    <h3>Se mudar o menu tenho de comprar outra placa?</h3>
                    <p>Não. Basta alterar o perfil no painel e a mudança aparece logo.</p>
                </div>
                <div class="pergunta">
                    <h3>Quanto custa?</h3>
                    <p>Criar o perfil é grátis. Só se paga a placa ou o cartão NFC.</p>
                </div>
            </div>

            <div id="mensagem">
                <form class="formulario" id="form-contactos" action="contactos.php" method="post" novalidate>
                    <fieldset>
                        <legend>Envia-nos uma mensagem</legend>
                        <div id="erro-contactos" class="aviso-erro<?= $erros ? '' : ' escondido' ?>"><?= $erros ? 'Por favor, corrige os campos assinalados antes de enviar.' : '' ?></div>

                        <div class="campo">
                            <label for="c-nome">Nome <span class="obrigatorio">*</span></label>
                            <input type="text" id="c-nome" name="nome" value="<?= e($nome) ?>" class="<?= isset($erros['nome']) ? 'campo-erro' : '' ?>" required>
                            <p class="erro-campo" id="erro-c-nome"><?= e($erros['nome'] ?? '') ?></p>
                        </div>

                        <div class="campo">
                            <label for="c-email">Email <span class="obrigatorio">*</span></label>
                            <input type="email" id="c-email" name="email" value="<?= e($email) ?>" class="<?= isset($erros['email']) ? 'campo-erro' : '' ?>" required>
                            <p class="erro-campo" id="erro-c-email"><?= e($erros['email'] ?? '') ?></p>
                        </div>

                        <div class="campo">
                            <label for="c-assunto">Assunto</label>
                            <select id="c-assunto" name="assunto">
                                <option value="Dúvida sobre o perfil"<?= $assunto === 'Dúvida sobre o perfil' ? ' selected' : '' ?>>Dúvida sobre o perfil</option>
                                <option value="Encomenda de placa NFC"<?= $assunto === 'Encomenda de placa NFC' ? ' selected' : '' ?>>Encomenda de placa NFC</option>
                                <option value="Outro"<?= $assunto === 'Outro' ? ' selected' : '' ?>>Outro</option>
                            </select>
                        </div>

                        <div class="campo">
                            <label for="c-mensagem">Mensagem <span class="obrigatorio">*</span></label>
                            <textarea id="c-mensagem" name="mensagem" rows="5" class="<?= isset($erros['mensagem']) ? 'campo-erro' : '' ?>" required><?= e($mensagem) ?></textarea>
                            <p class="erro-campo" id="erro-c-mensagem"><?= e($erros['mensagem'] ?? '') ?></p>
                        </div>

                        <button type="submit" class="botao">Enviar</button>
                    </fieldset>
                </form>
                <p>Também nos podes encontrar em Coimbra e Aveiro ou pelo email <a href="mailto:geral@rombi.pt">geral@rombi.pt</a>.</p>
            </div>

        </div>
    </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
