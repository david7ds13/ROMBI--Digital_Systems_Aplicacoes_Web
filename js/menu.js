const botaoMenu = document.querySelector('#menu-botao');
const menuPrincipal = document.querySelector('#menu-principal');
const iconeMenu = document.querySelector('#menu-icone');

if (botaoMenu && menuPrincipal && iconeMenu) {
    function abrirMenu() {
        menuPrincipal.classList.remove('escondido');
        botaoMenu.setAttribute('aria-expanded', 'true');
        iconeMenu.textContent = '✕';
    }

    function fecharMenu() {
        menuPrincipal.classList.add('escondido');
        botaoMenu.setAttribute('aria-expanded', 'false');
        iconeMenu.textContent = '☰';
    }

    botaoMenu.addEventListener('click', () => {
        const aberto = botaoMenu.getAttribute('aria-expanded') === 'true';
        if (aberto) {
            fecharMenu();
        } else {
            abrirMenu();
        }
    });

    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape' && botaoMenu.getAttribute('aria-expanded') === 'true') {
            fecharMenu();
            botaoMenu.focus();
        }
    });

    window.matchMedia('(min-width: 640px)').addEventListener('change', (evento) => {
        if (evento.matches) {
            fecharMenu();
        }
    });
}
