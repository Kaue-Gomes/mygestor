// Sistema de Mensagens - JavaScript

let mensagens = [];
let currentEditingId = null;

// Inicialização da página
document.addEventListener('DOMContentLoaded', function() {
    inicializarMensagens();
});

// Função principal de inicialização
async function inicializarMensagens() {
    try {
        await carregarEstatisticas();
        await carregarMensagens();
        inicializarEventos();
        inicializarToggleMenu();
    } catch (error) {
        console.error('Erro ao inicializar sistema de mensagens:', error);
        mostrarNotificacao('Erro ao carregar dados', 'error');
    }
}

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
        });
    }
    
    // Toggle para mobile
    if (mobileToggle && sidebar && content) {
        mobileToggle.addEventListener('click', function() {
            sidebar.classList.toggle('sidebar-open');
            content.classList.toggle('content-shifted');
        });
        
        // Fechar sidebar ao clicar fora em mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth < 768) {
                if (!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                    sidebar.classList.remove('sidebar-open');
                    content.classList.remove('content-shifted');
                }
            }
        });
    }
    
    // Theme toggle
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', alternarTema);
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
                    localStorage.clear();
                    sessionStorage.clear();
                    window.location.href = '../../index.php';
                }
            });
        });
    }
}

// Carregar estatísticas
async function carregarEstatisticas() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/mensagens/get_estatisticas.php');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.success) {
            atualizarEstatisticas(data.dados);
        } else {
            throw new Error(data.message || 'Erro ao carregar estatísticas');
        }
    } catch (error) {
        console.error('Erro ao carregar estatísticas:', error);
        // Usar dados mock em caso de erro
        atualizarEstatisticas({
            total: 0,
            ativas: 0,
            aniversariantes: 0,
            periodo_ativo: 0
        });
    }
}

// Atualizar estatísticas na interface
function atualizarEstatisticas(dados) {
    const elementos = {
        'totalMensagens': dados.total || 0,
        'mensagensAtivas': dados.ativas || 0,
        'aniversariantes': dados.aniversariantes || 0,
        'periodoAtivo': dados.periodo_ativo || 0
    };

    Object.keys(elementos).forEach(id => {
        const elemento = document.getElementById(id);
        if (elemento) {
            if (id === 'periodoAtivo') {
                elemento.textContent = `${elementos[id]} dias`;
            } else {
                elemento.textContent = elementos[id];
            }
        }
    });
}

// Carregar lista de mensagens
async function carregarMensagens() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/mensagens/listar_mensagens.php');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.success) {
            mensagens = data.mensagens || [];
            renderizarTabelaMensagens();
        } else {
            throw new Error(data.message || 'Erro ao carregar mensagens');
        }
    } catch (error) {
        console.error('Erro ao carregar mensagens:', error);
        mensagens = [];
        renderizarTabelaMensagens();
    }
}

// Renderizar tabela de mensagens
function renderizarTabelaMensagens() {
    const tbody = document.getElementById('messagesTableBody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (mensagens.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-2x mb-3"></i>
                    <p>Nenhuma mensagem configurada</p>
                </td>
            </tr>
        `;
        return;
    }

    mensagens.forEach(mensagem => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <div class="d-flex align-items-center">
                    <div class="message-type-icon message-type-${mensagem.tipo}">
                        ${getTipoIcon(mensagem.tipo)}
                    </div>
                    <span class="fw-medium">${getTipoNome(mensagem.tipo)}</span>
                </div>
            </td>
            <td>
                <div>
                    <div class="fw-bold">${mensagem.titulo}</div>
                    <small class="text-muted">${mensagem.conteudo.substring(0, 50)}${mensagem.conteudo.length > 50 ? '...' : ''}</small>
                </div>
            </td>
            <td>
                <span class="badge bg-light text-dark">${getDestinatariosNome(mensagem.destinatarios)}</span>
            </td>
            <td>
                <div>
                    <div class="fw-medium">${formatarData(mensagem.data_inicio)}</div>
                    <small class="text-muted">${mensagem.data_fim ? `até ${formatarData(mensagem.data_fim)}` : 'Permanente'}</small>
                </div>
            </td>
            <td>
                <span class="status-badge status-${getStatusClass(mensagem)}">${getStatusNome(mensagem)}</span>
            </td>
            <td>
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-primary btn-action" onclick="editarMensagem(${mensagem.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-success btn-action" onclick="toggleMensagem(${mensagem.id})" title="${mensagem.ativa ? 'Desativar' : 'Ativar'}">
                        <i class="fas fa-${mensagem.ativa ? 'pause' : 'play'}"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger btn-action" onclick="excluirMensagem(${mensagem.id})" title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

// Inicializar eventos
function inicializarEventos() {
    // Botão salvar mensagem
    const btnSalvarMensagem = document.getElementById('btnSalvarMensagem');
    if (btnSalvarMensagem) {
        btnSalvarMensagem.addEventListener('click', salvarMensagem);
    }

    // Pesquisa de mensagens
    const searchMessages = document.getElementById('searchMessages');
    if (searchMessages) {
        searchMessages.addEventListener('input', function() {
            filtrarMensagens(this.value);
        });
    }

    // Configurar data de início padrão
    const dataInicio = document.getElementById('dataInicio');
    if (dataInicio) {
        dataInicio.value = new Date().toISOString().split('T')[0];
    }
}

// Salvar mensagem
async function salvarMensagem() {
    try {
        const form = document.getElementById('formNovaMensagem');
        const formData = new FormData(form);
        
        // Validar campos obrigatórios
        const camposObrigatorios = ['tipo', 'titulo', 'conteudo', 'destinatarios', 'periodo', 'data_inicio'];
        for (const campo of camposObrigatorios) {
            if (!formData.get(campo)) {
                throw new Error(`Campo ${campo} é obrigatório`);
            }
        }

        // Calcular data de fim se não for permanente
        if (formData.get('periodo') !== 'permanente') {
            const dataInicio = new Date(formData.get('data_inicio'));
            const dias = parseInt(formData.get('periodo'));
            const dataFim = new Date(dataInicio);
            dataFim.setDate(dataFim.getDate() + dias);
            formData.set('data_fim', dataFim.toISOString().split('T')[0]);
        }

        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/mensagens/salvar_mensagem.php', {
            method: 'POST',
            body: formData
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: 'Mensagem salva com sucesso!',
                timer: 2000,
                showConfirmButton: false
            });
            
            // Fechar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalNovaMensagem'));
            if (modal) {
                modal.hide();
            }
            
            // Limpar formulário
            form.reset();
            
            // Recarregar dados
            await carregarEstatisticas();
            await carregarMensagens();
            
        } else {
            throw new Error(data.message || 'Erro ao salvar mensagem');
        }
        
    } catch (error) {
        console.error('Erro ao salvar mensagem:', error);
        Swal.fire('Erro', error.message || 'Erro ao salvar mensagem', 'error');
    }
}

// Funções auxiliares
function getTipoIcon(tipo) {
    const icons = {
        'aniversario': '🎂',
        'geral': '📢',
        'promocao': '🏷️',
        'manutencao': '🔧'
    };
    return icons[tipo] || '📝';
}

function getTipoNome(tipo) {
    const nomes = {
        'aniversario': 'Aniversário',
        'geral': 'Geral',
        'promocao': 'Promoção',
        'manutencao': 'Manutenção'
    };
    return nomes[tipo] || 'Outro';
}

function getDestinatariosNome(destinatarios) {
    const nomes = {
        'todos': 'Todos',
        'clientes': 'Clientes',
        'vendedores': 'Vendedores',
        'administradores': 'Administradores'
    };
    return nomes[destinatarios] || destinatarios;
}

function getStatusClass(mensagem) {
    if (!mensagem.ativa) return 'inativa';
    if (mensagem.data_fim && new Date(mensagem.data_fim) < new Date()) return 'expirada';
    return 'ativa';
}

function getStatusNome(mensagem) {
    if (!mensagem.ativa) return 'Inativa';
    if (mensagem.data_fim && new Date(mensagem.data_fim) < new Date()) return 'Expirada';
    return 'Ativa';
}

function formatarData(data) {
    if (!data) return 'N/A';
    return new Date(data).toLocaleDateString('pt-BR');
}

function filtrarMensagens(termo) {
    const tbody = document.getElementById('messagesTableBody');
    const linhas = tbody.querySelectorAll('tr');
    
    linhas.forEach(linha => {
        const texto = linha.textContent.toLowerCase();
        const match = texto.includes(termo.toLowerCase());
        linha.style.display = match ? '' : 'none';
    });
}

// Funções de ação
async function editarMensagem(id) {
    const mensagem = mensagens.find(m => m.id === id);
    if (!mensagem) {
        Swal.fire('Erro', 'Mensagem não encontrada', 'error');
        return;
    }
    
    // Preencher formulário com dados da mensagem
    document.getElementById('tipoMensagem').value = mensagem.tipo;
    document.getElementById('tituloMensagem').value = mensagem.titulo;
    document.getElementById('conteudoMensagem').value = mensagem.conteudo;
    document.getElementById('destinatarios').value = mensagem.destinatarios;
    document.getElementById('periodoDuracao').value = mensagem.periodo;
    document.getElementById('dataInicio').value = mensagem.data_inicio;
    document.getElementById('dataFim').value = mensagem.data_fim || '';
    document.getElementById('mensagemAtiva').checked = mensagem.ativa;
    
    currentEditingId = id;
    
    // Abrir modal
    const modal = new bootstrap.Modal(document.getElementById('modalNovaMensagem'));
    modal.show();
}

async function toggleMensagem(id) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/mensagens/toggle_mensagem.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.success) {
            await carregarMensagens();
            await carregarEstatisticas();
            Swal.fire('Sucesso', 'Status da mensagem alterado', 'success');
        } else {
            throw new Error(data.message || 'Erro ao alterar status');
        }
        
    } catch (error) {
        console.error('Erro ao alterar status da mensagem:', error);
        Swal.fire('Erro', error.message || 'Erro ao alterar status', 'error');
    }
}

async function excluirMensagem(id) {
    const result = await Swal.fire({
        title: 'Excluir mensagem?',
        text: 'Esta ação não pode ser desfeita!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
    });

    if (result.isConfirmed) {
        try {
            const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/mensagens/excluir_mensagem.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: id })
            });

            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const data = await response.json();
            
            if (data.success) {
                await carregarMensagens();
                await carregarEstatisticas();
                Swal.fire('Sucesso', 'Mensagem excluída com sucesso', 'success');
            } else {
                throw new Error(data.message || 'Erro ao excluir mensagem');
            }
            
        } catch (error) {
            console.error('Erro ao excluir mensagem:', error);
            Swal.fire('Erro', error.message || 'Erro ao excluir mensagem', 'error');
        }
    }
}

// Alternar tema
function alternarTema() {
    document.body.classList.toggle('dark-theme');
    const icon = document.querySelector('#themeToggle i');
    if (icon) {
        icon.classList.toggle('fa-moon');
        icon.classList.toggle('fa-sun');
    }
}

// Mostrar notificação
function mostrarNotificacao(mensagem, tipo = 'info') {
    Swal.fire({
        icon: tipo,
        title: tipo === 'error' ? 'Erro' : tipo === 'success' ? 'Sucesso' : 'Informação',
        text: mensagem,
        timer: tipo === 'error' ? 0 : 3000,
        showConfirmButton: tipo === 'error'
    });
}
