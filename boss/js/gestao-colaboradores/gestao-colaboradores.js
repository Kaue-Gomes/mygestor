// Gestão de Colaboradores - JavaScript
// Sistema de Gestão de Colaboradores

// Variáveis globais
let colaboradores = [];
let filtrosAtivos = {};
let colaboradorEditando = null;

// Inicialização da página
document.addEventListener('DOMContentLoaded', function() {
    inicializarGestaoColaboradores();
});

// Função principal de inicialização
async function inicializarGestaoColaboradores() {
    try {
        await carregarEstatisticas();
        await carregarColaboradores();
        inicializarEventos();
        inicializarFiltros();
        inicializarToggleMenu();
    } catch (error) {
        console.error('Erro ao inicializar gestão de colaboradores:', error);
        mostrarNotificacao('Erro ao carregar dados', 'error');
    }
}

// Carregar estatísticas dos colaboradores
async function carregarEstatisticas() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dados_graficos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'estatisticas' })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.status === 'success') {
            atualizarEstatisticas(data.dados);
        } else {
            throw new Error(data.message || 'Erro ao carregar estatísticas');
        }
    } catch (error) {
        console.error('Erro ao carregar estatísticas:', error);
        // Usar dados mock em caso de erro
        atualizarEstatisticas({
            total: 0,
            ativos: 0,
            administradores: 0,
            usuarios: 0
        });
    }
}

// Atualizar estatísticas na interface
function atualizarEstatisticas(dados) {
    const elementos = {
        'totalColaboradores': dados.total || 0,
        'colaboradoresAtivos': dados.ativos || 0,
        'administradores': dados.administradores || 0,
        'usuarios': dados.usuarios || 0
    };

    Object.keys(elementos).forEach(id => {
        const elemento = document.getElementById(id);
        if (elemento) {
            elemento.textContent = elementos[id];
        }
    });
}

// Carregar lista de colaboradores
async function carregarColaboradores() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dados_graficos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'listar_colaboradores' })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.status === 'success') {
            colaboradores = data.colaboradores || [];
            renderizarTabelaColaboradores();
        } else {
            throw new Error(data.message || 'Erro ao carregar colaboradores');
        }
    } catch (error) {
        console.error('Erro ao carregar colaboradores:', error);
        colaboradores = [];
        renderizarTabelaColaboradores();
    }
}

// Renderizar tabela de colaboradores
function renderizarTabelaColaboradores() {
    const tbody = document.getElementById('colaboradoresTable');
    if (!tbody) return;

    const colaboradoresFiltrados = aplicarFiltros(colaboradores);
    
    tbody.innerHTML = colaboradoresFiltrados.map(colaborador => `
        <tr>
            <td>
                <div class="d-flex align-items-center">
                    <div class="avatar me-3">
                        <img src="${colaborador.foto || 'https://mygestorexample.codesky.com.br/assets/img/default-avatar.png'}" 
                             alt="Avatar" 
                             class="rounded-circle" 
                             width="40" 
                             height="40"
                             onerror="this.src='assets/img/default-avatar.png'">
                    </div>
                    <div>
                        <div class="fw-bold">${colaborador.nome || 'N/A'}</div>
                        <small class="text-muted">${colaborador.email || 'N/A'}</small>
                    </div>
                </div>
            </td>
            <td>${colaborador.email || 'N/A'}</td>
            <td>${colaborador.departamento || 'N/A'}</td>
            <td>
                <span class="badge ${colaborador.tipo === 'administrador' ? 'bg-warning' : 'bg-info'}">
                    ${colaborador.tipo === 'administrador' ? 'Administrador' : 'Vendedor'}
                </span>
            </td>
            <td>
                <span class="status-badge status-${colaborador.status || 'Ativo'}">
                    ${formatarStatus(colaborador.status)}
                </span>
            </td>
            <td>${formatarData(colaborador.data_admissao)}</td>
            <td>
                <div class="btn-group" role="group">
                    <button type="button" 
                            class="btn btn-sm btn-outline-primary btn-action" 
                            onclick="verDetalhesColaborador('${colaborador.id}')"
                            title="Ver detalhes">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" 
                            class="btn btn-sm btn-outline-warning btn-action" 
                            onclick="editarColaborador('${colaborador.id}')"
                            title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" 
                            class="btn btn-sm btn-outline-danger btn-action" 
                            onclick="excluirColaborador('${colaborador.id}')"
                            title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Aplicar filtros aos colaboradores
function aplicarFiltros(colaboradores) {
    return colaboradores.filter(colaborador => {
        if (filtrosAtivos.departamento && colaborador.departamento !== filtrosAtivos.departamento) {
            return false;
        }
        if (filtrosAtivos.tipo && colaborador.tipo !== filtrosAtivos.tipo) {
            return false;
        }
        if (filtrosAtivos.status && colaborador.status !== filtrosAtivos.status) {
            return false;
        }
        if (filtrosAtivos.dataAdmissao) {
            const dataAdmissao = new Date(colaborador.data_admissao);
            const dataFiltro = new Date(filtrosAtivos.dataAdmissao);
            if (dataAdmissao < dataFiltro) {
                return false;
            }
        }
        return true;
    });
}

// Inicializar eventos da página
function inicializarEventos() {
    // Botão adicionar colaborador
    const btnAdicionar = document.getElementById('btnAdicionarColaborador');
    if (btnAdicionar) {
        btnAdicionar.addEventListener('click', () => {
            abrirModalColaborador();
        });
    }
    
    // Adicionar máscara para CPF
    const cpfElement = document.getElementById('cpf');
    if (cpfElement) {
        cpfElement.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
                e.target.value = value;
            }
        });
    }
    
    // Adicionar máscara para RG
    const rgElement = document.getElementById('rg');
    if (rgElement) {
        rgElement.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 9) {
                value = value.replace(/(\d{2})(\d{3})(\d{3})(\d{1})/, '$1.$2.$3-$4');
                e.target.value = value;
            }
        });
    }
    
    // Adicionar máscara para telefone
    const telefoneElement = document.getElementById('telefone');
    if (telefoneElement) {
        telefoneElement.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length === 11) {
                    value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                } else if (value.length === 10) {
                    value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
                }
                e.target.value = value;
            }
        });
    }

    // Botão filtros
    const btnFiltros = document.getElementById('btnFiltros');
    if (btnFiltros) {
        btnFiltros.addEventListener('click', () => {
            const modal = new bootstrap.Modal(document.getElementById('modalFiltros'));
            modal.show();
        });
    }

    // Botão salvar colaborador
    const btnSalvar = document.getElementById('btnSalvarColaborador');
    if (btnSalvar) {
        btnSalvar.addEventListener('click', salvarColaborador);
    }

    // Botão aplicar filtros
    const btnAplicarFiltros = document.getElementById('btnAplicarFiltros');
    if (btnAplicarFiltros) {
        btnAplicarFiltros.addEventListener('click', aplicarFiltrosInterface);
    }

    // Botão limpar filtros
    const btnLimparFiltros = document.getElementById('btnLimparFiltros');
    if (btnLimparFiltros) {
        btnLimparFiltros.addEventListener('click', limparFiltros);
    }
}

// Inicializar filtros
function inicializarFiltros() {
    const filtros = ['departamento', 'tipo', 'status', 'dataAdmissao'];
    
    filtros.forEach(filtro => {
        const elemento = document.getElementById(`filtro${filtro.charAt(0).toUpperCase() + filtro.slice(1)}`);
        if (elemento) {
            elemento.addEventListener('change', () => {
                aplicarFiltrosInterface();
            });
        }
    });
}

// Aplicar filtros da interface
function aplicarFiltrosInterface() {
    const filtros = {
        departamento: document.getElementById('filtroDepartamento')?.value || '',
        tipo: document.getElementById('filtroTipo')?.value || '',
        status: document.getElementById('filtroStatus')?.value || '',
        dataAdmissao: document.getElementById('filtroData')?.value || ''
    };

    // Remover filtros vazios
    Object.keys(filtros).forEach(key => {
        if (!filtros[key]) {
            delete filtros[key];
        }
    });

    filtrosAtivos = filtros;
    renderizarTabelaColaboradores();
    
    // Fechar modal de filtros
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalFiltros'));
    if (modal) {
        modal.hide();
    }
}

// Limpar filtros
function limparFiltros() {
    const filtros = ['departamento', 'tipo', 'status', 'dataAdmissao'];
    
    filtros.forEach(filtro => {
        const elemento = document.getElementById(`filtro${filtro.charAt(0).toUpperCase() + filtro.slice(1)}`);
        if (elemento) {
            elemento.value = '';
        }
    });

    filtrosAtivos = {};
    renderizarTabelaColaboradores();
}

// Abrir modal de colaborador
function abrirModalColaborador(colaborador = null) {
    colaboradorEditando = colaborador;
    const modal = new bootstrap.Modal(document.getElementById('modalColaborador'));
    
    if (colaborador) {
        preencherFormularioColaborador(colaborador);
        document.querySelector('#modalColaborador .modal-title').textContent = 'Editar Colaborador';
    } else {
        limparFormularioColaborador();
        document.querySelector('#modalColaborador .modal-title').textContent = 'Novo Colaborador';
    }
    
    modal.show();
}

// Preencher formulário com dados do colaborador
function preencherFormularioColaborador(colaborador) {
    const campos = ['nome', 'email', 'telefone', 'departamento', 'tipo', 'status'];
    
    campos.forEach(campo => {
        const elemento = document.getElementById(campo);
        if (elemento) {
            elemento.value = colaborador[campo] || '';
        }
    });

    // Preencher data de admissão
    const dataAdmissao = document.getElementById('dataAdmissao');
    if (dataAdmissao && colaborador.data_admissao) {
        dataAdmissao.value = colaborador.data_admissao.split(' ')[0];
    }

    // Preencher data de nascimento
    const dataNascimento = document.getElementById('dataNascimento');
    if (dataNascimento && colaborador.data_criacao) {
        dataNascimento.value = colaborador.data_criacao.split(' ')[0];
    }

    // Preencher RG e CPF
    const rg = document.getElementById('rg');
    if (rg && colaborador.rg) {
        rg.value = colaborador.rg;
    }

    const cpf = document.getElementById('cpf');
    if (cpf && colaborador.cpf) {
        cpf.value = colaborador.cpf;
    }
}

// Limpar formulário de colaborador
function limparFormularioColaborador() {
    const campos = ['nome', 'email', 'telefone', 'departamento', 'tipo', 'status', 'dataAdmissao', 'dataNascimento', 'rg', 'cpf', 'senha', 'confirmarSenha', 'observacoes'];
    
    campos.forEach(campo => {
        const elemento = document.getElementById(campo);
        if (elemento) {
            elemento.value = '';
        }
    });
}

// Salvar colaborador
async function salvarColaborador() {
    try {
        // Validação do CPF no frontend
        const cpfElement = document.getElementById('cpf');
        if (cpfElement && cpfElement.value.trim()) {
            const cpf = cpfElement.value.replace(/[^0-9]/g, '');
            if (cpf.length !== 11) {
                mostrarNotificacao('CPF inválido! O CPF deve conter exatamente 11 dígitos.', 'error');
                return;
            }
        }
        
        const formData = new FormData();
        const campos = ['nome', 'email', 'telefone', 'departamento', 'tipo', 'status', 'dataAdmissao', 'dataNascimento', 'rg', 'cpf', 'senha', 'confirmarSenha', 'observacoes'];
        
        campos.forEach(campo => {
            const elemento = document.getElementById(campo);
            if (elemento) {
                formData.append(campo, elemento.value);
            }
        });

        if (colaboradorEditando) {
            formData.append('id', colaboradorEditando.id);
            formData.append('acao', 'editar');
        } else {
            formData.append('acao', 'adicionar');
        }

        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/gerenciar_colaboradores.php', {
            method: 'POST',
            body: formData
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.status === 'success') {
            mostrarNotificacao(data.message || 'Colaborador salvo com sucesso!', 'success');
            await carregarColaboradores();
            await carregarEstatisticas();
            
            // Fechar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalColaborador'));
            if (modal) {
                modal.hide();
            }
        } else {
            throw new Error(data.message || 'Erro ao salvar colaborador');
        }
    } catch (error) {
        console.error('Erro ao salvar colaborador:', error);
        
        // Verificar se é um erro de validação específico
        let mensagemErro = 'Erro ao salvar colaborador';
        
        if (error.message.includes('CPF deve conter 11 dígitos')) {
            mensagemErro = 'CPF inválido! O CPF deve conter exatamente 11 dígitos.';
        } else if (error.message.includes('Email já cadastrado')) {
            mensagemErro = 'Email já está cadastrado no sistema.';
        } else if (error.message.includes('Campo obrigatório')) {
            mensagemErro = error.message;
        } else if (error.message) {
            mensagemErro = error.message;
        }
        
        mostrarNotificacao(mensagemErro, 'error');
    }
}

// Ver detalhes do colaborador
async function verDetalhesColaborador(id) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dados_graficos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'detalhes_colaborador', id })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.status === 'success') {
            const colaborador = data.colaborador;
            const modalContent = document.getElementById('modalColaboradorContent');
            
            if (modalContent) {
                modalContent.innerHTML = `
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="${colaborador.foto || 'https://mygestorexample.codesky.com.br/assets/img/default-avatar.png'}" 
                                 alt="Avatar" 
                                 class="rounded-circle mb-3" 
                                 width="120" 
                                 height="120"
                                 onerror="this.src='assets/img/default-avatar.png'">
                        </div>
                        <div class="col-md-8">
                            <h5 class="mb-3">${colaborador.nome || 'N/A'}</h5>
                            <div class="row">
                                <div class="col-6">
                                    <p><strong>Email:</strong> ${colaborador.email || 'N/A'}</p>
                                    <p><strong>Telefone:</strong> ${colaborador.telefone || 'N/A'}</p>
                                    <p><strong>Departamento:</strong> ${colaborador.departamento || 'N/A'}</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Tipo:</strong> 
                                        <span class="badge ${colaborador.tipo === 'administrador' ? 'bg-warning' : 'bg-info'}">
                                            ${colaborador.tipo === 'administrador' ? 'Administrador' : 'Vendedor'}
                                        </span>
                                    </p>
                                    <p><strong>Status:</strong> 
                                        <span class="status-badge status-${colaborador.status || 'Ativo'}">
                                            ${formatarStatus(colaborador.status)}
                                        </span>
                                    </p>
                                    <p><strong>Data de Admissão:</strong> ${formatarData(colaborador.data_admissao)}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            const modal = new bootstrap.Modal(document.getElementById('modalDetalhesColaborador'));
            modal.show();
        } else {
            throw new Error(data.message || 'Erro ao carregar detalhes');
        }
    } catch (error) {
        console.error('Erro ao carregar detalhes:', error);
        mostrarNotificacao('Erro ao carregar detalhes do colaborador', 'error');
    }
}

// Editar colaborador
async function editarColaborador(id) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dados_graficos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'detalhes_colaborador', id })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.status === 'success') {
            abrirModalColaborador(data.colaborador);
        } else {
            throw new Error(data.message || 'Erro ao carregar dados do colaborador');
        }
    } catch (error) {
        console.error('Erro ao editar colaborador:', error);
        mostrarNotificacao('Erro ao carregar dados do colaborador', 'error');
    }
}

// Excluir colaborador
async function excluirColaborador(id) {
    try {
        const result = await Swal.fire({
            title: 'Confirmar exclusão',
            text: 'Tem certeza que deseja excluir este colaborador?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sim, excluir!',
            cancelButtonText: 'Cancelar'
        });

        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('acao', 'excluir');
            formData.append('id', id);

            const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/gerenciar_colaboradores.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const data = await response.json();
            
            if (data.status === 'success') {
                mostrarNotificacao('Colaborador excluído com sucesso!', 'success');
                await carregarColaboradores();
                await carregarEstatisticas();
            } else {
                throw new Error(data.message || 'Erro ao excluir colaborador');
            }
        }
    } catch (error) {
        console.error('Erro ao excluir colaborador:', error);
        mostrarNotificacao('Erro ao excluir colaborador', 'error');
    }
}

// Alternar tema
function alternarTema() {
    const html = document.documentElement;
    const icon = document.querySelector('#themeToggle i');
    
    if (html.getAttribute('data-bs-theme') === 'dark') {
        html.setAttribute('data-bs-theme', 'light');
        icon.className = 'fas fa-moon';
        localStorage.setItem('dashboard-theme', 'light');
    } else {
        html.setAttribute('data-bs-theme', 'dark');
        icon.className = 'fas fa-sun';
        localStorage.setItem('dashboard-theme', 'dark');
    }
}

// Funções utilitárias
function formatarStatus(status) {
    const statusMap = {
        'Ativo': 'Ativo',
        'ferias': 'Férias',
        'licenca': 'Licença'
    };
    return statusMap[status] || status;
}

function formatarData(data) {
    if (!data) return 'N/A';
    return new Date(data).toLocaleDateString('pt-BR');
}

function mostrarNotificacao(mensagem, tipo = 'info') {
    Swal.fire({
        title: tipo === 'success' ? 'Sucesso!' : tipo === 'error' ? 'Erro!' : 'Aviso',
        text: mensagem,
        icon: tipo,
        timer: tipo === 'success' ? 2000 : undefined,
        timerProgressBar: tipo === 'success'
    });
}

// Carregar tema salvo
document.addEventListener('DOMContentLoaded', function() {
    const temaSalvo = localStorage.getItem('dashboard-theme');
    if (temaSalvo === 'dark') {
        document.documentElement.setAttribute('data-bs-theme', 'dark');
        const icon = document.querySelector('#themeToggle i');
        if (icon) {
            icon.className = 'fas fa-sun';
        }
    }
});

// Inicializar toggle menu
function inicializarToggleMenu() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    
    // Toggle para desktop
    if (sidebarToggle && sidebar && content) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            content.classList.toggle('expanded');
            localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
        });
    }
    
    // Toggle para mobile
    if (mobileToggle && sidebar && content) {
        mobileToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
        
        // Fechar sidebar ao clicar fora em mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth < 768) {
                if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }
    
    // Theme toggle
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', alternarTema);
    }
    
    // Verificar estado inicial do sidebar
    const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
    if (isCollapsed && sidebar && content) {
        sidebar.classList.add('collapsed');
        content.classList.add('expanded');
    }
    
    // Logout
    const logoutButton = document.getElementById('logout-button');
    if (logoutButton) {
        logoutButton.addEventListener('click', function() {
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
                    // 1. Faz uma requisição para o servidor encerrar a sessão (se necessário)
                    fetch('../../back/logout.php', {
                        method: 'POST',
                        credentials: 'same-origin' // Envia cookies se estiver no mesmo domínio
                    }).then(() => {
                        // 2. Limpa dados do lado do cliente (localStorage, sessionStorage, cookies)
                        localStorage.clear();    // Remove tudo do localStorage
                        sessionStorage.clear();  // Remove tudo do sessionStorage
                        
                        // 3. Limpa cookies (opcional, se necessário)
                        document.cookie.split(";").forEach(cookie => {
                            const [name] = cookie.split("=");
                            document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                        });

                        // 4. Mostra mensagem de sucesso e redireciona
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
    }
}
