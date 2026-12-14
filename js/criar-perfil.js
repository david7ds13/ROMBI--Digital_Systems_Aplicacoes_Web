const dadosTemplates = {
    cafe: { tipo: 'negocio', categoria: 'Café e Pastelaria', blocos: ['menu', 'wifi', 'horario', 'google'] },
    pastelaria: { tipo: 'negocio', categoria: 'Pastelaria e Padaria', blocos: ['menu', 'galeria'] },
    loja: { tipo: 'negocio', categoria: 'Comércio Local', blocos: ['horario', 'galeria', 'google'] },
    profissional: { tipo: 'pessoal', categoria: 'Consultor / Profissional', blocos: ['google'] }
};

const nomesBlocos = {
    menu: { texto: 'Ver Menu', icone: 'imagens/icons/ic--baseline-restaurant-menu.svg' },
    wifi: { texto: 'Wi-Fi grátis', icone: 'imagens/icons/ic--baseline-wifi.svg' },
    horario: { texto: 'Horário', icone: 'imagens/icons/ic--baseline-schedule.svg' },
    google: { texto: 'Avaliar no Google', icone: 'imagens/icons/mdi--google.svg' },
    galeria: { texto: 'Galeria de Fotos', icone: 'imagens/icons/ic--baseline-photo-library.svg' }
};

const formulario = document.querySelector('#form-criar-perfil');
const campoNome = document.querySelector('#nome');
const campoCategoria = document.querySelector('#categoria');
const campoBio = document.querySelector('#bio');
const radioNegocio = document.querySelector('#negocio');
const radioPessoal = document.querySelector('#pessoal');
const radioClaro = document.querySelector('#claro');
const radioEscuro = document.querySelector('#escuro');

const previewPerfil = document.querySelector('#preview-perfil');
const previewNome = document.querySelector('#preview-nome');
const previewCategoria = document.querySelector('#preview-categoria');
const previewBio = document.querySelector('#preview-bio');
const previewBlocos = document.querySelector('#preview-blocos');

const btnAdicionarBloco = document.querySelector('#btn-adicionar-bloco');
const painelBlocos = document.querySelector('#painel-blocos');
const botoesBlocos = document.querySelectorAll('.opcao-bloco');
const inputBlocosEscolhidos = document.querySelector('#blocos-escolhidos');

const CHAVE_RASCUNHO = 'rombi_rascunho';
const emEdicao = formulario && formulario.dataset.editar === '1';

let blocosAtivos = new Set();
if (inputBlocosEscolhidos && inputBlocosEscolhidos.value.trim() !== '') {
    inputBlocosEscolhidos.value.split(',').forEach((b) => {
        const limpo = b.trim();
        if (nomesBlocos[limpo]) {
            blocosAtivos.add(limpo);
        }
    });
} else {
    blocosAtivos.add('menu');
}

function renderizarBlocos() {
    if (!previewBlocos) {
        return;
    }
    previewBlocos.innerHTML = '<div class="botao-link principal">Guardar Contacto</div>';
    blocosAtivos.forEach((codigo) => {
        const info = nomesBlocos[codigo];
        if (!info) {
            return;
        }
        const item = document.createElement('div');
        item.className = 'botao-link';
        item.innerHTML = '<img src="' + info.icone + '" alt="">' + info.texto;
        previewBlocos.appendChild(item);
    });

    botoesBlocos.forEach((btn) => {
        btn.classList.toggle('selecionado', blocosAtivos.has(btn.dataset.bloco));
    });

    if (inputBlocosEscolhidos) {
        inputBlocosEscolhidos.value = Array.from(blocosAtivos).join(',');
    }
}

function atualizarPreview() {
    if (previewNome && campoNome) {
        previewNome.textContent = campoNome.value.trim() || 'O teu nome';
    }
    if (previewCategoria && campoCategoria) {
        previewCategoria.textContent = campoCategoria.value.trim() || 'Categoria';
    }
    if (previewBio && campoBio) {
        previewBio.textContent = campoBio.value.trim() || 'A descrição aparece aqui.';
    }
    if (previewPerfil && radioEscuro) {
        previewPerfil.classList.toggle('tema-escuro', radioEscuro.checked);
    }
}

function guardarRascunho() {
    if (emEdicao || !formulario) {
        return;
    }
    const rascunho = {
        tipo: radioPessoal && radioPessoal.checked ? 'pessoal' : 'negocio',
        nome: campoNome ? campoNome.value : '',
        categoria: campoCategoria ? campoCategoria.value : '',
        bio: campoBio ? campoBio.value : '',
        tema: radioEscuro && radioEscuro.checked ? 'escuro' : 'claro',
        blocos: Array.from(blocosAtivos)
    };
    localStorage.setItem(CHAVE_RASCUNHO, JSON.stringify(rascunho));
}

function carregarEstadoInicial() {
    if (emEdicao) {
        atualizarPreview();
        renderizarBlocos();
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const tpl = params.get('template');
    if (tpl && dadosTemplates[tpl]) {
        const cfg = dadosTemplates[tpl];
        if (cfg.tipo === 'pessoal' && radioPessoal) {
            radioPessoal.checked = true;
        } else if (radioNegocio) {
            radioNegocio.checked = true;
        }
        if (campoCategoria && !campoCategoria.value) {
            campoCategoria.value = cfg.categoria;
        }
        blocosAtivos = new Set(cfg.blocos);
        atualizarPreview();
        renderizarBlocos();
        return;
    }

    const guardado = localStorage.getItem(CHAVE_RASCUNHO);
    if (guardado && !campoNome.value) {
        try {
            const dados = JSON.parse(guardado);
            if (dados.tipo === 'pessoal' && radioPessoal) {
                radioPessoal.checked = true;
            }
            if (campoNome && dados.nome) {
                campoNome.value = dados.nome;
            }
            if (campoCategoria && dados.categoria) {
                campoCategoria.value = dados.categoria;
            }
            if (campoBio && dados.bio) {
                campoBio.value = dados.bio;
            }
            if (dados.tema === 'escuro' && radioEscuro) {
                radioEscuro.checked = true;
            }
            if (Array.isArray(dados.blocos) && dados.blocos.length > 0) {
                blocosAtivos = new Set(dados.blocos.filter((b) => nomesBlocos[b]));
            }
        } catch (erro) {
            localStorage.removeItem(CHAVE_RASCUNHO);
        }
    }

    atualizarPreview();
    renderizarBlocos();
}

[campoNome, campoCategoria, campoBio].forEach((el) => {
    if (el) {
        el.addEventListener('input', () => {
            atualizarPreview();
            guardarRascunho();
        });
    }
});

[radioNegocio, radioPessoal, radioClaro, radioEscuro].forEach((el) => {
    if (el) {
        el.addEventListener('change', () => {
            atualizarPreview();
            guardarRascunho();
        });
    }
});

if (btnAdicionarBloco && painelBlocos) {
    btnAdicionarBloco.addEventListener('click', () => {
        painelBlocos.classList.toggle('escondido');
    });
}

botoesBlocos.forEach((btn) => {
    btn.addEventListener('click', () => {
        const codigo = btn.dataset.bloco;
        if (blocosAtivos.has(codigo)) {
            blocosAtivos.delete(codigo);
        } else {
            blocosAtivos.add(codigo);
        }
        renderizarBlocos();
        guardarRascunho();
    });
});

if (formulario) {
    formulario.addEventListener('reset', () => {
        localStorage.removeItem(CHAVE_RASCUNHO);
        blocosAtivos = new Set(['menu']);
        setTimeout(() => {
            atualizarPreview();
            renderizarBlocos();
        }, 0);
    });

    formulario.addEventListener('submit', () => {
        localStorage.removeItem(CHAVE_RASCUNHO);
    });
}

carregarEstadoInicial();
