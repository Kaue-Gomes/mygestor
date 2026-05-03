document.addEventListener('DOMContentLoaded', function () {
    const formAdicionarFuncionario = document.getElementById('formAdicionarFuncionario');
    const btnProximo = document.getElementById('btnProximo');
    const btnAnterior = document.getElementById('btnAnterior');
    const btnSalvar = document.getElementById('btnSalvar');

    let currentTab = 0;
    const tabs = ['dados-pessoais', 'contato', 'acesso'];

    function showTab(index) {
        tabs.forEach((tabId, i) => {
            const tabContent = document.getElementById(tabId);
            const navButton = document.querySelector(`[data-bs-target="#${tabId}"]`);
            if (tabContent) {
                tabContent.classList.toggle('show', i === index);
                tabContent.classList.toggle('active', i === index);
            }
            if (navButton) {
                navButton.classList.toggle('active', i === index);
            }
        });

        btnAnterior.disabled = index === 0;
        btnProximo.style.display = index === tabs.length - 1 ? 'none' : 'inline-block';
        btnSalvar.style.display = index === tabs.length - 1 ? 'inline-block' : 'none';
    }

    function validarCamposDaAba(index) {
        const abaId = tabs[index];
        const aba = document.getElementById(abaId);
        if (!aba) return true;

        const campos = aba.querySelectorAll('input, select, textarea');
        for (const campo of campos) {
            if (!campo.checkValidity()) {
                campo.reportValidity();
                return false;
            }
        }
        return true;
    }

    if (btnProximo) {
        btnProximo.addEventListener('click', function () {
            if (validarCamposDaAba(currentTab)) {
                if (currentTab < tabs.length - 1) {
                    currentTab++;
                    showTab(currentTab);
                }
            }
        });
    }

    if (btnAnterior) {
        btnAnterior.addEventListener('click', function () {
            if (currentTab > 0) {
                currentTab--;
                showTab(currentTab);
            }
        });
    }

    showTab(currentTab);

    if (formAdicionarFuncionario) {
        formAdicionarFuncionario.addEventListener('submit', async function (e) {
            if (!formAdicionarFuncionario.checkValidity()) {
                e.preventDefault();

                const firstInvalid = formAdicionarFuncionario.querySelector(':invalid');
                if (firstInvalid) {
                    const tabPane = firstInvalid.closest('.tab-pane');
                    if (tabPane) {
                        const tabId = tabPane.id;
                        const triggerEl = document.querySelector(`[data-bs-target="#${tabId}"]`);
                        if (triggerEl) {
                            const tab = new bootstrap.Tab(triggerEl);
                            tab.show();
                        }
                    }
                    firstInvalid.focus();
                }
                return;
            }

            e.preventDefault();

            const senhaInput = formAdicionarFuncionario.querySelector('[name="senha"]');
            const confirmarSenhaInput = formAdicionarFuncionario.querySelector('[name="confirmar_senha"]');

            const senha = senhaInput ? senhaInput.value.trim() : '';
            const confirmarSenha = confirmarSenhaInput ? confirmarSenhaInput.value.trim() : '';

            if (senhaInput && confirmarSenhaInput) {
                const senhaForte = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

                if (!senhaForte.test(senha)) {
                    Swal.fire('Erro', 'A senha deve ter no mínimo 8 caracteres, incluindo uma letra maiúscula, uma minúscula, um número e um caractere especial.', 'error');
                    return;
                }

                if (senha !== confirmarSenha) {
                    Swal.fire('Erro', 'As senhas não coincidem.', 'error');
                    return;
                }
            }

            const formData = new FormData(formAdicionarFuncionario);

            try {
                const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/adicionar_funcionario.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    Swal.fire('Sucesso', 'Funcionário adicionado com sucesso.', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Erro', result.message || 'Erro ao adicionar funcionário.', 'error');
                }
            } catch (error) {
                console.error('Erro:', error);
                Swal.fire('Erro', 'Falha ao enviar o formulário.', 'error');
            }
        });
    }
});
