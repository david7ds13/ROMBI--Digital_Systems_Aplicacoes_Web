<?php
require __DIR__ . '/inc/sessao.php';
require __DIR__ . '/bd/ligacao.php';

if (!empty($_SESSION['utilizador'])) {
    $destino = ($_SESSION['utilizador']['papel'] ?? '') === 'admin' ? 'admin.php' : 'painel.php';
    header('Location: ' . $destino);
    exit;
}

$email = '';
$erro = $_SESSION['aviso_erro'] ?? '';
unset($_SESSION['aviso_erro']);

$aviso = '';
if (isset($_GET['saiu'])) {
    $aviso = 'Sessão terminada.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['password'] ?? '';

    if ($email === '' || $passe === '') {
        $erro = 'Preenche o email e a palavra-passe.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Indique um email válido.';
    } else {
        $stmt = $bd->prepare('SELECT id, nome, email, palavra_passe, papel FROM utilizadores WHERE LOWER(email) = LOWER(?)');
        $stmt->execute([$email]);
        $utilizador = $stmt->fetch();

        if (!$utilizador || !password_verify($passe, $utilizador['palavra_passe'])) {
            $erro = 'Email ou palavra-passe incorretos.';
        } else {
            session_regenerate_id(true);
            $_SESSION['utilizador'] = [
                'id' => (int) $utilizador['id'],
                'nome' => $utilizador['nome'],
                'email' => $utilizador['email'],
                'papel' => $utilizador['papel'],
            ];
            $destino = $utilizador['papel'] === 'admin' ? 'admin.php' : 'painel.php';
            header('Location: ' . $destino);
            exit;
        }
    }
}

$tituloPagina = 'ROMBI - Entrar';
$paginaAtual = 'entrar';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="contentor">

        <div id="login">
            <h1>Entrar</h1>

            <?php if ($aviso): ?>
                <div class="aviso-sucesso"><?= e($aviso) ?></div>
            <?php endif; ?>

            <?php if ($erro): ?>
                <div class="aviso-erro"><?= e($erro) ?></div>
            <?php endif; ?>

            <form class="formulario" action="entrar.php" method="post">
                <fieldset>
                    <legend>Entrar na tua conta</legend>
                    <div class="campo">
                        <label for="l-email">Email</label>
                        <input type="email" id="l-email" name="email" value="<?= e($email) ?>" required>
                    </div>
                    <div class="campo">
                        <label for="l-password">Palavra-passe</label>
                        <input type="password" id="l-password" name="password" required>
                    </div>
                    <button type="submit" class="botao">Entrar</button>
                </fieldset>
            </form>

            <p>Ainda não tens conta? <a href="templates.php">Cria o teu perfil</a>.</p>

            <div class="dica-teste">
                <strong>Contas de teste:</strong><br>
                Administrador: <code>admin@rombi.pt</code><br>
                Dono (Café Mondego): <code>ana@cafemondego.pt</code><br>
                Palavra-passe: <code>rombi2026</code>
            </div>
        </div>

    </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
