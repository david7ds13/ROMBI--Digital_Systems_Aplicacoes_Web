<?php
$tituloPagina = 'ROMBI - Começar';
$paginaAtual = 'criar';
$scriptPagina = 'js/templates.js';
require __DIR__ . '/inc/cabecalho.php';
?>

    <main class="contentor">

        <div class="titulo-pagina">
            <h1>Como queres começar?</h1>
            <p>Escolhe um template já montado ou começa com um perfil em branco.</p>
        </div>

        <div id="comecar">
            <div class="opcao">
                <h2>Templates</h2>
                <p>Perfis já montados para cafés, pastelarias, lojas e profissionais. Depois só mudas os teus dados.</p>
                <a class="botao" href="#lista-templates">Escolher template</a>
            </div>
            <div class="opcao">
                <h2>Começar do zero</h2>
                <p>Um perfil em branco. Escolhes tu os blocos: menu, Wi-Fi, horário, galeria e outros.</p>
                <a class="botao botao-branco" href="criar-perfil.php">Começar</a>
            </div>
        </div>

        <section id="lista-templates">
            <h2>Escolhe um template</h2>

            <div class="filtros-templates">
                <button type="button" class="filtro-btn ativo" data-filtro="todos">Todos</button>
                <button type="button" class="filtro-btn" data-filtro="negocio">Negócio</button>
                <button type="button" class="filtro-btn" data-filtro="pessoal">Pessoal</button>
                <input type="search" id="pesquisa-template" placeholder="Pesquisar template (ex.: café, loja...)">
                <p id="contador-templates">A mostrar 4 de 4 templates</p>
            </div>

            <div id="templates">
                <div class="template" data-codigo="cafe" data-tipo="negocio">
                    <div class="miniatura foto1"><img src="imagens/icons/mdi--coffee-branco.svg" alt="ícone de café"></div>
                    <h3>Café</h3>
                    <p>Menu, Wi-Fi, horário e avaliar no Google.</p>
                    <a class="botao" href="criar-perfil.php?template=cafe">Usar</a>
                </div>
                <div class="template" data-codigo="pastelaria" data-tipo="negocio">
                    <div class="miniatura foto2"><img src="imagens/icons/mdi--food-croissant-branco.svg" alt="ícone de croissant"></div>
                    <h3>Pastelaria</h3>
                    <p>Menu, galeria e cartão de recomendações.</p>
                    <a class="botao" href="criar-perfil.php?template=pastelaria">Usar</a>
                </div>
                <div class="template" data-codigo="loja" data-tipo="negocio">
                    <div class="miniatura foto4"><img src="imagens/icons/ic--baseline-store-branco.svg" alt="ícone de loja"></div>
                    <h3>Loja</h3>
                    <p>Horário, direções, galeria e redes sociais.</p>
                    <a class="botao" href="criar-perfil.php?template=loja">Usar</a>
                </div>
                <div class="template" data-codigo="profissional" data-tipo="pessoal">
                    <div class="miniatura foto3"><img src="imagens/avatares/avatar-padrao.svg" alt="avatar de exemplo"></div>
                    <h3>Profissional</h3>
                    <p>Guardar contacto, telefone, email e LinkedIn.</p>
                    <a class="botao" href="criar-perfil.php?template=profissional">Usar</a>
                </div>
            </div>
        </section>

    </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
