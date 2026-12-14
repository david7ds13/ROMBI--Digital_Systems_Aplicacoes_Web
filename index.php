<?php
$tituloPagina = 'ROMBI - Perfis Digitais';
$paginaAtual = 'inicio';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main>

        <section class="contentor" id="destaque">
            <div class="texto">
                <h1>O teu cartão de visita <span>inteligente</span></h1>
                <p>
                    Cria o perfil digital do teu negócio com menu, Wi-Fi, horário, avaliações
                    do Google e contactos. Os clientes abrem-no com um toque NFC ou com o QR Code.
                </p>
                <a class="botao" href="templates.php">Criar Perfil Grátis</a>
                <a class="botao botao-branco" href="perfil.php">Ver exemplo</a>
            </div>

            <div class="telemovel">
                <div class="perfil">
                    <div class="capa"></div>
                    <img class="avatar" src="imagens/avatares/cafe-mondego.svg" alt="logótipo do Café Mondego">
                    <h2>Café Mondego</h2>
                    <p class="categoria">Café e Pastelaria, Coimbra</p>
                    <div class="acoes">
                        <img src="imagens/icons/ic--baseline-phone.svg" alt="ligar">
                        <img src="imagens/icons/ic--baseline-whatsapp.svg" alt="whatsapp">
                        <img src="imagens/icons/ic--baseline-directions.svg" alt="direções">
                    </div>
                    <div class="lista-botoes">
                        <div class="botao-link principal">Guardar Contacto</div>
                        <div class="botao-link"><img src="imagens/icons/ic--baseline-restaurant-menu.svg" alt="">Ver Menu</div>
                        <div class="botao-link"><img src="imagens/icons/ic--baseline-wifi.svg" alt="">Wi-Fi grátis</div>
                        <div class="botao-link"><img src="imagens/icons/mdi--google.svg" alt="">Avaliar no Google</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contentor seccao">
            <h2>Porquê um perfil digital?</h2>
            <div id="vantagens">
                <div class="card">
                    <img src="imagens/icons/ic--baseline-nfc-azul.svg" alt="ícone NFC">
                    <h3>Partilha num toque</h3>
                    <p>O cliente aproxima o telemóvel da placa ROMBI e o perfil abre logo. Também funciona com QR Code.</p>
                </div>
                <div class="card">
                    <img src="imagens/icons/ic--baseline-sync-azul.svg" alt="ícone atualizar">
                    <h3>Sempre atualizado</h3>
                    <p>Mudaste o horário ou os preços? Alteras no painel e a placa continua a funcionar.</p>
                </div>
                <div class="card">
                    <img src="imagens/icons/ic--baseline-star-azul.svg" alt="ícone estrela">
                    <h3>Mais avaliações no Google</h3>
                    <p>O cliente avalia o teu negócio no Google em poucos segundos, ainda à mesa.</p>
                </div>
            </div>
        </section>

        <section class="contentor seccao">
            <h2>Como funciona</h2>
            <div id="passos">
                <div class="card">
                    <h3>1. Cria o perfil</h3>
                    <p>Preenche os dados e escolhe os blocos: menu, Wi-Fi, horário, galeria.</p>
                </div>
                <div class="card">
                    <h3>2. Liga à placa</h3>
                    <p>Associa o perfil a uma placa NFC ou descarrega o teu QR Code.</p>
                </div>
                <div class="card">
                    <h3>3. Partilha</h3>
                    <p>Os clientes tocam na placa e veem tudo no telemóvel.</p>
                </div>
            </div>
        </section>

        <section class="contentor seccao">
            <div id="chamada">
                <h2>Pronto para começar?</h2>
                <p>Criar o perfil demora menos de 2 minutos.</p>
                <a class="botao" href="templates.php">Começar agora</a>
            </div>
        </section>

    </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
