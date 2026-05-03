

// Classe principal para gerenciar vendas
class VendasManagerPro {
    constructor() {
        this.vendasRecentes = [];
        this.config = {
            refreshInterval: 30000, // 30 segundos
            maxRetries: 3,
            retryDelay: 1000
        };
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeTooltips();
        this.setupRefreshInterval();
    }

    setupEventListeners() {
        // Event listeners serão configurados aqui
    }

    async carregarVendasRecentes() {
        try {
            this.toggleLoading(true);
            const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/vendas_recentes.php');
            const json = await response.json();

            if (json.status === 'success') {
                const tbody = document.querySelector('#tabelaVendas tbody');
                if (tbody) {
                    tbody.innerHTML = '';

                    json.dados.forEach((venda, i) => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-2 me-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; ">
                                        <span>${venda.cliente_nome.split(' ').map(n => n[0]).join('').substring(0, 2)}</span>
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-medium">${venda.cliente_nome}</p>
                                        <small class="text-muted">${venda.cliente_email}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                ${venda.marca} ${venda.modelo}<br>
                                <small>${venda.combustivel}</small>
                            </td>
                            <td>R$ ${parseFloat(venda.valor_venda).toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="vendasManagerPro.mostrarDetalhesVenda(${i})">
                                    Detalhes
                                </button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });

                    this.vendasRecentes = json.dados;
                    this.updateDashboardStats();
                    this.preloadImages();
                }
            }
        } catch (e) {
            console.error('Erro ao buscar vendas recentes:', e);
            this.showError('Erro ao carregar vendas recentes');
        } finally {
            this.toggleLoading(false);
        }
    }
renderizarTabelaVendas(filtro = '') {
    const tbody = document.querySelector('#tabelaVendas tbody');
    if (!tbody) return;

    tbody.innerHTML = '';

    const vendasFiltradas = this.vendasRecentes.filter(venda =>
        venda.cliente_nome.toLowerCase().includes(filtro.toLowerCase())
    );

    vendasFiltradas.forEach((venda, i) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="ps-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle p-2 me-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <span>${venda.cliente_nome.split(' ').map(n => n[0]).join('').substring(0, 2)}</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-medium">${venda.cliente_nome}</p>
                        <small class="text-muted">${venda.cliente_email}</small>
                    </div>
                </div>
            </td>
            <td>
                ${venda.marca} ${venda.modelo}<br>
                <small>${venda.combustivel}</small>
            </td>
            <td>R$ ${parseFloat(venda.valor_venda).toFixed(2)}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="vendasManagerPro.mostrarDetalhesVenda(${i})">
                    Detalhes
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

    mostrarDetalhesVenda(index) {
        const venda = this.vendasRecentes[index];
        if (!venda) return;

        const valorVenda = parseFloat(venda.valor_venda) || 0;
        const valorCompra = parseFloat(venda.valor_compra) || 0;
        const lucro = valorVenda - valorCompra;
        const margemLucro = valorCompra > 0 ? ((lucro / valorCompra) * 100) : 0;

        const content = `
            <div class="modal-vendas-pro">
                <!-- Header Premium -->
                <div class="modal-header-premium">
                    <div class="header-left">
                        <div class="veiculo-header">
                            <h3 class="veiculo-title">${venda.marca} ${venda.modelo}</h3>
                            <div class="veiculo-meta">
                                ${venda.ano ? `<span class="ano">${venda.ano}</span>` : ''}
                                <span class="categoria">${venda.categoria || 'Veículo'}</span>
                                <span class="data-venda">Vendido em ${this.formatarDataCompleta(venda.data_venda)}</span>
                            </div>
                        </div>
                    </div>
                    <div class="header-right">
                        <div class="financeiro-header">
                            <div class="valor-principal">${this.formatarMoeda(valorVenda)}</div>
                            <div class="lucro-header ${lucro >= 0 ? 'positivo' : 'negativo'}">
                                <span class="lucro-valor">${lucro >= 0 ? '+' : ''}${this.formatarMoeda(lucro)}</span>
                                <span class="margem-valor">${margemLucro.toFixed(1)}% margem</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Análise Financeira -->
                <div class="analise-financeira">
                    <div class="analise-card">
                        <div class="analise-item">
                            <div class="analise-label">Valor de Compra</div>
                            <div class="analise-valor compra">${this.formatarMoeda(valorCompra)}</div>
                        </div>
                        <div class="analise-separator">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="analise-item">
                            <div class="analise-label">Valor de Venda</div>
                            <div class="analise-valor venda">${this.formatarMoeda(valorVenda)}</div>
                        </div>
                        <div class="analise-separator">
                            <i class="fas fa-equals"></i>
                        </div>
                        <div class="analise-item">
                            <div class="analise-label">Lucro ${lucro >= 0 ? 'Obtido' : 'Prejuízo'}</div>
                            <div class="analise-valor lucro ${lucro >= 0 ? 'positivo' : 'negativo'}">
                                ${lucro >= 0 ? '+' : ''}${this.formatarMoeda(lucro)}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Conteúdo Principal -->
                <div class="modal-body-premium">
                    <div class="info-grid">
                        <!-- Veículo -->
                        <div class="info-section">
                            <div class="section-header">
                                <i class="fas fa-car"></i>
                                <h4>Informações do Veículo</h4>
                            </div>
                            <div class="section-content">
                                ${venda.veiculo_foto ? `
                                    <div class="veiculo-foto">
                                        <img src="${venda.veiculo_foto}" alt="Veículo" class="vehicle-image">
                                    </div>
                                ` : ''}
                                <div class="info-list">
                                    <div class="info-row">
                                        <span class="info-label">Placa</span>
                                        <span class="info-value">${venda.placa || 'N/A'}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Quilometragem</span>
                                        <span class="info-value">${venda.km ? this.formatarKm(venda.km) : 'N/A'}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Combustível</span>
                                        <span class="info-value">${venda.combustivel}</span>
                                    </div>
                                    ${venda.comentario ? `
                                        <div class="info-row full-width">
                                            <span class="info-label">Observações</span>
                                            <span class="info-value">${venda.comentario}</span>
                                        </div>
                                    ` : ''}
                                </div>
                            </div>
                        </div>

                        <!-- Cliente -->
                        <div class="info-section">
                            <div class="section-header">
                                <i class="fas fa-user"></i>
                                <h4>Cliente</h4>
                            </div>
                            <div class="section-content">
                                <div class="cliente-profile">
                                    <div class="cliente-avatar">${this.getIniciais(venda.cliente_nome)}</div>
                                    <div class="cliente-info">
                                        <h5>${venda.cliente_nome}</h5>
                                        <p>${venda.cliente_email}</p>
                                    </div>
                                </div>
                                <div class="info-list">
                                    <div class="info-row">
                                        <span class="info-label">Telefone</span>
                                        <span class="info-value">${venda.cliente_telefone || 'N/A'}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">CPF</span>
                                        <span class="info-value">${venda.cliente_cpf || 'N/A'}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">RG</span>
                                        <span class="info-value">${venda.cliente_rg || 'N/A'}</span>
                                    </div>
                                    ${this.gerarInfoEndereco(venda)}
                                </div>
                            </div>
                        </div>

                        <!-- Vendedor -->
                        <div class="info-section">
                            <div class="section-header">
                                <i class="fas fa-user-tie"></i>
                                <h4>Vendedor</h4>
                            </div>
                            <div class="section-content">
                                <div class="vendedor-profile">
                                    ${venda.vendedor_foto ? `
                                        <img src="${venda.vendedor_foto}" alt="Vendedor" class="vendedor-avatar">
                                    ` : `
                                        <div class="vendedor-avatar-placeholder">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    `}
                                    <div class="vendedor-info">
                                        <h5>${venda.vendedor_nome}</h5>
                                        <p>${venda.vendedor_telefone || 'N/A'}</p>
                                        ${venda.data_contratacao ? `
                                            <small>Contratado em ${this.formatarData(venda.data_contratacao)}</small>
                                        ` : ''}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pagamento -->
                        <div class="info-section">
                            <div class="section-header">
                                <i class="fas fa-credit-card"></i>
                                <h4>Pagamento</h4>
                            </div>
                            <div class="section-content">
                                ${this.gerarInfoPagamento(venda)}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        this.showModal(content);
    }

    /**
     * Gera informações de endereço
     */
    gerarInfoEndereco(venda) {
        if (!venda.rua) return '';
        
        return `
            <div class="info-row address-row">
                <span class="info-label">Endereço</span>
                <span class="info-value">
                    ${venda.rua}, ${venda.bairro}<br>
                    ${venda.cidade}/${venda.uf} - ${venda.cep}
                    ${venda.referencia ? `<br><small>Ref: ${venda.referencia}</small>` : ''}
                </span>
            </div>
            ${venda.como_conheceu ? `
                <div class="info-row">
                    <span class="info-label">Como conheceu</span>
                    <span class="info-value">${venda.como_conheceu}</span>
                </div>
            ` : ''}
        `;
    }

    /**
     * Gera informações de pagamento
     */
    gerarInfoPagamento(venda) {
        const tipoPagamento = venda.tipo_pagamento || 'Dinheiro/Pix';
        
        let html = `
            <div class="pagamento-tipo">
                <div class="tipo-badge ${tipoPagamento.toLowerCase().replace('/', '-')}">${tipoPagamento}</div>
            </div>
        `;

        if (tipoPagamento === 'Cartão' && venda.cartao_valor_total) {
            html += `
                <div class="pagamento-detalhes">
                    <div class="pagamento-info">
                        <span class="pagamento-label">Valor Total</span>
                        <span class="pagamento-valor">${this.formatarMoeda(venda.cartao_valor_total)}</span>
                    </div>
                    <div class="pagamento-info">
                        <span class="pagamento-label">Parcelamento</span>
                        <span class="pagamento-valor">${venda.cartao_quantidade_vezes}x de ${this.formatarMoeda(venda.cartao_valor_parcelas)}</span>
                    </div>
                </div>
            `;
        }

        if (tipoPagamento === 'Financiamento' && venda.financiamento_valor_total) {
            html += `
                <div class="pagamento-detalhes">
                    <div class="pagamento-info">
                        <span class="pagamento-label">Valor Total</span>
                        <span class="pagamento-valor">${this.formatarMoeda(venda.financiamento_valor_total)}</span>
                    </div>
                    <div class="pagamento-info">
                        <span class="pagamento-label">Parcelamento</span>
                        <span class="pagamento-valor">${venda.financiamento_quantidade_vezes}x de ${this.formatarMoeda(venda.financiamento_valor_parcelas)}</span>
                    </div>
                </div>
            `;
        }

        return html;
    }

    /**
     * Atualiza estatísticas do dashboard
     */
    updateDashboardStats() {
        const stats = this.calculateStats();
        const statsContainer = document.getElementById('vendas-stats');
        
        if (statsContainer) {
            statsContainer.innerHTML = `
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">${stats.totalVendas}</div>
                        <div class="stat-label">Vendas</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">${this.formatarMoeda(stats.totalLucro)}</div>
                        <div class="stat-label">Lucro Total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">${stats.margemMedia.toFixed(1)}%</div>
                        <div class="stat-label">Margem Média</div>
                    </div>
                </div>
            `;
        }
    }

    /**
     * Calcula estatísticas das vendas
     */
    calculateStats() {
        const totalVendas = this.vendasRecentes.length;
        let totalLucro = 0;
        let totalMargens = 0;
        
        this.vendasRecentes.forEach(venda => {
            const valorVenda = parseFloat(venda.valor_venda) || 0;
            const valorCompra = parseFloat(venda.valor_compra) || 0;
            const lucro = valorVenda - valorCompra;
            const margem = valorCompra > 0 ? ((lucro / valorCompra) * 100) : 0;
            
            totalLucro += lucro;
            totalMargens += margem;
        });

        return {
            totalVendas,
            totalLucro,
            margemMedia: totalVendas > 0 ? totalMargens / totalVendas : 0
        };
    }

    /**
     * Utilitários melhorados
     */
    getIniciais(nome) {
        return nome.split(' ')
            .map(n => n[0])
            .join('')
            .substring(0, 2)
            .toUpperCase();
    }

    formatarMoeda(valor) {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(parseFloat(valor) || 0);
    }

    formatarData(data) {
        return new Date(data).toLocaleDateString('pt-BR');
    }

    formatarDataCompleta(data) {
        return new Date(data).toLocaleDateString('pt-BR', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    formatarKm(km) {
        return new Intl.NumberFormat('pt-BR').format(km) + ' km';
    }

    /**
     * Controles de UI
     */
    toggleLoading(show) {
        const loading = document.getElementById('vendas-loading');
        const tabela = document.getElementById('tabelaVendas');
        
        if (loading) loading.style.display = show ? 'block' : 'none';
        if (tabela) tabela.style.opacity = show ? '0.5' : '1';
    }

    showModal(content) {
        const modalContent = document.getElementById('modalVendaContent');
        const modal = document.getElementById('vendaDetalheModal');
        
        if (modalContent) {
            modalContent.innerHTML = content;
            modalContent.scrollTop = 0;
        }
        
        if (modal && typeof bootstrap !== 'undefined') {
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();
        }
    }

    showError(message) {
        console.error(message);
        // Implementar toast ou notification
    }

    showSuccessMessage(message) {

        // Implementar toast ou notification
    }

    clearErrors() {
        // Limpar mensagens de erro
    }

    initializeTooltips() {
        // Inicializar tooltips do Bootstrap
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        }
    }

    setupRefreshInterval() {
        setInterval(() => {
            this.carregarVendasRecentes();
        }, this.config.refreshInterval);
    }

    /**
     * Melhorias de performance
     */
    preloadImages() {
        this.vendasRecentes.forEach(venda => {
            if (venda.veiculo_foto) {
                const img = new Image();
                img.src = venda.veiculo_foto;
            }
            if (venda.vendedor_foto) {
                const img = new Image();
                img.src = venda.vendedor_foto;
            }
        });
    }

    /**
     * Métodos de filtro e busca
     */
    filtrarVendas(filtro) {
        const vendasFiltradas = this.vendasRecentes.filter(venda => {
            const searchTerm = filtro.toLowerCase();
            return venda.cliente_nome.toLowerCase().includes(searchTerm) ||
                   venda.marca.toLowerCase().includes(searchTerm) ||
                   venda.modelo.toLowerCase().includes(searchTerm) ||
                   venda.vendedor_nome.toLowerCase().includes(searchTerm);
        });
        
        this.renderizarVendasFiltradas(vendasFiltradas);
    }

    renderizarVendasFiltradas(vendas) {
        const tbody = document.querySelector('#tabelaVendas tbody');
        if (!tbody) return;
        
        tbody.style.opacity = '0';
        
        setTimeout(() => {
            tbody.innerHTML = '';
            
            vendas.forEach((venda, index) => {
                const tr = this.criarLinhaVenda(venda, index);
                tbody.appendChild(tr);
            });
            
            tbody.style.opacity = '1';
        }, 150);
    }

    criarLinhaVenda(venda, index) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="ps-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle p-2 me-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; ">
                        <span>${venda.cliente_nome.split(' ').map(n => n[0]).join('').substring(0, 2)}</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-medium">${venda.cliente_nome}</p>
                        <small class="text-muted">${venda.cliente_email}</small>
                    </div>
                </div>
            </td>
            <td>
                ${venda.marca} ${venda.modelo}<br>
                <small>${venda.combustivel}</small>
            </td>
            <td>R$ ${parseFloat(venda.valor_venda).toFixed(2)}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="vendasManagerPro.mostrarDetalhesVenda(${index})">
                    Detalhes
                </button>
            </td>
        `;
        return tr;
    }

    /**
     * Funções auxiliares para melhor performance
     */
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    throttle(func, limit) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
}
const fab = document.createElement('div');
fab.className = 'position-fixed bottom-0 end-0 p-3';
fab.style.zIndex = '1000';
fab.innerHTML = `
    <button class="btn btn-primary rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
        <i class="fas fa-plus"></i>
    </button>
`;

document.body.appendChild(fab);

// Função para carregar tarefas
function carregarTarefas() {
    const container = document.getElementById('tarefas-container');
    
    fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/tarefas.php')
        .then(res => res.json())
        .then(tarefas => {
            container.innerHTML = ''; // limpa container

            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0); // zera hora para comparação

            tarefas.forEach((tarefa, index) => {
                const [ano, mes, dia] = tarefa.data.split('-').map(Number);
                const dataTarefa = new Date(ano, mes - 1, dia);
                dataTarefa.setHours(0, 0, 0, 0);

                const diffDias = Math.floor((dataTarefa - hoje) / (1000 * 60 * 60 * 24));

                let badgeTexto = '';
                if (tarefa.status === 'concluido') {
                    badgeTexto = 'Concluído';
                } else if (diffDias === 0) {
                    badgeTexto = 'Hoje';
                } else if (diffDias === 1) {
                    badgeTexto = 'Amanhã';
                } else if (diffDias > 1 && diffDias <= 7) {
                    badgeTexto = 'Esta semana';
                } else {
                    badgeTexto = dataTarefa.toLocaleDateString('pt-BR');
                }

                const checked = tarefa.status === 'concluido' ? 'checked' : '';
                const labelClass = tarefa.status === 'concluido' ? 'text-decoration-line-through' : '';
                const badgeCor = tarefa.status === 'concluido'
                    ? 'bg-success'
                    : (diffDias === 0 ? 'bg-danger' : 'bg-warning');

                const tarefaHTML = `
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="task${tarefa.id}" ${checked} data-id="${tarefa.id}">
                        </div>
                        <label class="form-check-label ms-2 ${labelClass}" for="task${tarefa.id}">${tarefa.nome_tarefa}</label>
                        <span class="badge ${badgeCor} ms-auto">${badgeTexto}</span>
                    </div>
                `;
                container.innerHTML += tarefaHTML;
            });

            // Adiciona eventos aos checkboxes
            document.querySelectorAll('.form-check-input').forEach(checkbox => {
                checkbox.addEventListener('change', (e) => {
                    const id = e.target.dataset.id;
                    const concluido = e.target.checked;
                    const checkboxElement = e.target;

                    if (concluido) {
                        Swal.fire({
                            title: 'Confirmar conclusão?',
                            text: 'Deseja marcar esta tarefa como concluída?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Sim, concluir',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/atualizar_tarefas.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ id, status: 'concluido' })
                                }).then(() => {
                                    Swal.fire('Tarefa concluída!', '', 'success');
                                    carregarTarefas();
                                });
                            } else {
                                checkboxElement.checked = false;
                            }
                        });
                    } else {
                        fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/atualizar_tarefas.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id, status: 'pendente' })
                        }).then(() => carregarTarefas());
                    }
                });
            });
        });
}

// FAB click event
fab.querySelector('button').addEventListener('click', function () {
    const actionMenu = document.createElement('div');
    actionMenu.className = 'position-fixed bottom-0 end-0 p-3';
    actionMenu.style.zIndex = '1001';
    actionMenu.innerHTML = `
        <div class="card shadow-sm" style="width: 200px;">
            <div class="list-group list-group-flush">
                <button class="list-group-item list-group-item-action d-flex align-items-center" id="btnNovaTarefa">
                    <i class="fas fa-tasks me-2 text-success"></i>
                    Nova Tarefa
                </button>
                <button class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-calendar-plus me-2 text-warning"></i>
                    Novo Evento
                </button>
                <button class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-chart-line me-2 text-info"></i>
                    Novo Relatório
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(actionMenu);

    function closeMenu(e) {
        const isFabButton = fab.contains(e.target);
        const isInsideMenu = actionMenu.contains(e.target);

        if (!isInsideMenu && !isFabButton) {
            if (document.body.contains(actionMenu)) {
                document.body.removeChild(actionMenu);
            }
            document.removeEventListener('click', closeMenu);
        }
    }

    document.addEventListener('click', closeMenu);

    // Modal ao clicar em "Nova Tarefa"
    setTimeout(() => {
        const btnNovaTarefa = document.getElementById('btnNovaTarefa');
        if (btnNovaTarefa) {
            btnNovaTarefa.addEventListener('click', () => {
                const modal = new bootstrap.Modal(document.getElementById('modalNovaTarefa'));
                modal.show();

                if (document.body.contains(actionMenu)) {
                    document.body.removeChild(actionMenu);
                }
                document.removeEventListener('click', closeMenu);
            });
        }
    }, 50);
});
fab.querySelector('button').addEventListener('click', function () {
    const actionMenu = document.createElement('div');
    actionMenu.className = 'position-fixed bottom-0 end-0 p-3';
    actionMenu.style.zIndex = '1001';
    actionMenu.innerHTML = `
        <div class="card shadow-sm" style="width: 200px;">
            <div class="list-group list-group-flush">
                <button class="list-group-item list-group-item-action d-flex align-items-center" id="btnNovaTarefa">
                    <i class="fas fa-tasks me-2 text-success"></i>
                    Nova Tarefa
                </button>
                <button class="list-group-item list-group-item-action d-flex align-items-center" id="btnNovoEvento">
                    <i class="fas fa-calendar-plus me-2 text-warning"></i>
                    Novo Evento
                </button>
                <button class="list-group-item list-group-item-action d-flex align-items-center">
                    <i class="fas fa-chart-line me-2 text-info"></i>
                    Novo Relatório
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(actionMenu);

    document.getElementById('btnNovoEvento').addEventListener('click', () => {
        const modal = new bootstrap.Modal(document.getElementById('modalNovoEvento'));
        modal.show();
    });

    function closeMenu(e) {
        const isFabButton = fab.contains(e.target);
        const isInsideMenu = actionMenu.contains(e.target);

        if (!isInsideMenu && !isFabButton) {
            if (document.body.contains(actionMenu)) {
                document.body.removeChild(actionMenu);
            }
            document.removeEventListener('click', closeMenu);
        }
    }

    document.addEventListener('click', closeMenu);
});

// Formulário de novo evento - CORREÇÃO
document.getElementById('formNovoEvento').addEventListener('submit', function (e) {
    e.preventDefault(); // Previne o comportamento padrão do formulário

    const form = e.target;
    const dados = {
        nome_evento: form.nome_evento.value,
        data: form.data.value,
        descricao: form.descricao.value
    };

    // Mostrar loading
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adicionando...';
    submitBtn.disabled = true;

    fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/adicionar_evento.php', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(dados)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(resp => {
        if (resp.status === 'sucesso') {
            // Sucesso - não recarregar a página
            Swal.fire({
                title: 'Sucesso!',
                text: resp.mensagem,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });

            // Fecha o modal e limpa o formulário
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalNovoEvento'));
            if (modal) {
                modal.hide();
            }
            form.reset();

            // Recarrega apenas os eventos do calendário (não a página inteira)
            setTimeout(() => {
                if (typeof carregarEventosCalendario === 'function') {
                    carregarEventosCalendario();
                }
            }, 500);
        } else {
            throw new Error(resp.mensagem || 'Erro desconhecido');
        }
    })
    .catch(error => {
        console.error('Erro ao adicionar evento:', error);
        Swal.fire({
            title: 'Erro',
            text: error.message || 'Não foi possível adicionar o evento.',
            icon: 'error'
        });
    })
    .finally(() => {
        // Restaurar botão
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Formulário de nova tarefa - CORREÇÃO
document.getElementById('formNovaTarefa').addEventListener('submit', function (e) {
    e.preventDefault(); // Previne o comportamento padrão do formulário

    const form = e.target;
    const nome = document.getElementById('nomeTarefa').value;
    const data = document.getElementById('dataTarefa').value;

    // Mostrar loading
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adicionando...';
    submitBtn.disabled = true;

    fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/adicionar_tarefa.php', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ 
            nome_tarefa: nome, 
            data: data 
        })
    })
    .then(async response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const text = await response.text();
        
        if (!text) {
            throw new Error('Resposta vazia do servidor');
        }
        
        try {
            const data = JSON.parse(text);
            return data;
        } catch (e) {
            console.error('Erro ao parsear JSON:', e, text);
            throw new Error('Resposta inválida do servidor: ' + text);
        }
    })
    .then(data => {
        if (data.sucesso) {
            // Sucesso - não recarregar a página
            Swal.fire({
                title: 'Sucesso!',
                text: 'Tarefa adicionada com sucesso!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });

            // Fecha o modal e limpa o formulário
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalNovaTarefa'));
            if (modal) {
                modal.hide();
            }
            form.reset();

            // Recarrega apenas as tarefas (não a página inteira)
            setTimeout(() => {
                if (typeof carregarTarefas === 'function') {
                    carregarTarefas();
                }
            }, 500);
        } else {
            throw new Error(data.erro || 'Não foi possível adicionar a tarefa');
        }
    })
    .catch(err => {
        console.error('Erro ao adicionar tarefa:', err);
        Swal.fire({
            title: 'Erro',
            text: err.message,
            icon: 'error'
        });
    })
    .finally(() => {
        // Restaurar botão
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Carrega as tarefas quando o DOM estiver pronto
document.addEventListener("DOMContentLoaded", () => {
    carregarTarefas();
});
// Performance optimization - lazy load non-critical elements

// Instância global
const vendasManagerPro = new VendasManagerPro();


// Funcionalidades adicionais
document.addEventListener('DOMContentLoaded', function() {
    // Carregar vendas recentes ao inicializar
    if (typeof vendasManagerPro !== 'undefined') {
        vendasManagerPro.carregarVendasRecentes();
    }
    
    // Configurar busca em tempo real
    const searchInput = document.getElementById('searchVendas');
    if (searchInput) {
        const debouncedSearch = vendasManagerPro.debounce((value) => {
            vendasManagerPro.filtrarVendas(value);
        }, 300);
        
        searchInput.addEventListener('input', (e) => {
            debouncedSearch(e.target.value);
        });
    }
    
    // Configurar filtros de período
   
    
    // Configurar exportação de dados
    const btnExportar = document.getElementById('exportarVendas');
    if (btnExportar) {
        btnExportar.addEventListener('click', () => {
            vendasManagerPro.exportarDados();
        });
    }
    
    // Configurar impressão
    const btnImprimir = document.getElementById('imprimirVendas');
    if (btnImprimir) {
        btnImprimir.addEventListener('click', () => {
            vendasManagerPro.imprimirRelatorio();
        });
    }
    
    // Configurar atualização automática
    const toggleAutoRefresh = document.getElementById('toggleAutoRefresh');
    if (toggleAutoRefresh) {
        toggleAutoRefresh.addEventListener('change', function() {
            vendasManagerPro.toggleAutoRefresh(this.checked);
        });
    }
});

// Extensões da classe VendasManagerPro
VendasManagerPro.prototype.filtrarPorPeriodo = function(periodo) {
    const agora = new Date();
    let dataInicio;
    
    switch (periodo) {
        case 'hoje':
            dataInicio = new Date(agora.getFullYear(), agora.getMonth(), agora.getDate());
            break;
        case '7dias':
            dataInicio = new Date(agora.getTime() - (7 * 24 * 60 * 60 * 1000));
            break;
        case '30dias':
            dataInicio = new Date(agora.getTime() - (30 * 24 * 60 * 60 * 1000));
            break;
        case 'mes':
            dataInicio = new Date(agora.getFullYear(), agora.getMonth(), 1);
            break;
        case 'ano':
            dataInicio = new Date(agora.getFullYear(), 0, 1);
            break;
        default:
            dataInicio = new Date(0);
    }
    
    const vendasFiltradas = this.vendasRecentes.filter(venda => {
        const dataVenda = new Date(venda.data_venda);
        return dataVenda >= dataInicio;
    });
    
    this.renderizarVendasFiltradas(vendasFiltradas);
    this.updateDashboardStats(vendasFiltradas);
};

VendasManagerPro.prototype.exportarDados = function() {
    const dados = this.vendasRecentes.map(venda => ({
        'Data': this.formatarData(venda.data_venda),
        'Cliente': venda.cliente_nome,
        'Veículo': `${venda.marca} ${venda.modelo}`,
        'Valor de Venda': parseFloat(venda.valor_venda),
        'Valor de Compra': parseFloat(venda.valor_compra),
        'Lucro': parseFloat(venda.valor_venda) - parseFloat(venda.valor_compra),
        'Vendedor': venda.vendedor_nome,
        'Tipo de Pagamento': venda.tipo_pagamento || 'Dinheiro/Pix'
    }));
    
    const csv = this.convertToCSV(dados);
    this.downloadCSV(csv, 'vendas_recentes.csv');
};

VendasManagerPro.prototype.convertToCSV = function(data) {
    const headers = Object.keys(data[0]);
    const csvContent = [
        headers.join(','),
        ...data.map(row => headers.map(header => {
            const value = row[header];
            return typeof value === 'string' ? `"${value}"` : value;
        }).join(','))
    ].join('\n');
    
    return csvContent;
};

VendasManagerPro.prototype.downloadCSV = function(csv, filename) {
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

VendasManagerPro.prototype.imprimirRelatorio = function() {
    const conteudo = this.gerarRelatorioImpressao();
    const janela = window.open('', '_blank');
    
    janela.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Relatório de Vendas</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .stats { display: flex; justify-content: space-around; margin-bottom: 30px; }
                .stat { text-align: center; }
                .stat-value { font-size: 2em; font-weight: bold; }
                .stat-label { color: #666; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            ${conteudo}
        </body>
        </html>
    `);
    
    janela.document.close();
    janela.print();
};

VendasManagerPro.prototype.gerarRelatorioImpressao = function() {
    const stats = this.calculateStats();
    
    return `
        <div class="header">
            <h1>Relatório de Vendas</h1>
            <p>Gerado em: ${new Date().toLocaleDateString('pt-BR')}</p>
        </div>
        
        <div class="stats">
            <div class="stat">
                <div class="stat-value">${stats.totalVendas}</div>
                <div class="stat-label">Total de Vendas</div>
            </div>
            <div class="stat">
                <div class="stat-value">${this.formatarMoeda(stats.totalLucro)}</div>
                <div class="stat-label">Lucro Total</div>
            </div>
            <div class="stat">
                <div class="stat-value">${stats.margemMedia.toFixed(1)}%</div>
                <div class="stat-label">Margem Média</div>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>Veículo</th>
                    <th>Valor de Venda</th>
                    <th>Lucro</th>
                    <th>Vendedor</th>
                </tr>
            </thead>
            <tbody>
                ${this.vendasRecentes.map(venda => `
                    <tr>
                        <td>${this.formatarData(venda.data_venda)}</td>
                        <td>${venda.cliente_nome}</td>
                        <td>${venda.marca} ${venda.modelo}</td>
                        <td>${this.formatarMoeda(venda.valor_venda)}</td>
                        <td>${this.formatarMoeda(parseFloat(venda.valor_venda) - parseFloat(venda.valor_compra))}</td>
                        <td>${venda.vendedor_nome}</td>
                    </tr>
                `).join('')}
            </tbody>
        </table>
    `;
};

VendasManagerPro.prototype.toggleAutoRefresh = function(enabled) {
    if (enabled) {
        this.autoRefreshInterval = setInterval(() => {
            this.carregarVendasRecentes();
        }, this.config.refreshInterval);
    } else {
        if (this.autoRefreshInterval) {
            clearInterval(this.autoRefreshInterval);
            this.autoRefreshInterval = null;
        }
    }
};

// Funcionalidades de notificação
VendasManagerPro.prototype.showNotification = function(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
};

// 🔹 Funcões de navegação do calendário
let dataAtualCalendario = new Date();

function navegarSemana(direcao) {
  dataAtualCalendario.setDate(dataAtualCalendario.getDate() + (direcao * 7));
  const filtroAtual = document.querySelector('[data-filter].active')?.getAttribute('data-filter') || 'week';
  carregarEventosCalendario(filtroAtual);
}

function irParaHoje() {
  dataAtualCalendario = new Date();
  const filtroAtual = document.querySelector('[data-filter].active')?.getAttribute('data-filter') || 'week';
  carregarEventosCalendario(filtroAtual);
}

async function carregarEventosCalendario(filtro = "week") {
  try {
    const container = document.getElementById("calendario-eventos");
    if (!container) return;

    const response = await fetch(`https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/eventos.php?filtro=${filtro}`);
    const json = await response.json();

    if (json.status !== "success") throw new Error("Erro na resposta");

    const eventos = json.dados;

    const hoje = new Date();
    const dataBase = dataAtualCalendario || hoje;
    const primeiraData = new Date(dataBase);

    if (filtro === "week") {
      const diaSemana = dataBase.getDay();
      const distanciaSegunda = (diaSemana + 6) % 7;
      primeiraData.setDate(dataBase.getDate() - distanciaSegunda);
    } else {
      primeiraData.setDate(dataBase.getDate() - 6);
    }

    const opcoesMes = [
      "Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho",
      "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"
    ];

    const ultimoDia = new Date(primeiraData);
    ultimoDia.setDate(primeiraData.getDate() + 6);

    const diaInicio = primeiraData.getDate();
    const mesInicio = opcoesMes[primeiraData.getMonth()];
    const diaFim = ultimoDia.getDate();
    const mesFim = opcoesMes[ultimoDia.getMonth()];
    const anoFim = ultimoDia.getFullYear();

    const tituloTexto =
      mesInicio === mesFim
        ? `${diaInicio} a ${diaFim} de ${mesFim} de ${anoFim}`
        : `${diaInicio} de ${mesInicio} a ${diaFim} de ${mesFim} de ${anoFim}`;

    const tituloMesAno = `
      <div class="calendar-header-modern mb-4">
        <div class="d-flex align-items-center justify-content-between">
          <div class="calendar-title-section">
            <h4 class="mb-1 fw-bold">Calendário de Eventos</h4>
            <div class="calendar-period d-flex align-items-center">
              <i class="fas fa-calendar-alt me-2 text-primary"></i>
              <span class="period-text">${tituloTexto}</span>
            </div>
          </div>
          <div class="calendar-actions">
            <button class="btn btn-outline-primary btn-sm me-2" onclick="navegarSemana(-1)">
              <i class="fas fa-chevron-left"></i>
            </button>
            <button class="btn btn-outline-primary btn-sm me-2" onclick="navegarSemana(1)">
              <i class="fas fa-chevron-right"></i>
            </button>
            <button class="btn btn-primary btn-sm" onclick="irParaHoje()">
              <i class="fas fa-home me-1"></i>Hoje
            </button>
          </div>
        </div>
      </div>
    `;

    const diasSemana = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'];

    const header = `
      <div class="calendar-days-header row g-1 mb-3">
        ${diasSemana.map(dia =>
          `<div class="col">
            <div class="text-center py-2 fw-bold text-uppercase small ${['Sábado', 'Domingo'].includes(dia) ? 'text-muted' : 'text-light'}">
              ${dia}
            </div>
          </div>`
        ).join('')}
      </div>
    `;

    const diasComEventos = new Array(7).fill('<div class="col"></div>');

    for (let i = 0; i < 7; i++) {
      const diaAtual = new Date(primeiraData);
      diaAtual.setDate(primeiraData.getDate() + i);

      const diaNumero = diaAtual.getDate();
      const dataFormatada = diaAtual.toISOString().split('T')[0];
      const eventosDoDia = eventos.filter(ev => ev.data === dataFormatada);

      const isToday = diaAtual.toDateString() === hoje.toDateString();
      const isWeekend = diaAtual.getDay() === 0 || diaAtual.getDay() === 6;

         let eventosHTML = '';
eventosDoDia.forEach((ev, index) => {
  if (index < 3) {
    const cor = ev.cor || 'primary';
    eventosHTML += `
      <div class="event-item mb-1 bg-${cor} bg-opacity-25 border border-${cor} border-opacity-50 rounded-2 px-2 py-1 small position-relative"
           style="font-size: 0.75rem; line-height: 1.2; cursor: pointer; transition: all 0.2s ease; color: inherit;"
           onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)'"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'"
           title="${ev.hora} - ${ev.nome_evento}">
        <div class="d-flex align-items-center">
          <span class="me-1 fw-bold" style="font-size: 0.7rem;">${ev.hora}</span>
          <span class="text-truncate">${ev.nome_evento}</span>
        </div>
      </div>`;
  }
});

      if (eventosDoDia.length > 3) {
        eventosHTML += `
          <div class="more-events text-center small text-muted mt-1" 
               style="font-size: 0.7rem; cursor: pointer;"
               title="Clique para ver todos os eventos">
            +${eventosDoDia.length - 3} mais
          </div>`;
      }

      const blocoDia = `
        <div class="col">
          <div class="calendar-day-container h-100 p-2 rounded-3 position-relative" 
               style="
                  border: 1px solid ${isToday ? '#0d6efd' : '#444'};
                  min-height: 120px;
                  transition: all 0.2s ease;
                  ${isToday ? 'box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);' : ''}
               "
               data-date="${dataFormatada}">

            <div class="day-number-container text-center mb-2">
              <div class="day-number rounded-circle d-inline-flex align-items-center justify-content-center fw-bold
                          ${isToday ? 'bg-primary text-white' : isWeekend ? 'text-muted' : 'text-light'}" 
                   style="width: 32px; height: 32px; font-size: 0.9rem;">
                ${diaNumero}
              </div>
              ${isToday ? '<div class="small text-primary fw-bold" style="font-size: 0.65rem;">HOJE</div>' : ''}
            </div>

            <div class="events-container">
              ${eventosHTML}
            </div>

            ${eventosDoDia.length === 0 ? 
              `<div class="no-events text-center text-muted small" style="font-size: 0.7rem; opacity: 0.6;">
                Nenhum evento
              </div>` : ''}
          </div>
        </div>
      `;

      const indiceSemana = (diaAtual.getDay() + 6) % 7;
      diasComEventos[indiceSemana] = blocoDia;
    }

    const grid = `<div class="calendar-grid row g-1">${diasComEventos.join('')}</div>`;
    container.innerHTML = tituloMesAno + header + grid;

    document.querySelectorAll('.calendar-day-container').forEach(dayContainer => {
      dayContainer.addEventListener('click', function () {
        const date = this.getAttribute('data-date');
        const eventosParaData = eventos.filter(ev => ev.data === date);

        if (eventosParaData.length > 0) {
  
        }
      });
    });

  } catch (e) {
    console.error("Erro ao carregar eventos:", e);
    const container = document.getElementById("calendario-eventos");
    if (container) {
      container.innerHTML = `
        <div class="alert alert-danger text-center" role="alert">
          <i class="fas fa-exclamation-triangle me-2"></i>
          Erro ao carregar o calendário. Tente novamente.
        </div>
      `;
    }
  }
}


// 🔹 Filtros do dropdown (mantido igual)
document.querySelectorAll('[data-filter]').forEach(item => {
  item.addEventListener('click', function (e) {
    e.preventDefault();

    document.querySelectorAll('[data-filter]').forEach(el => el.classList.remove('active'));
    this.classList.add('active');

    const filtro = this.getAttribute('data-filter');
    document.getElementById('calendarFilterDropdown').textContent = this.textContent;
    carregarEventosCalendario(filtro);
  });
});

// 🔹 Inicializa com "week" por padrão após DOM pronto
document.addEventListener("DOMContentLoaded", () => {
  dataAtualCalendario = new Date(); // Inicializa com a data atual
  carregarEventosCalendario("week");
});



document.addEventListener("DOMContentLoaded", () => {
    // 1. First, check if the main container exists
    const container = document.getElementById('tarefas-container');
    if (!container) {
        console.error('Task container not found');
        return;
    }

    // 2. Find the parent card using a more specific selector
    const card = container.closest('.card');
    if (!card) {
        console.error('Parent card not found');
        return;
    }

    // 3. Find or create the card header
    let cardHeader = card.querySelector('.card-header');
    if (!cardHeader) {
        // If it doesn't exist, create a header
        cardHeader = document.createElement('div');
        cardHeader.className = 'card-header bg-transparent border-0 d-flex justify-content-between align-items-center';
        cardHeader.innerHTML = `
            <h6 class="mb-0">Tarefas</h6>
        `;
        card.insertBefore(cardHeader, container);
    }

    // 4. Find or create the toggle button
    let toggleButton = cardHeader.querySelector('.toggle-tarefas');
    if (!toggleButton) {
        toggleButton = document.createElement('button');
        toggleButton.className = 'btn btn-sm btn-primary toggle-tarefas';
        toggleButton.type = 'button';
        toggleButton.innerHTML = '<i class="fas fa-plus"></i>';
        cardHeader.appendChild(toggleButton);
    }

    // 5. Create the action buttons container
    const botoesContainer = document.createElement('div');
    botoesContainer.className = 'dropdown-buttons d-flex flex-wrap gap-3 justify-content-end px-3 pb-2';
    botoesContainer.style.cssText = `
        max-height: 0;
        transition: max-height 0.4s ease, opacity 0.4s ease;
        overflow: hidden;
        opacity: 0;
        
        border-radius: 0 0 0.375rem 0.375rem;
    `;
    botoesContainer.innerHTML = `
        <button id="btn-excluir-todas" type="button" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-trash"></i> <span>Excluir todas</span>
        </button>
        <button id="btn-excluir-uma" type="button" class="btn btn-outline-warning btn-sm d-flex align-items-center gap-2">
            <i class="bi bi-x-circle"></i> <span>Excluir por nome</span>
        </button>
    `;

    // 6. Insert buttons after the header
    cardHeader.insertAdjacentElement('afterend', botoesContainer);

    // 7. Configure the toggle
    toggleButton.addEventListener('click', () => {
        const isOpen = parseFloat(botoesContainer.style.maxHeight) > 0;

        if (isOpen) {
            botoesContainer.style.maxHeight = '0';
            botoesContainer.style.opacity = '0';
            toggleButton.innerHTML = '<i class="fas fa-plus"></i>';
        } else {
            botoesContainer.style.maxHeight = botoesContainer.scrollHeight + 'px';
            botoesContainer.style.opacity = '1';
            toggleButton.innerHTML = '<i class="fas fa-minus"></i>';
        }
    });

    // Load tasks function
    function carregarTarefas() {
        fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/tarefas.php')
            .then(res => res.json())
            .then(tarefas => {
                if (!container) return;
                
                container.innerHTML = '';
                const hoje = new Date();
                hoje.setHours(0, 0, 0, 0);

                tarefas.forEach(tarefa => {
                    const [ano, mes, dia] = tarefa.data.split('-').map(Number);
                    const dataTarefa = new Date(ano, mes - 1, dia);
                    dataTarefa.setHours(0, 0, 0, 0);
                    const diffDias = Math.floor((dataTarefa - hoje) / (1000 * 60 * 60 * 24));

                    let badgeTexto = '';
                    if (tarefa.status === 'concluido') badgeTexto = 'Concluído';
                    else if (diffDias === 0) badgeTexto = 'Hoje';
                    else if (diffDias === 1) badgeTexto = 'Amanhã';
                    else if (diffDias > 1 && diffDias <= 7) badgeTexto = 'Esta semana';
                    else badgeTexto = dataTarefa.toLocaleDateString('pt-BR');

                    const checked = tarefa.status === 'concluido' ? 'checked' : '';
                    const labelClass = tarefa.status === 'concluido' ? 'text-decoration-line-through text-muted' : '';
                    const badgeCor = tarefa.status === 'concluido'
                        ? 'bg-success'
                        : (diffDias === 0 ? 'bg-danger' : 'bg-warning');

                    container.innerHTML += `
                        <div class="d-flex align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="task${tarefa.id}" ${checked} data-id="${tarefa.id}">
                            </div>
                            <label class="form-check-label ms-2 ${labelClass}" for="task${tarefa.id}">${tarefa.nome_tarefa}</label>
                            <span class="badge ${badgeCor} ms-auto">${badgeTexto}</span>
                        </div>
                    `;
                });

                // Add event listeners to checkboxes
                document.querySelectorAll('.form-check-input').forEach(checkbox => {
                    checkbox.addEventListener('change', (e) => {
                        const id = e.target.dataset.id;
                        const concluido = e.target.checked;

                        if (concluido) {
                            Swal.fire({
                                title: 'Confirmar conclusão?',
                                text: 'Deseja marcar esta tarefa como concluída?',
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonText: 'Sim, concluir',
                                cancelButtonText: 'Cancelar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/atualizar_tarefas.php', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json' },
                                        body: JSON.stringify({ id, status: 'concluido' })
                                    }).then(() => {
                                        Swal.fire('Tarefa concluída!', '', 'success');
                                        carregarTarefas();
                                    });
                                } else {
                                    e.target.checked = false;
                                }
                            });
                        } else {
                            fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/atualizar_tarefas.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ id, status: 'pendente' })
                            }).then(() => carregarTarefas());
                        }
                    });
                });
            });
    }

    // Delete all tasks
    document.getElementById('btn-excluir-todas').addEventListener('click', () => {
        Swal.fire({
            title: 'Tem certeza?',
            text: "Todas as tarefas serão apagadas!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir tudo',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#dc3545'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/excluir_tarefas.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ excluir_todas: true })
                }).then(res => res.json())
                  .then(() => {
                    Swal.fire('Todas as tarefas foram excluídas!', '', 'success');
                    carregarTarefas();
                  });
            }
        });
    });

    // Delete task by name
    document.getElementById('btn-excluir-uma').addEventListener('click', async () => {
        const { value: nome } = await Swal.fire({
            title: 'Excluir tarefa por nome',
            input: 'text',
            inputLabel: 'Digite o nome exato da tarefa',
            inputPlaceholder: 'ex: Reunião com cliente',
            showCancelButton: true,
            inputValidator: (value) => {
                if (!value) return 'Digite o nome da tarefa!';
            }
        });

        if (nome) {
            fetch('https://mygestorexample.codesky.com.br/back/boss/dashboard_principal/excluir_tarefas.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ nome_tarefa: nome })
            }).then(res => res.json())
              .then(() => {
                Swal.fire('Tarefa excluída com sucesso!', '', 'success');
                carregarTarefas();
              });
        }
    });

    // Initialize
    carregarTarefas();
});
