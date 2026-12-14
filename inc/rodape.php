    <footer>
        <div class="contentor">
            <div id="rodape">
                <div>
                    <img class="logo-rodape" src="imagens/logo-rombi-branco.png" alt="logótipo da ROMBI">
                    <p>Perfis digitais e cartões NFC para negócios e profissionais.</p>
                </div>
                <div>
                    <h2>Páginas</h2>
                    <ul>
                        <li><a href="templates.php">Criar Perfil</a></li>
                        <li><a href="perfil.php">Exemplo de perfil</a></li>
                        <li><a href="painel.php">Painel</a></li>
                        <li><a href="admin.php">Administração</a></li>
                    </ul>
                </div>
                <div>
                    <h2>Contactos</h2>
                    <ul>
                        <li>Coimbra e Aveiro</li>
                        <li><a href="mailto:geral@rombi.pt">geral@rombi.pt</a></li>
                    </ul>
                    <div id="redes">
                        <a href="https://www.instagram.com/" target="_blank"><img src="imagens/icons/mdi--instagram-branco.svg" alt="instagram da ROMBI"></a>
                        <a href="https://www.facebook.com/" target="_blank"><img src="imagens/icons/mdi--facebook-branco.svg" alt="facebook da ROMBI"></a>
                    </div>
                </div>
            </div>
            <p class="direitos">© 2026 ROMBI - Aplicações Web, ISCAC</p>
        </div>
    </footer>

    <script src="js/menu.js" defer></script>
    <?php if (!empty($scriptPagina)): ?>
        <script src="<?= e($scriptPagina) ?>" defer></script>
    <?php endif; ?>

</body>
</html>
