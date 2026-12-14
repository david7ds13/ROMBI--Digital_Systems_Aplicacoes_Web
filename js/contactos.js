const formContactos = document.querySelector('#form-contactos');
const campoNome = document.querySelector('#c-nome');
const campoEmail = document.querySelector('#c-email');
const campoMensagem = document.querySelector('#c-mensagem');
const resumoErros = document.querySelector('#erro-contactos');

function limparErros() {
    document.querySelectorAll('#form-contactos .campo-erro').forEach((el) => {
        el.classList.remove('campo-erro');
    });
    document.querySelectorAll('#form-contactos .erro-campo').forEach((el) => {
        el.textContent = '';
    });
    if (resumoErros) {
        resumoErros.textContent = '';
        resumoErros.classList.add('escondido');
    }
}

function mostrarErroCampo(input, mensagem) {
    input.classList.add('campo-erro');
    const caixaErro = document.querySelector('#erro-' + input.id);
    if (caixaErro) {
        caixaErro.textContent = mensagem;
    }
}

if (formContactos) {
    formContactos.addEventListener('submit', (evento) => {
        limparErros();
        let erros = 0;

        const nome = campoNome ? campoNome.value.trim() : '';
        const email = campoEmail ? campoEmail.value.trim() : '';
        const mensagem = campoMensagem ? campoMensagem.value.trim() : '';

        if (nome.length < 2) {
            mostrarErroCampo(campoNome, 'Indica o teu nome (mínimo 2 caracteres).');
            erros++;
        }

        if (!email.includes('@') || !email.includes('.')) {
            mostrarErroCampo(campoEmail, 'Indica um endereço de email válido.');
            erros++;
        }

        if (mensagem.length < 10) {
            mostrarErroCampo(campoMensagem, 'Escreve uma mensagem com pelo menos 10 caracteres.');
            erros++;
        }

        if (erros > 0) {
            evento.preventDefault();
            if (resumoErros) {
                resumoErros.textContent = 'Por favor, corrige os ' + erros + ' campo(s) assinalados antes de enviar.';
                resumoErros.classList.remove('escondido');
            }
        }
    });
}
