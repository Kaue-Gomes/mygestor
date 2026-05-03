
document.addEventListener('DOMContentLoaded', function() {
    // =================== TEMA CLARO/ESCURO ===================
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = themeToggle.querySelector('i');

    function setTheme(isDark) {
        document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
        themeIcon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
        localStorage.setItem('dashboard-theme', isDark ? 'dark' : 'light');
    }

    const savedTheme = localStorage.getItem('dashboard-theme');
    if (savedTheme) {
        setTheme(savedTheme === 'dark');
    } else {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        setTheme(prefersDark);
    }

    themeToggle.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        setTheme(currentTheme !== 'dark');
    });

    // =================== LOGOUT COM SWEETALERT ===================
    
       // =================== BUSCA AUTOMÁTICA DE CEP ===================
       function setupCEP() {
        // Criar campo CEP se não existir
        let campoCEP = document.getElementById('cep');
        if (!campoCEP) {
            const divCEP = document.createElement('div');
            divCEP.className = 'col-md-4 mb-3';
            
            const labelCEP = document.createElement('label');
            labelCEP.className = 'form-label';
            labelCEP.textContent = 'CEP';
            labelCEP.htmlFor = 'cep';
            
            campoCEP = document.createElement('input');
            campoCEP.type = 'text';
            campoCEP.id = 'cep';
            campoCEP.name = 'cep';
            campoCEP.className = 'form-control';
            campoCEP.placeholder = '00000-000';
            campoCEP.maxLength = 9;
            
            divCEP.appendChild(labelCEP);
            divCEP.appendChild(campoCEP);
            
            // Inserir antes do primeiro campo de endereço
            const formEndereco = document.getElementById('formEndereco');
            const primeiraLinha = formEndereco.querySelector('.row:first-child');
            if (primeiraLinha) {
                primeiraLinha.prepend(divCEP);
            } else {
                formEndereco.prepend(divCEP);
            }
        }

        // Máscara para CEP
        campoCEP.addEventListener('input', function() {
            let valor = this.value.replace(/\D/g, '');
            if (valor.length > 8) valor = valor.substring(0, 8);
            
            valor = valor.replace(/^(\d{5})(\d)/, '$1-$2');
            this.value = valor;
            
            // Buscar CEP quando completo
            if (valor.length === 9) {
                buscarCEP(valor.replace('-', ''));
            }
        });

        // Função para buscar CEP na API ViaCEP
        async function buscarCEP(cep) {
            try {
                const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
                const data = await response.json();
                
                if (!data.erro) {
                    // Preencher campos automaticamente
                    document.getElementById('rua').value = data.logradouro || '';
                    document.getElementById('bairro').value = data.bairro || '';
                    document.getElementById('cidade').value = data.localidade || '';
                    document.getElementById('estado').value = data.uf || '';
                    
                    // Focar no campo número
                    const campoNumero = document.getElementById('numero_endereco');
                    if (campoNumero) {
                        campoNumero.focus();
                    }
                    
                    showToast('Endereço preenchido automaticamente!', 'success');
                } else {
                    showToast('CEP não encontrado', 'warning');
                }
            } catch (error) {
                console.error('Erro ao buscar CEP:', error);
                showToast('Erro ao consultar CEP. Tente novamente.', 'danger');
            }
        }
    }

    // Inicializar o campo CEP
    setupCEP();
    // =================== TOGGLE DO MENU ===================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');

    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        content.classList.toggle('expanded');
        localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
    });

    mobileToggle.addEventListener('click', () => {
        sidebar.classList.toggle('show');
    });

    const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
    if (isCollapsed) {
        sidebar.classList.add('collapsed');
        content.classList.add('expanded');
    }

    // =================== RESPONSIVIDADE MENU ===================
    const mediaQuery = window.matchMedia('(max-width: 991.98px)');
    function handleMediaChange(e) {
        if (e.matches) {
            sidebar.classList.remove('collapsed');
            content.classList.remove('expanded');
            sidebar.classList.add('mobile');
        } else {
            sidebar.classList.remove('mobile');
            const sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            if (sidebarCollapsed) {
                sidebar.classList.add('collapsed');
                content.classList.add('expanded');
            }
        }
    }
    handleMediaChange(mediaQuery);
    mediaQuery.addEventListener('change', handleMediaChange);

    // =================== SELEÇÃO NO MENU ===================
    

    // =================== ANIMAÇÕES DOS CARDS ===================
    const cards = document.querySelectorAll('.data-card');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px'
    };

    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                cardObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        cardObserver.observe(card);
    });

    // =================== TOAST NOTIFICATIONS ===================
    function showToast(message, type = 'success') {
        const toastContainer = document.getElementById('toast-container') || createToastContainer();
        const toast = createToastElement(message, type);
        toastContainer.appendChild(toast);
        
        // Initialize Bootstrap Toast
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast after hiding
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1100';
        document.body.appendChild(container);
        return container;
    }

    function createToastElement(message, type) {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;
        
        return toast;
    }

    // =================== FORMULÁRIO COM FETCH ===================
   document.getElementById('formAdicionarCliente').addEventListener('submit', async function(e) {
    e.preventDefault();

    // Mostrar indicador de carregamento
    const btnSubmit = this.querySelector('button[type="submit"]');
    const btnText = btnSubmit.innerHTML;
    btnSubmit.disabled = true;
    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processando...';

    const formCliente = new FormData(this);
    const formEndereco = new FormData(document.getElementById('formEndereco'));

    // Adicionar dados do endereço ao formulário principal
    for (let [key, value] of formEndereco.entries()) {
        formCliente.append(key, value);
    }

    try {
        const response = await fetch(this.action, {
            method: 'POST',
            body: formCliente
        });

        const data = await response.json();

        // Restaurar o botão
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = btnText;

        if (data.status === 'success') {
            showToast(data.message || 'Cliente cadastrado com sucesso!', 'success');

            // Limpar formulários
            this.reset();
            document.getElementById('formEndereco').reset();

            // Atualizar tabela de clientes
            carregarClientes(); // ✅ Atualiza a tabela automaticamente

        } else {
            showToast(data.message || 'Erro ao cadastrar cliente.', 'danger');
        }

    } catch (err) {
        // Restaurar o botão em caso de erro
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = btnText;
        showToast('Erro ao enviar formulário. Tente novamente.', 'danger');

        // Enviar erro ao servidor para log
        fetch('../../back/logs/log_erro.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `erro=${encodeURIComponent(err.message)}&origem=cliente_form_fetch`
        });
    }
});

    // =================== MÁSCARAS DE FORMULÁRIO ===================
    function mascaraCPF(input) {
        let valor = input.value.replace(/\D/g, '');
        if (valor.length > 11) valor = valor.substring(0, 11);
        
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        
        input.value = valor;
    }

    function mascaraTelefone(input) {
        let valor = input.value.replace(/\D/g, '');
        if (valor.length > 11) valor = valor.substring(0, 11);
        
        if (valor.length > 10) {
            valor = valor.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
        } else if (valor.length > 5) {
            valor = valor.replace(/^(\d{2})(\d{4})(\d{0,4})$/, '($1) $2-$3');
        } else if (valor.length > 2) {
            valor = valor.replace(/^(\d{2})(\d{0,5})$/, '($1) $2');
        }
        
        input.value = valor;
    }

    function mascaraRG(input) {
        let valor = input.value.replace(/\D/g, '');
        if (valor.length > 9) valor = valor.substring(0, 9);
        
        valor = valor.replace(/(\d{2})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d{1})$/, '$1-$2');
        
        input.value = valor;
    }

    // Aplicar máscaras aos campos
    document.getElementById('cpf')?.addEventListener('input', function() {
        mascaraCPF(this);
    });
    
    document.getElementById('numero')?.addEventListener('input', function() {
        mascaraTelefone(this);
    });
    
    document.getElementById('rg')?.addEventListener('input', function() {
        mascaraRG(this);
    });

    // Configuração do campo CEP e busca automática (opcional)
    const campoCEP = document.getElementById('cep') || document.createElement('input');
    campoCEP.addEventListener('input', function() {
        let valor = this.value.replace(/\D/g, '');
        if (valor.length > 8) valor = valor.substring(0, 8);
        
        valor = valor.replace(/^(\d{5})(\d)/, '$1-$2');
        this.value = valor;
    });

    // Configurar validação customizada do formulário
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });

    // Configuração automática da data de cadastro
    const campoDataCadastro = document.getElementById('data_cadastro');
    
    if (campoDataCadastro) {
        const agora = new Date();
        const dataFormatada = agora.toISOString().slice(0, 19).replace('T', ' ');
        campoDataCadastro.value = dataFormatada;
    }
});


function carregarClientes() {
    fetch('https://mygestorexample.codesky.com.br/back/vendedor/get_clients.php')
        .then(response => response.json())
        .then(clientes => {
    

            const tbody = document.querySelector('#tabelaClientes tbody');
            if (!tbody) {
                console.error("Elemento <tbody> não encontrado!");
                return;
            }

            tbody.innerHTML = ''; // Limpa qualquer conteúdo anterior

            clientes.forEach(cliente => {
                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td>${cliente.nome}</td>
                    <td>${cliente.rg || ''}</td>
                    <td>${cliente.cpf}</td>
                    <td>${cliente.email || ''}</td>
                    <td>${cliente.numero || ''}</td>
                    <td>${cliente.avaliacao ? `${cliente.avaliacao} estrela(s)` : ''}</td>
                    <td>${cliente.como_conheceu || ''}</td>
                    <td>
                        <button class="btn-editar" data-id="${cliente.id}">Editar</button>
                        <button class="btn-detalhes" data-id="${cliente.id}">Mais Detalhes</button>
                    </td>
                `;

                tbody.appendChild(tr);
            });

            // Eventos dos botões
            document.querySelectorAll('.btn-editar').forEach(botao => {
                botao.addEventListener('click', function () {
                    const id = this.dataset.id;
            
                    // Chamar função ou abrir modal para edição
                });
            });

            document.querySelectorAll('.btn-detalhes').forEach(botao => {
                botao.addEventListener('click', function () {
                    const id = this.dataset.id;
            
                    // Abrir modal ou redirecionar para página de detalhes
                });
            });

        })
        .catch(error => {
            console.error("Erro ao carregar clientes:", error);
        });
}
