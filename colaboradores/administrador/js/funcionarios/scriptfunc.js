let funcionariosCache = [];

function normalizarTexto(texto) {
    return texto
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .trim();
}


    document.getElementById('logout-button').addEventListener('click', function() {
        Swal.fire({
            title: 'Sair do sistema?',
            text: 'Você tem certeza que deseja sair?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sim, sair',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('../../back/logout.php', {
                    method: 'POST',
                    credentials: 'same-origin'
                }).then(() => {
                    localStorage.clear();
                    sessionStorage.clear();
                    document.cookie.split(";").forEach(cookie => {
                        const [name] = cookie.split("=");
                        document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                    });

                    Swal.fire({
                        icon: 'success',
                        title: 'Logout realizado!',
                        text: 'Você será redirecionado...',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '../../index.php';
                    });
                }).catch(error => {
                    console.error("Erro ao fazer logout:", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro ao sair',
                        text: 'Ocorreu um problema ao encerrar a sessão.'
                    });
                });
            }
        });
    });


async function carregarEstatisticasFuncionarios() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/funcionarios/get_estatisticas.php');
        const result = await response.json();

        if (!result.success || !result.data) {
            throw new Error("Dados inválidos");
        }

        const dados = result.data;

        const total = dados.total || 0;
        const ativos = dados.ativos || 0;
        const ferias = dados.ferias || 0;
        const novos = dados.novos || 0;

        document.getElementById('total-funcionarios').textContent = total;
        document.getElementById('funcionarios-ativos').textContent = ativos;
        document.getElementById('funcionarios-ferias').textContent = ferias;
        document.getElementById('novos-funcionarios').textContent = novos;

        // Exemplo extra: atualizar porcentagem
        const pctAtivos = total > 0 ? Math.round((ativos / total) * 100) : 0;
        const pctFerias = total > 0 ? Math.round((ferias / total) * 100) : 0;

        document.querySelector('#funcionarios-ativos').nextElementSibling.innerHTML = `<span>${pctAtivos}%</span> do total`;
        document.querySelector('#funcionarios-ferias').nextElementSibling.innerHTML = `<span>${pctFerias}%</span> do total`;

    } catch (error) {
        console.error('Erro ao carregar estatísticas dos funcionários:', error);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    carregarEstatisticasFuncionarios();
});


// Função auxiliar para formatar CPF
function formatarCPF(cpf) {
    if (!cpf) return '';
    cpf = cpf.replace(/\D/g, '');
    return cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
}

// Função auxiliar para formatar CPF
function formatarCPF(cpf) {
    if (!cpf) return '';
    cpf = cpf.replace(/\D/g, '');
    return cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
}


// Funções auxiliares para melhor organização
function formatarData(data) {
    const dataObj = new Date(data);
    const agora = new Date();
    const diffTime = Math.abs(agora - dataObj);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    let relativa;
    if (diffDays === 0) {
        relativa = 'Hoje';
    } else if (diffDays === 1) {
        relativa = 'Ontem';
    } else if (diffDays < 7) {
        relativa = `${diffDays} dias atrás`;
    } else if (diffDays < 30) {
        const semanas = Math.floor(diffDays / 7);
        relativa = `${semanas} semana${semanas > 1 ? 's' : ''} atrás`;
    } else {
        const meses = Math.floor(diffDays / 30);
        relativa = `${meses} ${meses > 1 ? 'meses' : 'mês'} atrás`;
    }
    
    return {
        relativa,
        completa: dataObj.toLocaleDateString('pt-BR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        })
    };
}

function classificarTipoItem(item) {
    const titulo = item.titulo.toLowerCase();
    const descricao = item.descricao.toLowerCase();
    
    // Classificação baseada em palavras-chave
    if (titulo.includes('contrata') || titulo.includes('admiss') || descricao.includes('contrata')) {
        return {
            classe: 'success',
            badgeClasse: 'badge-success',
            label: 'Contratação',
            icon: 'fa-user-plus'
        };
    } else if (titulo.includes('promoç') || titulo.includes('aumento') || descricao.includes('promoç')) {
        return {
            classe: 'success',
            badgeClasse: 'badge-success',
            label: 'Promoção',
            icon: 'fa-arrow-up'
        };
    } else if (titulo.includes('advertên') || titulo.includes('suspen') || descricao.includes('advertên')) {
        return {
            classe: 'warning',
            badgeClasse: 'badge-warning',
            label: 'Advertência',
            icon: 'fa-exclamation-triangle'
        };
    } else if (titulo.includes('demiss') || titulo.includes('deslig') || descricao.includes('demiss')) {
        return {
            classe: 'danger',
            badgeClasse: 'badge-danger',
            label: 'Desligamento',
            icon: 'fa-user-minus'
        };
    } else if (titulo.includes('férias') || titulo.includes('licen') || descricao.includes('férias')) {
        return {
            classe: 'info',
            badgeClasse: 'badge-info',
            label: 'Licença/Férias',
            icon: 'fa-calendar-check'
        };
    } else if (titulo.includes('treinamento') || titulo.includes('curso') || descricao.includes('treinamento')) {
        return {
            classe: 'info',
            badgeClasse: 'badge-info',
            label: 'Treinamento',
            icon: 'fa-graduation-cap'
        };
    } else {
        return {
            classe: 'default',
            badgeClasse: 'badge-default',
            label: 'Registro',
            icon: 'fa-file-alt'
        };
    }
}

// Evento que inicia tudo ao carregar a página
document.addEventListener('DOMContentLoaded', () => {
  const botao = document.getElementById('btnCarregarHistorico');

});

       document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewFoto').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Toggle do endereço detalhado
    function toggleEnderecoDetalhado() {
        const enderecoDetalhado = document.getElementById('enderecoDetalhado');
        const toggleLink = document.querySelector('.toggle-endereco');
        
        if (enderecoDetalhado.classList.contains('d-none')) {
            enderecoDetalhado.classList.remove('d-none');
            toggleLink.innerHTML = '<i class="fas fa-minus me-1"></i>Ocultar endereço detalhado';
        } else {
            enderecoDetalhado.classList.add('d-none');
            toggleLink.innerHTML = '<i class="fas fa-plus me-1"></i>Adicionar endereço detalhado';
        }
    }

    // Máscara para telefone
    document.querySelector('input[name="telefone"]').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 11) {
            value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        } else if (value.length >= 7) {
            value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
        } else if (value.length >= 3) {
            value = value.replace(/(\d{2})(\d{0,5})/, '($1) $2');
        }
        e.target.value = value;
    });

    // Máscara para CEP
    document.querySelector('input[name="cep"]').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 6) {
            value = value.replace(/(\d{5})(\d{0,3})/, '$1-$2');
        }
        e.target.value = value;
    });

    // Máscara para CPF
    document.querySelector('input[name="cpf"]').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 10) {
            value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, '$1.$2.$3-$4');
        } else if (value.length >= 7) {
            value = value.replace(/(\d{3})(\d{3})(\d{0,3})/, '$1.$2.$3');
        } else if (value.length >= 4) {
            value = value.replace(/(\d{3})(\d{0,3})/, '$1.$2');
        }
        e.target.value = value;
    });

    // Buscar CEP automaticamente
    document.querySelector('input[name="cep"]').addEventListener('blur', function(e) {
        const cep = e.target.value.replace(/\D/g, '');
        if (cep.length === 8) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(response => response.json())
                .then(data => {
                    if (!data.erro) {
                        document.querySelector('input[name="rua"]').value = data.logradouro;
                        document.querySelector('input[name="bairro"]').value = data.bairro;
                    }
                })
                .catch(error => {
            // Erro ao buscar CEP
        });
        }
    });

    // Submissão do formulário
document.addEventListener('DOMContentLoaded', function () {
    const formFuncionario = document.getElementById('formFuncionario');
    const cepInput = document.getElementById('cep');

    // Busca de endereço via CEP ao pressionar Enter
    cepInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();

            let cep = cepInput.value.replace(/\D/g, '');

            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('rua').value = data.logradouro || '';
                            document.getElementById('bairro').value = data.bairro || '';
                            document.getElementById('cidade').value = data.localidade || '';
                            document.getElementById('uf').value = data.uf || '';

                            // Campo de referência = Cidade + UF
                            let cidade = data.localidade || '';
                            let uf = data.uf || '';
                            document.getElementById('referencia').value = cidade && uf ? `${cidade} - ${uf}` : '';
                        } else {
                            Swal.fire('Erro', 'CEP não encontrado.', 'error');
                        }
                    })
                    .catch(() => {
                        Swal.fire('Erro', 'Falha ao consultar o CEP.', 'error');
                    });
            } else if (cep.length > 0) {
                Swal.fire('Atenção', 'CEP inválido. Digite 8 dígitos.', 'warning');
            }
        }
    });

   
});

document.addEventListener('DOMContentLoaded', function() {
    const tabs = ['dados-pessoais', 'contato', 'acesso'];
    let currentTab = 0;
    
    const btnAnterior = document.getElementById('btnAnterior');
    const btnProximo = document.getElementById('btnProximo');
    const btnSalvar = document.getElementById('btnSalvar');
    const progressBar = document.querySelector('.progress-bar');
    
    // Navegação entre tabs
    function updateNavigation() {
        btnAnterior.disabled = currentTab === 0;
        
        if (currentTab === tabs.length - 1) {
            btnProximo.style.display = 'none';
            btnSalvar.style.display = 'inline-block';
        } else {
            btnProximo.style.display = 'inline-block';
            btnSalvar.style.display = 'none';
        }
        
        // Atualizar progress bar
        const progress = ((currentTab + 1) / tabs.length) * 100;
        progressBar.style.width = progress + '%';
    }
    
    btnProximo.addEventListener('click', function() {
        if (validateCurrentTab()) {
            currentTab++;
            showTab(currentTab);
            updateNavigation();
        }
    });
    
    btnAnterior.addEventListener('click', function() {
        currentTab--;
        showTab(currentTab);
        updateNavigation();
    });
    
    function showTab(index) {
        const tabButton = document.getElementById(tabs[index] + '-tab');
        const tab = new bootstrap.Tab(tabButton);
        tab.show();
    }
    
    // Validação básica por tab
    function validateCurrentTab() {
        const currentTabPane = document.getElementById(tabs[currentTab]);
        const requiredFields = currentTabPane.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        return isValid;
    }
    
    // Preview da foto
    document.getElementById('fotoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewFoto').src = e.target.result;
                document.getElementById('previewFoto').style.display = 'block';
                document.getElementById('uploadPlaceholder').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Toggle senha
    document.getElementById('toggleSenha').addEventListener('click', function() {
        const senhaInput = document.getElementById('senhaInput');
        const icon = this.querySelector('i');
        
        if (senhaInput.type === 'password') {
            senhaInput.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            senhaInput.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
    
    document.getElementById('toggleConfirmarSenha').addEventListener('click', function() {
        const confirmarSenhaInput = document.getElementById('confirmarSenhaInput');
        const icon = this.querySelector('i');
        
        if (confirmarSenhaInput.type === 'password') {
            confirmarSenhaInput.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            confirmarSenhaInput.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
    
    // Verificar força da senha
    document.getElementById('senhaInput').addEventListener('input', function() {
        const senha = this.value;
        const strengthBar = document.querySelector('.password-strength .progress-bar');
        const strengthText = document.getElementById('senhaStrength');
        
        let strength = 0;
        if (senha.length >= 6) strength++;
        if (/[a-z]/.test(senha) && /[A-Z]/.test(senha)) strength++;
        if (/\d/.test(senha)) strength++;
        if (/[^a-zA-Z\d]/.test(senha)) strength++;
        
        const strengthLevels = ['Muito fraca', 'Fraca', 'Média', 'Forte', 'Muito forte'];
        const strengthColors = ['bg-danger', 'bg-warning', 'bg-info', 'bg-success', 'bg-success'];
        
        strengthBar.className = 'progress-bar ' + strengthColors[strength];
        strengthBar.style.width = (strength * 25) + '%';
        strengthText.textContent = strengthLevels[strength];
        
        checkPasswordMatch();
    });
    
    // Verificar se senhas coincidem
    document.getElementById('confirmarSenhaInput').addEventListener('input', checkPasswordMatch);
    
    function checkPasswordMatch() {
        const senha = document.getElementById('senhaInput').value;
        const confirmarSenha = document.getElementById('confirmarSenhaInput').value;
        const matchText = document.getElementById('senhaMatch');
        
        if (confirmarSenha && senha !== confirmarSenha) {
            matchText.textContent = 'As senhas não coincidem';
            matchText.className = 'text-danger';
        } else if (confirmarSenha && senha === confirmarSenha) {
            matchText.textContent = 'Senhas coincidem';
            matchText.className = 'text-success';
        } else {
            matchText.textContent = 'As senhas devem ser iguais';
            matchText.className = 'text-muted';
        }
    }
    
    // Máscara para telefone
    const telefoneInput = document.querySelector('[name="telefone"]');
    telefoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        value = value.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
        e.target.value = value;
    });
    
    // Reset do modal
    document.getElementById('modalAdicionarFuncionario').addEventListener('hidden.bs.modal', function() {
        currentTab = 0;
        showTab(0);
        updateNavigation();
        document.getElementById('formFuncionario').reset();
        document.getElementById('previewFoto').style.display = 'none';
        document.getElementById('uploadPlaceholder').style.display = 'block';
        document.querySelectorAll('.is-invalid').forEach(field => field.classList.remove('is-invalid'));
    });
    
    // Inicializar
    updateNavigation();
});
document.addEventListener('DOMContentLoaded', function() {
    // Máscaras
    $('input[name="cpf"]').mask('000.000.000-00');
    $('input[name="rg"]').mask('00.000.000-0');
    $('input[name="telefone"]').mask('(00) 00000-0000');
    $('input[name="cep"]').mask('00000-000');

    // Validação de e-mail
    const emailInput = document.querySelector('input[name="email"]');
    emailInput.addEventListener('blur', function() {
        const emailVal = emailInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailVal && !emailPattern.test(emailVal)) {
            emailInput.classList.add('is-invalid');
        } else {
            emailInput.classList.remove('is-invalid');
        }
    });

    // Preview da foto
    const fotoInput = document.getElementById('fotoInput');
    const previewFoto = document.getElementById('previewFoto');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');

    fotoInput.addEventListener('change', function() {
        const file = fotoInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewFoto.src = e.target.result;
                previewFoto.style.display = 'block';
                uploadPlaceholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        } else {
            previewFoto.style.display = 'none';
            uploadPlaceholder.style.display = 'block';
        }
    });

    // Auto preenchimento de endereço via ViaCEP
    $('input[name="cep"]').on('blur', function() {
        const cep = $(this).val().replace(/\D/g, '');
        if (cep.length === 8) {
            $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function(data) {
                if (!data.erro) {
                    $('input[name="rua"]').val(data.logradouro);
                    $('input[name="bairro"]').val(data.bairro);
                    $('input[name="cidade"]').val(data.localidade);
                    $('select[name="uf"]').val(data.uf);
                } else {
                    Swal.fire('CEP não encontrado', 'Verifique o CEP digitado.', 'warning');
                }
            }).fail(function() {
                Swal.fire('Erro', 'Não foi possível buscar o CEP.', 'error');
            });
        }
    });
});
