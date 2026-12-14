const dialogoApagar = document.querySelector('#dialogo-apagar');
const nomeApagar = document.querySelector('#dialogo-nome');
const inputIdApagar = document.querySelector('#dialogo-id');
const btnCancelarApagar = document.querySelector('#dialogo-cancelar');

if (dialogoApagar) {
    document.querySelectorAll('.btn-abrir-apagar').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (nomeApagar) {
                nomeApagar.textContent = btn.dataset.nome || '';
            }
            if (inputIdApagar) {
                inputIdApagar.value = btn.dataset.id || '';
            }
            dialogoApagar.showModal();
        });
    });

    if (btnCancelarApagar) {
        btnCancelarApagar.addEventListener('click', () => {
            dialogoApagar.close();
        });
    }
}
