// Gestão de Metas - JavaScript

// Variáveis globais
let metas = [];
let vendedores = [];
let metaAtual = null;
let modoEdicao = false;

// Elementos DOM
const elementos = {
    totalMetas: document.getElementById('totalMetas'),
    metasAtivas: document.getElementById('metasAtivas'),
    metaVendasAtual: document.getElementById('metaVendasAtual'),
    metaReceitaAtual: document.getElementById('metaReceitaAtual'),
    tabelaMetas: document.getElementById('tabelaMetas'),
    btnAdicionarMeta: document.getElementById('btnAdicionarMeta'),
    btnFiltros: document.getElementById('btnFiltros'),
    btnExportar: document.getElementById('btnExportar'),
    modalMeta: document.getElementById('modalMeta'),
    modalConfirmacao: document.getElementById('modalConfirmacao'),
    formMeta: document.getElementById('formMeta'),
    btnSalvarMeta: document.getElementById('btnSalvarMeta'),
    btnConfirmarAcao: document.getElementById('btnConfirmarAcao'),
    mensagemConfirmacao: document.getElementById('mensagemConfirmacao'),
    tipoMeta: document.getElementById('tipoMeta'),
    vendedor: document.getElementById('vendedor'),
    vendedorRow: document.getElementById('vendedorRow'),
    periodo: document.getElementById('periodo'),
    metaVendas: document.getElementById('metaVendas'),
    metaReceita: document.getElementById('metaReceita'),
    tempoMedioEstoque: document.getElementById('tempoMedioEstoque'),
    modalMetaLabel: document.getElementById('modalMetaLabel')
};

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    inicializarPagina();
    configurarEventListeners();
});

// Função de inicialização
async function inicializarPagina() {
    try {
        await Promise.all([
            carregarEstatisticas(),
            carregarVendedores(),
            carregarMetas()
        ]);
    } catch (error) {
        console.error('Erro ao inicializar página:', error);
        mostrarNotificacao('Erro ao carregar dados da página', 'error');
    }
}

// Configurar event listeners
function configurarEventListeners() {
    // Botão adicionar meta
    elementos.btnAdicionarMeta.addEventListener('click', abrirModalNovaMeta);
    
    // Botão salvar meta
    elementos.btnSalvarMeta.addEventListener('click', salvarMeta);
    
    // Botão confirmar ação
    elementos.btnConfirmarAcao.addEventListener('click', confirmarAcao);
    
    // Botão exportar
    elementos.btnExportar.addEventListener('click', exportarMetas);
    
    // Botão filtros
    elementos.btnFiltros.addEventListener('click', toggleFiltros);
    
    // Botão atualizar banco de dados
    const btnAtualizarBD = document.getElementById('btnAtualizarBD');
    if (btnAtualizarBD) {
        btnAtualizarBD.addEventListener('click', atualizarBancoDados);
    }
    
    // Event listeners do modal
    elementos.modalMeta.addEventListener('hidden.bs.modal', limparFormulario);
    
    // Event listener para tipo de meta
    elementos.tipoMeta.addEventListener('change', toggleVendedorField);
    
    // Theme toggle
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    
    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => toggleSidebar(sidebar, content));
    }
    
    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => toggleSidebar(sidebar, content));
    }
    
    // Logout
    const logoutButton = document.getElementById('logout-button');
    if (logoutButton) {
        logoutButton.addEventListener('click', logout);
    }
}

// Carregar estatísticas
async function carregarEstatisticas() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/metas/estatisticas.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            atualizarEstatisticas(data.data);
        } else {
            throw new Error(data.message || 'Erro ao carregar estatísticas');
        }
    } catch (error) {
        console.error('Erro ao carregar estatísticas:', error);
        mostrarNotificacao('Erro ao carregar estatísticas', 'error');
    }
}

// Atualizar estatísticas na interface
function atualizarEstatisticas(data) {
    if (elementos.totalMetas) {
        elementos.totalMetas.textContent = data.totalMetas || '0';
    }
    
    if (elementos.metasAtivas) {
        elementos.metasAtivas.textContent = data.metasAtivas || '0';
    }
    
    if (elementos.metaVendasAtual) {
        elementos.metaVendasAtual.textContent = data.metaVendasAtual || '0';
    }
    
    if (elementos.metaReceitaAtual) {
        elementos.metaReceitaAtual.textContent = formatCurrency(data.metaReceitaAtual || 0);
    }
}

// Carregar vendedores
async function carregarVendedores() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/metas/vendedores.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            vendedores = data.data;
            preencherSelectVendedores();
        } else {
            throw new Error(data.message || 'Erro ao carregar vendedores');
        }
    } catch (error) {
        console.error('Erro ao carregar vendedores:', error);
        mostrarNotificacao('Erro ao carregar lista de vendedores', 'error');
    }
}

// Preencher select de vendedores
function preencherSelectVendedores() {
    if (!elementos.vendedor) return;
    
    elementos.vendedor.innerHTML = '<option value="">Selecione um vendedor</option>';
    
    vendedores.forEach(vendedor => {
        const option = document.createElement('option');
        option.value = vendedor.id;
        option.textContent = vendedor.nome;
        elementos.vendedor.appendChild(option);
    });
}

// Carregar metas
async function carregarMetas() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/metas/listar.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            metas = data.data;
            renderizarTabelaMetas();
        } else {
            throw new Error(data.message || 'Erro ao carregar metas');
        }
    } catch (error) {
        console.error('Erro ao carregar metas:', error);
        mostrarNotificacao('Erro ao carregar metas', 'error');
    }
}

// Renderizar tabela de metas
function renderizarTabelaMetas() {
    if (!elementos.tabelaMetas) return;
    
    const tbody = elementos.tabelaMetas.querySelector('tbody');
    if (!tbody) return;
    
    if (metas.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center py-4">
                    <div class="empty-state">
                        <i class="fas fa-bullseye"></i>
                        <h5>Nenhuma meta encontrada</h5>
                        <p>Clique em "Nova Meta" para começar a configurar metas</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = metas.map(meta => `
        <tr>
            <td>
                <span class="badge ${meta.tipo_meta === 'global' ? 'bg-success' : 'bg-primary'}">
                    ${meta.tipo_meta === 'global' ? 'Global' : 'Individual'}
                </span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    ${meta.tipo_meta === 'global' ? 
                        `<div class="fw-semibold text-success">Meta Global</div>` :
                        `<div class="avatar-sm me-2">
                            <img src="${meta.foto_vendedor || 'assets/img/default-avatar.png'}" 
                                 alt="${meta.nome_vendedor}" 
                                 class="rounded-circle"
                                 onerror="this.src='assets/img/default-avatar.png'">
                        </div>
                        <div>
                            <div class="fw-semibold">${meta.nome_vendedor}</div>
                            <small class="text-muted">${meta.email_vendedor || ''}</small>
                        </div>`
                    }
                </div>
            </td>
            <td>
                <span class="badge bg-secondary">${formatarPeriodo(meta.periodo)}</span>
            </td>
            <td>
                <span class="fw-semibold">${meta.meta_vendas}</span>
                <small class="text-muted d-block">vendas</small>
            </td>
            <td>
                <span class="fw-semibold">${formatCurrency(meta.meta_receita)}</span>
            </td>
            <td>
                <span class="fw-semibold">${meta.tempo_medio_estoque || 'N/A'}</span>
                <small class="text-muted d-block">${meta.tempo_medio_estoque ? 'dias' : ''}</small>
            </td>
            <td>
                <span class="status-badge status-ativo">Ativo</span>
            </td>
            <td>
                <small class="text-muted">${formatarData(meta.criado_em)}</small>
            </td>
            <td>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-action btn-view" 
                            onclick="visualizarMeta(${meta.id})" 
                            title="Visualizar">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-action btn-edit" 
                            onclick="editarMeta(${meta.id})" 
                            title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-action btn-delete" 
                            onclick="excluirMeta(${meta.id})" 
                            title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Abrir modal para nova meta
function abrirModalNovaMeta() {
    modoEdicao = false;
    metaAtual = null;
    
    if (elementos.modalMetaLabel) {
        elementos.modalMetaLabel.textContent = 'Nova Meta';
    }
    
    limparFormulario();
    
    const modal = new bootstrap.Modal(elementos.modalMeta);
    modal.show();
}

// Editar meta
function editarMeta(id) {
    const meta = metas.find(m => m.id === id);
    if (!meta) {
        mostrarNotificacao('Meta não encontrada', 'error');
        return;
    }
    
    modoEdicao = true;
    metaAtual = meta;
    
    if (elementos.modalMetaLabel) {
        elementos.modalMetaLabel.textContent = 'Editar Meta';
    }
    
    preencherFormulario(meta);
    
    const modal = new bootstrap.Modal(elementos.modalMeta);
    modal.show();
}

// Visualizar meta
function visualizarMeta(id) {
    const meta = metas.find(m => m.id === id);
    if (!meta) {
        mostrarNotificacao('Meta não encontrada', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Detalhes da Meta',
        html: `
            <div class="text-start">
                <p><strong>Vendedor:</strong> ${meta.nome_vendedor}</p>
                <p><strong>Período:</strong> ${formatarPeriodo(meta.periodo)}</p>
                <p><strong>Meta de Vendas:</strong> ${meta.meta_vendas} vendas</p>
                <p><strong>Meta de Receita:</strong> ${formatCurrency(meta.meta_receita)}</p>
                <p><strong>Tempo Médio:</strong> ${meta.tempo_medio} dias</p>
                <p><strong>Criado em:</strong> ${formatarData(meta.criado_em)}</p>
            </div>
        `,
        icon: 'info',
        confirmButtonText: 'Fechar'
    });
}

// Excluir meta
function excluirMeta(id) {
    const meta = metas.find(m => m.id === id);
    if (!meta) {
        mostrarNotificacao('Meta não encontrada', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Confirmar Exclusão',
        text: `Tem certeza que deseja excluir a meta do vendedor ${meta.nome_vendedor}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            executarExclusao(id);
        }
    });
}

// Executar exclusão
async function executarExclusao(id) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/metas/excluir.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            mostrarNotificacao('Meta excluída com sucesso', 'success');
            await carregarMetas();
            await carregarEstatisticas();
        } else {
            throw new Error(data.message || 'Erro ao excluir meta');
        }
    } catch (error) {
        console.error('Erro ao excluir meta:', error);
        mostrarNotificacao('Erro ao excluir meta', 'error');
    }
}

// Salvar meta
async function salvarMeta() {
    if (!validarFormulario()) {
        return;
    }
    
    const dados = coletarDadosFormulario();
    
    try {
        const url = modoEdicao 
            ? 'https://mygestorexample.codesky.com.br/back/boss/metas/editar.php'
            : 'https://mygestorexample.codesky.com.br/back/boss/metas/adicionar.php';
        
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(dados)
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            mostrarNotificacao(
                modoEdicao ? 'Meta atualizada com sucesso' : 'Meta criada com sucesso', 
                'success'
            );
            
            const modal = bootstrap.Modal.getInstance(elementos.modalMeta);
            modal.hide();
            
            await carregarMetas();
            await carregarEstatisticas();
        } else {
            throw new Error(data.message || 'Erro ao salvar meta');
        }
    } catch (error) {
        console.error('Erro ao salvar meta:', error);
        mostrarNotificacao('Erro ao salvar meta', 'error');
    }
}

// Validar formulário
function validarFormulario() {
    // Validar campos obrigatórios básicos
    const campos = ['periodo', 'metaVendas', 'metaReceita'];
    
    for (const campo of campos) {
        const elemento = elementos[campo];
        if (!elemento || !elemento.value.trim()) {
            mostrarNotificacao(`Campo ${campo} é obrigatório`, 'error');
            elemento?.focus();
            return false;
        }
    }
    
    // Validar tipo de meta se selecionado
    if (elementos.tipoMeta.value) {
        if (!['global', 'individual'].includes(elementos.tipoMeta.value)) {
            mostrarNotificacao('Tipo de meta inválido', 'error');
            elementos.tipoMeta.focus();
            return false;
        }
        
        // Validar vendedor apenas se for meta individual
        if (elementos.tipoMeta.value === 'individual') {
            if (!elementos.vendedor.value) {
                mostrarNotificacao('Vendedor é obrigatório para metas individuais', 'error');
                elementos.vendedor.focus();
                return false;
            }
        }
    }
    
    if (parseInt(elementos.metaVendas.value) <= 0) {
        mostrarNotificacao('Meta de vendas deve ser maior que zero', 'error');
        elementos.metaVendas.focus();
        return false;
    }
    
    if (parseFloat(elementos.metaReceita.value) < 0) {
        mostrarNotificacao('Meta de receita não pode ser negativa', 'error');
        elementos.metaReceita.focus();
        return false;
    }
    
    // Validar tempo médio de estoque se fornecido
    if (elementos.tempoMedioEstoque.value && parseInt(elementos.tempoMedioEstoque.value) <= 0) {
        mostrarNotificacao('Tempo médio de estoque deve ser maior que zero', 'error');
        elementos.tempoMedioEstoque.focus();
        return false;
    }
    
    return true;
}

// Coletar dados do formulário
function coletarDadosFormulario() {
    const dados = {
        periodo: elementos.periodo.value,
        meta_vendas: parseInt(elementos.metaVendas.value),
        meta_receita: parseFloat(elementos.metaReceita.value)
    };
    
    // Adicionar tipo_meta se selecionado
    if (elementos.tipoMeta.value) {
        dados.tipo_meta = elementos.tipoMeta.value;
    }
    
    // Adicionar id_vendedor apenas se for meta individual
    if (elementos.tipoMeta.value === 'individual') {
        dados.id_vendedor = parseInt(elementos.vendedor.value);
    }
    
    // Adicionar tempo_medio_estoque se fornecido
    if (elementos.tempoMedioEstoque.value) {
        dados.tempo_medio_estoque = parseInt(elementos.tempoMedioEstoque.value);
    }
    
    if (modoEdicao && metaAtual) {
        dados.id = metaAtual.id;
    }
    
    return dados;
}

// Preencher formulário
function preencherFormulario(meta) {
    if (elementos.tipoMeta) elementos.tipoMeta.value = meta.tipo_meta;
    if (elementos.vendedor) elementos.vendedor.value = meta.id_vendedor;
    if (elementos.periodo) elementos.periodo.value = meta.periodo;
    if (elementos.metaVendas) elementos.metaVendas.value = meta.meta_vendas;
    if (elementos.metaReceita) elementos.metaReceita.value = meta.meta_receita;
    if (elementos.tempoMedioEstoque) elementos.tempoMedioEstoque.value = meta.tempo_medio_estoque;
    
    // Toggle campo vendedor baseado no tipo de meta
    toggleVendedorField();
}

// Limpar formulário
function limparFormulario() {
    if (elementos.tipoMeta) elementos.tipoMeta.value = '';
    if (elementos.vendedor) elementos.vendedor.value = '';
    if (elementos.periodo) elementos.periodo.value = '';
    if (elementos.metaVendas) elementos.metaVendas.value = '';
    if (elementos.metaReceita) elementos.metaReceita.value = '';
    if (elementos.tempoMedioEstoque) elementos.tempoMedioEstoque.value = '';
    
    // Esconder campo vendedor
    if (elementos.vendedorRow) {
        elementos.vendedorRow.style.display = 'none';
    }
}

// Exportar metas
function exportarMetas() {
    if (metas.length === 0) {
        mostrarNotificacao('Não há metas para exportar', 'warning');
        return;
    }
    
    const csvContent = gerarCSV();
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    
    if (link.download !== undefined) {
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `metas_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

// Gerar CSV
function gerarCSV() {
    const headers = ['Vendedor', 'Período', 'Meta de Vendas', 'Meta de Receita', 'Tempo Médio', 'Criado em'];
    const rows = metas.map(meta => [
        meta.nome_vendedor,
        formatarPeriodo(meta.periodo),
        meta.meta_vendas,
        formatCurrency(meta.meta_receita),
        meta.tempo_medio,
        formatarData(meta.criado_em)
    ]);
    
    return [headers, ...rows]
        .map(row => row.map(cell => `"${cell}"`).join(','))
        .join('\n');
}

// Toggle filtros
function toggleFiltros() {
    // Implementar filtros se necessário
    mostrarNotificacao('Funcionalidade de filtros em desenvolvimento', 'info');
}

// Confirmar ação
function confirmarAcao() {
    // Implementar conforme necessário
}

// Funções utilitárias
function formatarPeriodo(periodo) {
    const periodos = {
        'diario': 'Diário',
        'semanal': 'Semanal',
        'mensal': 'Mensal',
        'trimestral': 'Trimestral',
        'semestral': 'Semestral',
        'anual': 'Anual'
    };
    
    return periodos[periodo] || periodo;
}

function formatarData(data) {
    if (!data) return '';
    
    const date = new Date(data);
    return date.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(value);
}

function mostrarNotificacao(mensagem, tipo = 'info') {
    Swal.fire({
        text: mensagem,
        icon: tipo,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
}

// Funções de tema e sidebar
function toggleTheme() {
    document.body.classList.toggle('dark-theme');
    const icon = document.querySelector('#themeToggle i');
    if (icon) {
        icon.classList.toggle('fa-moon');
        icon.classList.toggle('fa-sun');
    }
}

function toggleSidebar(sidebar, content) {
    sidebar.classList.toggle('collapsed');
    content.classList.toggle('expanded');
}

function logout() {
    Swal.fire({
        title: 'Sair do Sistema',
        text: 'Tem certeza que deseja sair?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sim, sair',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '../logout.php';
        }
    });
}

// Toggle campo vendedor baseado no tipo de meta
function toggleVendedorField() {
    const tipoMeta = elementos.tipoMeta.value;
    const vendedorRow = elementos.vendedorRow;
    const vendedorSelect = elementos.vendedor;
    
    if (tipoMeta === 'individual') {
        vendedorRow.style.display = 'block';
        vendedorSelect.required = true;
    } else {
        vendedorRow.style.display = 'none';
        vendedorSelect.required = false;
        vendedorSelect.value = '';
    }
}

// Atualizar banco de dados
async function atualizarBancoDados() {
    try {
        const result = await Swal.fire({
            title: 'Atualizar Banco de Dados?',
            text: 'Isso irá adicionar as novas colunas necessárias para o sistema de metas funcionar corretamente.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sim, atualizar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6b7280'
        });
        
        if (result.isConfirmed) {
            // Mostrar loading
            Swal.fire({
                title: 'Atualizando banco de dados...',
                text: 'Por favor, aguarde...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/metas/update_database.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Banco de dados atualizado!',
                    text: data.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Recarregar a página para aplicar as mudanças
                    window.location.reload();
                });
            } else {
                throw new Error(data.message || 'Erro ao atualizar banco de dados');
            }
        }
    } catch (error) {
        console.error('Erro ao atualizar banco de dados:', error);
        Swal.fire({
            icon: 'error',
            title: 'Erro ao atualizar banco de dados',
            text: error.message
        });
    }
}
