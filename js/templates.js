const templates = [
    {
        codigo: 'cafe',
        nome: 'Café',
        tipo: 'negocio',
        descricao: 'Menu, Wi-Fi, horário e avaliar no Google.',
        blocos: ['menu', 'wifi', 'horario', 'google']
    },
    {
        codigo: 'pastelaria',
        nome: 'Pastelaria',
        tipo: 'negocio',
        descricao: 'Menu, galeria e cartão de recomendações.',
        blocos: ['menu', 'galeria', 'recomendacoes']
    },
    {
        codigo: 'loja',
        nome: 'Loja',
        tipo: 'negocio',
        descricao: 'Horário, direções, galeria e redes sociais.',
        blocos: ['horario', 'galeria', 'google']
    },
    {
        codigo: 'profissional',
        nome: 'Profissional',
        tipo: 'pessoal',
        descricao: 'Guardar contacto, telefone, email e LinkedIn.',
        blocos: ['google']
    }
];

const botoesFiltro = document.querySelectorAll('.filtro-btn');
const campoPesquisa = document.querySelector('#pesquisa-template');
const cartoesTemplate = document.querySelectorAll('.template');
const contadorTemplates = document.querySelector('#contador-templates');

let filtroAtual = 'todos';

function atualizarListaTemplates() {
    const termo = campoPesquisa ? campoPesquisa.value.trim().toLowerCase() : '';
    let visiveis = 0;

    cartoesTemplate.forEach((cartao) => {
        const codigo = cartao.dataset.codigo;
        const dados = templates.find((t) => t.codigo === codigo);
        if (!dados) {
            return;
        }
        const correspondeTipo = filtroAtual === 'todos' || dados.tipo === filtroAtual;
        const correspondeTexto = termo === '' || dados.nome.toLowerCase().includes(termo) || dados.descricao.toLowerCase().includes(termo);
        const mostrar = correspondeTipo && correspondeTexto;

        cartao.classList.toggle('escondido', !mostrar);
        if (mostrar) {
            visiveis++;
        }
    });

    if (contadorTemplates) {
        contadorTemplates.textContent = 'A mostrar ' + visiveis + ' de ' + templates.length + ' templates';
    }
}

botoesFiltro.forEach((botao) => {
    botao.addEventListener('click', () => {
        filtroAtual = botao.dataset.filtro;
        botoesFiltro.forEach((b) => b.classList.remove('ativo'));
        botao.classList.add('ativo');
        atualizarListaTemplates();
    });
});

if (campoPesquisa) {
    campoPesquisa.addEventListener('input', atualizarListaTemplates);
}

atualizarListaTemplates();
