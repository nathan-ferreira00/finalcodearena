document.addEventListener('DOMContentLoaded', () => {
    const formsChamado = document.querySelectorAll('.form-validar-chamado');

    formsChamado.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const camposObrigatorios = form.querySelectorAll('[data-obrigatorio="true"]');
            let temErro = false;

            camposObrigatorios.forEach((campo) => {
                campo.classList.remove('invalido');
                if (!campo.value || campo.value.trim() === '') {
                    campo.classList.add('invalido');
                    temErro = true;
                }
            });

            if (temErro) {
                event.preventDefault();
                alert('Preencha todos os campos obrigatórios antes de enviar.');
            }
        });
    });

    const formsExclusao = document.querySelectorAll('.form-confirmar-exclusao');
    formsExclusao.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const id = form.dataset.id || '';
            const confirmar = confirm(`Tem certeza que deseja excluir o chamado #${id}? Essa ação não pode ser desfeita.`);
            if (!confirmar) {
                event.preventDefault();
            }
        });
    });
});
