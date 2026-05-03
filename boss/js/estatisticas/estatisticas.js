let inventoryGroup = 'marca';
let currentPeriod = '30dias'; // Variável global para o período atual
let periodoAtual = '30dias'; // Variável global para o período atual (usada em outras funções)
let mostrarTodosClientes = false; // Variável global para controle de clientes
let estoqueCategoriaRequestId = 0; // Variável global para controle de requisições de estoque

document.addEventListener("DOMContentLoaded", function () {
    // Elementos da UI
    const periodOptions = document.querySelectorAll("#periodOptions .dropdown-item");
    const dropdownButton = document.querySelector("#periodDropdown");
    const loadingIndicator = document.getElementById('loading-indicator');
    
    // Instâncias dos gráficos
    let salesTrendChart, segmentChart, brandChart, inventoryTimeChart;
    let currentPeriod = '30dias';
    
    // Mapeamento de períodos para textos exibidos
    const periodTexts = {
        'hoje': '<i class="fas fa-calendar-day me-1"></i> Hoje',
        '7dias': '<i class="fas fa-calendar-week me-1"></i> Últimos 7 dias',
        '30dias': '<i class="fas fa-calendar-alt me-1"></i> Últimos 30 dias',
        'ano': '<i class="fas fa-calendar me-1"></i> Este ano'
    };

    // Função para mostrar/ocultar loading
    function setLoading(isLoading) {
        if (loadingIndicator) {
            loadingIndicator.style.display = isLoading ? 'block' : 'none';
        }
    }
    
    // Função para formatar valores monetários
    function formatCurrency(value) {
        return new Intl.NumberFormat('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        }).format(value);
    }
    
    // Função para mostrar notificações
    function mostrarNotificacao(mensagem, tipo = 'info') {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: tipo === 'error' ? 'Erro' : tipo === 'success' ? 'Sucesso' : 'Informação',
                text: mensagem,
                icon: tipo,
                timer: tipo === 'error' ? null : 3000,
                timerProgressBar: tipo !== 'error'
            });
        } else {
            // Fallback para alert simples se SweetAlert não estiver disponível
            alert(mensagem);
        }
    }
    
    // Função para atualizar os cards
    function atualizarKPIs(data) {
        try {
            // Receita Total
            const receitaEl = document.querySelector(".kpi-receita .metric-value");
            const receitaProgress = document.querySelector(".kpi-receita .progress-bar");
            const receitaMeta = document.querySelector(".kpi-receita .kpi-meta");
            const receitaTrend = document.querySelector(".kpi-receita .metric-trend");
            
            if (receitaEl) receitaEl.textContent = `R$ ${data.receita_total || 0}`;
            if (receitaProgress) receitaProgress.style.width = (data.receita_percentual || 0) + '%';
            if (receitaMeta) receitaMeta.textContent = `Meta: R$ ${data.meta_receita || 0}`;
            if (receitaTrend) receitaTrend.innerHTML = trendHTML(data.variacao_receita || 0);

            // Vendas
            const vendasEl = document.querySelector(".kpi-vendas .metric-value");
            const vendasProgress = document.querySelector(".kpi-vendas .progress-bar");
            const vendasMeta = document.querySelector(".kpi-vendas .kpi-meta");
            const vendasTrend = document.querySelector(".kpi-vendas .metric-trend");
            
            if (vendasEl) vendasEl.textContent = data.vendas_finalizadas || 0;
            if (vendasProgress) vendasProgress.style.width = (data.vendas_percentual || 0) + '%';
            if (vendasMeta) vendasMeta.textContent = `Meta mensal: ${data.meta_vendas || 0}`;
            if (vendasTrend) vendasTrend.innerHTML = trendHTML(data.variacao_vendas || 0);

            // Leads
            const leadsEl = document.querySelector(".kpi-leads .metric-value");
            const leadsProgress = document.querySelector(".kpi-leads .progress-bar");
            const leadsMeta = document.querySelector(".kpi-leads .kpi-meta");
            const leadsTrend = document.querySelector(".kpi-leads .metric-trend");
            
            if (leadsEl) leadsEl.textContent = data.leads_qualificados || 0;
            if (leadsProgress) leadsProgress.style.width = (data.leads_percentual || 0) + '%';
            if (leadsMeta) leadsMeta.textContent = `Conversão: ${data.taxa_conversao || 0}%`;
            if (leadsTrend) leadsTrend.innerHTML = trendHTML(data.variacao_leads || 0);

            // Ticket Médio
            const ticketEl = document.querySelector(".kpi-ticket .metric-value");
            const ticketProgress = document.querySelector(".kpi-ticket .progress-bar");
            const ticketMeta = document.querySelector(".kpi-ticket .kpi-meta");
            const ticketTrend = document.querySelector(".kpi-ticket .metric-trend");
            
            if (ticketEl) ticketEl.textContent = `R$ ${data.ticket_medio || 0}`;
            if (ticketProgress) ticketProgress.style.width = (data.ticket_percentual || 0) + '%';
            if (ticketMeta) ticketMeta.textContent = `Ano anterior: R$ ${data.ticket_anterior || 0}`;
            if (ticketTrend) ticketTrend.innerHTML = trendHTML(data.variacao_ticket || 0);

            // Tempo Médio de Venda
            const tempoEl = document.querySelector(".kpi-tempo .metric-value");
            const tempoProgress = document.querySelector(".kpi-tempo .progress-bar");
            const tempoMeta = document.querySelector(".kpi-tempo .kpi-meta");
            const tempoTrend = document.querySelector(".kpi-tempo .metric-trend");
            
            if (tempoEl) tempoEl.innerHTML = `${data.tempo_medio || 0} <small class="fs-6">dias</small>`;
            if (tempoProgress) tempoProgress.style.width = (data.tempo_percentual || 0) + '%';
            if (tempoMeta) tempoMeta.textContent = `Meta: ≤ ${data.meta_tempo || 0} dias`;
            if (tempoTrend) tempoTrend.innerHTML = trendHTML(data.variacao_tempo || 0, 'dias');

            // Margem Bruta
            const margemEl = document.querySelector(".kpi-margem .metric-value");
            const margemProgress = document.querySelector(".kpi-margem .progress-bar");
            const margemMeta = document.querySelector(".kpi-margem .kpi-meta");
            const margemTrend = document.querySelector(".kpi-margem .metric-trend");
            
            if (margemEl) margemEl.innerHTML = `${data.margem_bruta || 0}<small class="fs-6">%</small>`;
            if (margemProgress) margemProgress.style.width = (data.margem_percentual || 0) + '%';
            if (margemMeta) margemMeta.textContent = `Setor: ${data.margem_setor || 0}%`;
            if (margemTrend) margemTrend.innerHTML = trendHTML(data.variacao_margem || 0, '%');
        } catch (error) {
            console.error('Erro ao atualizar KPIs:', error);
        }
    }

    function trendHTML(valor, sufixo = '') {
        try {
            const valorNum = parseFloat(valor) || 0;
            const positivo = valorNum >= 0;
            const classe = positivo ? 'trend-up' : 'trend-down';
            const icone = positivo ? 'fa-arrow-up' : 'fa-arrow-down';
            const sinal = positivo ? '+' : '';
            return `<i class="fas ${icone} me-1"></i>${sinal}${valorNum}${sufixo}`;
        } catch (error) {
            console.error('Erro ao gerar trend HTML:', error);
            return `<i class="fas fa-minus me-1"></i>0${sufixo}`;
        }
    }

    // Função para buscar dados dos cards
    async function fetchCardsData(period) {
        try {
            const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/estatisticas/get_cards.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ periodo: period })
            });

            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status} - ${response.statusText}`);
            }

            const data = await response.json();
            
            if (!data.success && data.erro) {
                throw new Error(data.erro);
            }

            return data;
        } catch (error) {
            console.error("Erro ao carregar dados dos cards:", error);
            throw error;
        }
    }



    // Função para buscar dados dos gráficos
    async function fetchChartsData(period) {
        try {
            const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/estatisticas/get_dashboard_charts.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ periodo: period, inventory_group: inventoryGroup })
            });
            
            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status} - ${response.statusText}`);
            }
            
            const data = await response.json();
            
            if (!data.success && data.erro) {
                throw new Error(data.erro);
            }

            return data;
        } catch (error) {
            console.error('Erro ao carregar dados dos gráficos:', error);
            throw error;
        }
    }
    
    // Função para atualizar os gráficos
    function updateSalesTrendChart(chartData) {
        try {
            const canvas = document.getElementById('salesTrendChart');
            if (!canvas) {
                console.warn('Canvas de tendência de vendas não encontrado');
                return;
            }
            
            const ctx = canvas.getContext('2d');
            const isMonthly = currentPeriod === 'ano';
            const receitaLabel = isMonthly ? 'Receita (Milhares R$)' : 'Receita (R$)';
        
        if (salesTrendChart) {
            salesTrendChart.data.labels = chartData.trend_labels || [];
            salesTrendChart.data.datasets[0].data = chartData.trend_vendas || [];
            salesTrendChart.data.datasets[1].data = chartData.trend_receita || [];
            if (salesTrendChart.options.scales.y1) {
                salesTrendChart.options.scales.y1.title.text = receitaLabel;
            }
            salesTrendChart.update();
        } else {
            salesTrendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.trend_labels || [],
                    datasets: [
                        {
                            label: 'Vendas',
                            data: chartData.trend_vendas || [],
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        },
                        {
                            label: 'Receita',
                            data: chartData.trend_receita || [],
                            borderColor: '#06b6d4',
                            backgroundColor: 'rgba(6, 182, 212, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label === 'Receita') {
                                        return `${label}: ${formatCurrency(context.raw)}`;
                                    }
                                    return `${label}: ${context.raw}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Quantidade de Vendas'
                            }
                        },
                        y1: {
                            position: 'right',
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: receitaLabel
                            },
                            grid: {
                                drawOnChartArea: false
                            },
                            ticks: {
                                callback: function(value) {
                                    return isMonthly ? `${value/1000}k` : formatCurrency(value);
                                }
                            }
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erro ao atualizar gráfico de tendência de vendas:', error);
    }
    }
    
    function updateSegmentChart(chartData) {
        try {
            const canvas = document.getElementById('segmentChart');
            if (!canvas) {
                console.warn('Canvas de segmento não encontrado');
                return;
            }
            
            const ctx = canvas.getContext('2d');
            
            if (segmentChart) {
                segmentChart.data.labels = chartData.segment_labels || [];
                segmentChart.data.datasets[0].data = chartData.segment_data || [];
                segmentChart.update();
            } else {
            segmentChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: chartData.segment_labels || [],
                    datasets: [{
                        data: chartData.segment_data || [],
                        backgroundColor: [
                            '#3b82f6',
                            '#10b981',
                            '#06b6d4',
                            '#f59e0b',
                            '#ef4444'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const value = context.raw;
                                    const percentage = Math.round((value / total) * 100);
                                    return `${context.label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erro ao atualizar gráfico de segmento:', error);
    }
    }
    
    function updateBrandChart(chartData) {
        try {
            const canvas = document.getElementById('brandChart');
            if (!canvas) {
                console.warn('Canvas de marca não encontrado');
                return;
            }
            
            const ctx = canvas.getContext('2d');
            
            if (brandChart) {
                brandChart.data.labels = chartData.brand_labels || [];
                brandChart.data.datasets[0].data = chartData.brand_data || [];
                brandChart.update();
            } else {
            brandChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.brand_labels || [],
                    datasets: [{
                        label: 'Vendas por Marca',
                        data: chartData.brand_data || [],
                        backgroundColor: [
                            '#3b82f6',
                            '#10b981',
                            '#06b6d4',
                            '#f59e0b',
                            '#ef4444',
                            '#8b5cf6',
                            '#ec4899'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.raw}`;
                                }
                            }
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Erro ao atualizar gráfico de marca:', error);
    }
    }
    
 

    // Função principal para atualizar tudo
    async function updateAll(period) {
        setLoading(true);
        currentPeriod = period;
        periodoAtual = period; // Atualiza o período global
        
        try {
            // Atualiza o botão do dropdown
            if (dropdownButton) {
                dropdownButton.innerHTML = periodTexts[period] || periodTexts['30dias'];
            }
            
            // Remove classe active anterior e adiciona no novo
            periodOptions.forEach(opt => opt.classList.remove("active"));
            const activeOption = document.querySelector(`#periodOptions .dropdown-item[data-period="${period}"]`);
            if (activeOption) activeOption.classList.add("active");
            
            // Busca dados em paralelo
            const [cardsData, chartsData] = await Promise.all([
                fetchCardsData(period).catch(error => {
                    console.error('Erro ao buscar dados dos cards:', error);
                    return { success: false, error: error.message };
                }),
                fetchChartsData(period).catch(error => {
                    console.error('Erro ao buscar dados dos gráficos:', error);
                    return { success: false, error: error.message };
                })
            ]);
            
            // Atualiza a UI apenas se os dados foram carregados com sucesso
            if (cardsData && cardsData.success !== false) {
                atualizarKPIs(cardsData);
            }
            
            if (chartsData && chartsData.success !== false) {
                // Atualiza os gráficos
                updateSalesTrendChart(chartsData);
                updateSegmentChart(chartsData);
                updateBrandChart(chartsData);
            }
            
            // Atualiza o Top Vendedores conforme o período selecionado
            try {
                await loadTopVendedores(period);
            } catch (error) {
                console.error('Erro ao carregar top vendedores:', error);
            }
            
            // Atualiza o Estoque por Categoria conforme o período selecionado
            try {
                await loadEstoqueCategoria(period);
            } catch (error) {
                console.error('Erro ao carregar estoque por categoria:', error);
            }
            
            // Atualiza os Melhores Clientes conforme o período selecionado
            try {
                await carregarClientes(period, mostrarTodosClientes);
            } catch (error) {
                console.error('Erro ao carregar clientes:', error);
            }
        } catch (error) {
            console.error("Erro ao atualizar dashboard:", error);
            if (typeof mostrarNotificacao === 'function') {
                mostrarNotificacao(`Erro ao atualizar dashboard: ${error.message}`, 'error');
            } else {
                alert(`Erro ao atualizar dashboard: ${error.message}`);
            }
        } finally {
            setLoading(false);
        }
    }

    // Event listeners para os botões de período
    periodOptions.forEach(option => {
        option.addEventListener("click", async (e) => {
            e.preventDefault();
            const selectedPeriod = e.target.getAttribute("data-period");
            currentPeriod = selectedPeriod;
            await updateAll(selectedPeriod);
            
            // Atualizar comparativo geral
            const filtroColaborador = document.getElementById('filtroColaborador')?.value || null;
            carregarComparativoGeral(selectedPeriod, filtroColaborador);
        });
    });

    // Dropdown de agrupamento do tempo médio em estoque
    const inventoryGroupDropdown = document.getElementById('inventoryGroupDropdownMenu');
    const inventoryGroupButton = document.getElementById('inventoryGroupDropdownBtn');
    if (inventoryGroupDropdown && inventoryGroupButton) {
        inventoryGroupDropdown.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                // Atualiza o texto do botão
                inventoryGroupButton.textContent = item.textContent;
                // Atualiza o filtro
                if (item.textContent.includes('Segmento')) {
                    inventoryGroup = 'segmento';
                } else if (item.textContent.includes('Marca')) {
                    inventoryGroup = 'marca';
                } else if (item.textContent.includes('Modelo')) {
                    inventoryGroup = 'modelo';
                }
                // Atualiza o dashboard mantendo o período atual
                updateAll(currentPeriod);
            });
        });
    }

    // Inicializa com o período padrão
    updateAll(currentPeriod);
});
// Variável global para armazenar os dados dos vendedores
let topVendedoresData = [];

// Função para carregar os dados dos top vendedores
async function loadTopVendedores(periodo = '30dias') {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/estatisticas/performance_vendedor.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ periodo })
        });
        
        if (!response.ok) throw new Error('Erro ao carregar dados');
        
        const data = await response.json();
        topVendedoresData = data.vendedores || [];
        updateTopVendedoresUI();
        
    } catch (error) {
        console.error('Erro ao carregar top vendedores:', error);
        topVendedoresData = [];
        updateTopVendedoresUI();
    }
}

// Função para atualizar a interface com os dados dos vendedores
function updateTopVendedoresUI() {
    try {
        const container = document.querySelector('.performance-list');
        if (!container) {
            console.warn('Container de performance não encontrado');
            return;
        }
        
        container.innerHTML = '';

        if (!topVendedoresData || topVendedoresData.length === 0) {
            container.innerHTML = '<div class="text-muted p-3">Nenhum vendedor encontrado</div>';
            return;
        }

        // Ordena por total_vendas (decrescente) e pega no máximo 5
        const top5 = topVendedoresData
            .slice() // cópia para não alterar o original
            .sort((a, b) => (b.total_vendas || 0) - (a.total_vendas || 0))
            .slice(0, 5);

        top5.forEach(vendedor => {
            const item = document.createElement('div');
            item.className = 'performance-item';
            item.innerHTML = `
                <div>
                    <div class="performance-name">${vendedor.nome_vendedor || 'N/A'}</div>
                    <small class="text-muted">R$ ${(vendedor.valor_total || 0).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</small>
                </div>
                <div class="performance-value">${vendedor.total_vendas || 0} vendas</div>
            `;
            container.appendChild(item);
        });
    } catch (error) {
        console.error('Erro ao atualizar UI dos vendedores:', error);
    }
}

// Chamada inicial para carregar os dados
document.addEventListener('DOMContentLoaded', () => {
    loadTopVendedores();
    
    // Adicione um listener para o seu seletor de período, se existir
    const periodoSelector = document.querySelector('#periodo-selector');
    if (periodoSelector) {
        periodoSelector.addEventListener('change', (e) => {
            loadTopVendedores(e.target.value);
        });
    }
});

function loadEstoqueCategoria(periodo = '30dias') {
    try {
        const thisRequestId = ++estoqueCategoriaRequestId;
        fetch("https://mygestorexample.codesky.com.br/back/boss/estoque/veiculos_estoque.php", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ periodo })
        })
            .then(res => res.json())
            .then(res => {
                if (thisRequestId !== estoqueCategoriaRequestId) return;
                if (res.status === "success") {
                    const tbody = document.querySelector("#tabelaEstoque tbody");
                    if (!tbody) {
                        console.warn('Tabela de estoque não encontrada');
                        return;
                    }
                    
                    tbody.innerHTML = "";

                    const cores = ["primary", "success", "info", "warning", "danger"];
                    (res.data || []).forEach((item, index) => {
                        const cor = cores[index % cores.length];
                        const row = `
                            <tr>
                                <td>${item.categoria || 'N/A'}</td>
                                <td>${item.quantidade || 0}</td>
                                <td>${item.valor_total_formatado || 'R$ 0,00'}</td>
                                <td>
                                    <div class="progress progress-custom">
                                        <div class="progress-bar progress-bar-custom bg-${cor}" style="width: ${item.percentual || 0}%"></div>
                                    </div>
                                    <small>${item.percentual || 0}%</small>
                                </td>
                            </tr>
                        `;
                        tbody.insertAdjacentHTML("beforeend", row);
                    });
                } else {
                    console.error("Erro ao carregar estoque:", res.message);
                }
            })
            .catch(err => console.error("Erro ao carregar estoque:", err));
    } catch (error) {
        console.error('Erro na função loadEstoqueCategoria:', error);
    }
}

async function carregarClientes(periodo = '30dias', mostrarTodos = false) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/estatisticas/melhores_clientes.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ periodo, mostrar_todos: mostrarTodos })
        });

        const json = await response.json();
        if (json.status !== 'success') {
            console.error('Erro ao carregar clientes', json.message);
            return;
        }

        const tbody = document.querySelector('#tabelaClientes tbody');
        if (!tbody) {
            console.warn('Tabela de clientes não encontrada');
            return;
        }
        
        tbody.innerHTML = '';

        (json.data || []).forEach(cliente => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 40px; height: 40px; font-size: 14px; font-weight: 600;">
                             ${cliente.iniciais || 'N/A'}
                        </div>
                        <div>
                            <div class="fw-semibold">${cliente.nome || 'N/A'}</div>
                            <small class="text-muted">${cliente.email || 'N/A'}</small>
                        </div>
                    </div>
                </td>
                <td>${cliente.total_compras || 0}</td>
                <td class="fw-semibold">${cliente.valor_total_formatado || 'R$ 0,00'}</td>
                <td>${cliente.ultima_compra_formatada || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary btn-ver-detalhes" data-id="${cliente.id_cliente || 0}">
                        <i class="fas fa-eye"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);

            tr.querySelector('.btn-ver-detalhes').addEventListener('click', async () => {
                try {
                    const idCliente = cliente.id;

                    const el = document.getElementById('detalhesConteudo');
                    if (!el) {
                        console.warn('Elemento de detalhes não encontrado');
                        return;
                    }
                    
                    el.innerHTML = `
                        <div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 300px;">
                            <div class="loading-container mb-3">
                                <div class="loading-spinner"></div>
                            </div>
                            <div class="text-muted">Carregando informações do cliente...</div>
                        </div>
                    `;

                    const res = await fetch(`https://mygestorexample.codesky.com.br/back/boss/estatisticas/detalhes_clientes.php?id=${idCliente}`);
                    const json = await res.json();

            if (json.status !== 'success') {
                el.innerHTML = `
                    <div class="alert alert-danger d-flex align-items-center shadow-sm">
                        <i class="fas fa-exclamation-triangle me-3 fa-lg"></i>
                        <div>
                            <strong>Ops! Algo deu errado</strong><br>
                            <small>${json.message}</small>
                        </div>
                    </div>
                `;
                return;
            }

            const c = json.data.cliente;
            const v = json.data.veiculos;
            const vendas = json.data.vendas;
            const vendedor = json.data.vendedor;

            const formatarValor = (valor) => {
                let valorNumerico = parseFloat(valor.toString().replace(/[R$\s.]/g, '').replace(',', '.'));
                return valorNumerico.toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });
            };

            const totalCompras = vendas.reduce((acc, v) => {
                const val = parseFloat(v.valor.toString().replace(/[R$\s.]/g, '').replace(',', '.'));
                return acc + val;
            }, 0);

            const ticketMedio = vendas.length ? totalCompras / vendas.length : 0;

           el.innerHTML = `
                    <div class="container-fluid p-0">
                        <!-- Header com informações principais -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="client-header-card">
                                    <div class="client-avatar">
                                        ${c.nome.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()}
                                    </div>
                                    <div class="client-info">
                                        <h4 class="mb-1">${c.nome}</h4>
                                        <p class="text-muted mb-2">${c.email}</p>
                                        <div class="client-stats">
                                            <div class="stat-item">
                                                <i class="fas fa-shopping-cart"></i>
                                                <span>${vendas.length} compras</span>
                                            </div>
                                            <div class="stat-item">
                                                <i class="fas fa-car"></i>
                                                <span>${v.length} veículos</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informações do Cliente -->
                        <div class="card modern-card mb-4">
                            <div class="card-header">
                                <div class="header-icon bg-primary">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h6 class="mb-0">Informações Pessoais</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="info-group">
                                            <label><i class="fas fa-user me-2"></i>Nome Completo</label>
                                            <div class="info-value">${c.nome}</div>
                                        </div>
                                        <div class="info-group">
                                            <label><i class="fas fa-envelope me-2"></i>Email</label>
                                            <div class="info-value">${c.email}</div>
                                        </div>
                                        <div class="info-group">
                                            <label><i class="fas fa-phone me-2"></i>Telefone</label>
                                            <div class="info-value">${c.numero || 'Não informado'}</div>
                                        </div>
                                    </div>
                                    ${c.endereco ? `
                                        <div class="col-md-6">
                                            <div class="info-group">
                                                <label><i class="fas fa-map-marker-alt me-2"></i>Endereço</label>
                                                <div class="address-card">
                                                    <div class="address-line">${c.endereco.rua}, ${c.endereco.numero}</div>
                                                    <div class="address-line">${c.endereco.bairro}</div>
                                                    <div class="address-line">${c.endereco.cidade} - ${c.endereco.uf}</div>
                                                    <div class="address-line">CEP: ${c.endereco.cep}</div>
                                                </div>
                                            </div>
                                        </div>
                                    ` : ''}
                                </div>
                            </div>
                        </div>

                        <!-- Veículos -->
                        <div class="card modern-card mb-4">
                            <div class="card-header">
                                <div class="header-icon bg-success">
                                    <i class="fas fa-car"></i>
                                </div>
                                <h6 class="mb-0">Veículos Cadastrados</h6>
                                <div class="header-badge">${v.length}</div>
                            </div>
                            <div class="card-body">
                                ${v.length > 0 ? `
                                    <div class="vehicles-grid">
                                        ${v.map(veiculo => `
                                            <div class="vehicle-card">
                                                <div class="vehicle-image-container">
                                                    <img src="${veiculo.foto}" 
                                                         alt="Foto veículo" 
                                                         class="vehicle-image"
                                                         onclick="openImagePreview(this.src)"
                                                         onerror="this.src='https://mygestorexample.codesky.com.br/assets/img/default-vehicle.png'">
                                                    <div class="image-overlay">
                                                        <i class="fas fa-search-plus"></i>
                                                    </div>
                                                </div>
                                                <div class="vehicle-info">
                                                    <h6 class="vehicle-title">${veiculo.modelo}</h6>
                                                    <div class="vehicle-details">
                                                        <div class="detail-row">
                                                            <i class="fas fa-industry"></i>
                                                            <span>${veiculo.marca}</span>
                                                        </div>
                                                        <div class="detail-row">
                                                            <i class="fas fa-calendar"></i>
                                                            <span>${veiculo.ano}</span>
                                                        </div>
                                                        <div class="detail-row">
                                                            <i class="fas fa-palette"></i>
                                                            <span>${veiculo.cor}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                ` : `
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-car"></i>
                                        </div>
                                        <h6>Nenhum veículo cadastrado</h6>
                                        <p class="text-muted">Este cliente ainda não possui veículos registrados no sistema.</p>
                                    </div>
                                `}
                            </div>
                        </div>

                        <!-- Vendedor -->
                        <div class="card modern-card mb-4">
                            <div class="card-header">
                                <div class="header-icon bg-info">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h6 class="mb-0">Vendedor Responsável</h6>
                            </div>
                            <div class="card-body">
                                <div class="seller-card">
                                    <div class="seller-avatar">
                                        ${vendedor.nome.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()}
                                    </div>
                                    <div class="seller-info">
                                        <h6 class="seller-name">${vendedor.nome}</h6>
                                        <div class="seller-details">
                                            <div class="detail-item">
                                                <i class="fas fa-id-card"></i>
                                                <span>CPF: ${vendedor.cpf}</span>
                                            </div>
                                            <div class="detail-item">
                                                <i class="fas fa-phone"></i>
                                                <span>${vendedor.telefone}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Histórico de Compras -->
                        <div class="card modern-card">
                            <div class="card-header">
                                <div class="header-icon bg-warning">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <h6 class="mb-0">Histórico de Compras</h6>
                                <div class="header-badge">${vendas.length}</div>
                            </div>
                            <div class="card-body">
                                ${vendas.length > 0 ? `
                                    <!-- Resumo Estatístico -->
                                    <div class="stats-summary mb-4">
                                        <div class="stat-card-modern">
                                            <div class="stat-icon bg-primary">
                                                <i class="fas fa-shopping-bag"></i>
                                            </div>
                                            <div class="stat-info">
                                                <div class="stat-number">${vendas.length}</div>
                                                <div class="stat-label">Total de Compras</div>
                                            </div>
                                        </div>
                                        <div class="stat-card-modern">
                                            <div class="stat-icon bg-success">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                            <div class="stat-info">
                                                <div class="stat-number">
                                                    ${formatarValor(vendas.reduce((acc, v) => {
                                                        let valor = parseFloat(v.valor.toString().replace(/[R$\s.]/g, '').replace(',', '.'));
                                                        if (valor > 10000) valor = valor / 100;
                                                        return acc + valor;
                                                    }, 0))}
                                                </div>
                                                <div class="stat-label">Valor Total</div>
                                            </div>
                                        </div>
                                        <div class="stat-card-modern">
                                            <div class="stat-icon bg-info">
                                                <i class="fas fa-chart-line"></i>
                                            </div>
                                            <div class="stat-info">
                                                <div class="stat-number">
                                                    ${formatarValor(vendas.reduce((acc, v) => {
                                                        let valor = parseFloat(v.valor.toString().replace(/[R$\s.]/g, '').replace(',', '.'));
                                                        if (valor > 10000) valor = valor / 100;
                                                        return acc + valor;
                                                    }, 0) / vendas.length)}
                                                </div>
                                                <div class="stat-label">Ticket Médio</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Lista de Compras -->
                                    <div class="purchases-timeline">
                                        ${vendas.map((venda, index) => `
                                            <div class="purchase-item">
                                                <div class="purchase-number">${index + 1}</div>
                                                <div class="purchase-content">
                                                    <div class="purchase-header">
                                                        <div class="purchase-value">${(venda.valor)}</div>
                                                        <div class="purchase-date">
                                                            <i class="fas fa-calendar-alt me-1"></i>
                                                            ${venda.data}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `).join('')}
                                    </div>
                                ` : `
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <h6>Nenhuma compra registrada</h6>
                                        <p class="text-muted">Este cliente ainda não realizou nenhuma compra.</p>
                                    </div>
                                `}
                            </div>
                        </div>
                    </div>

                    <!-- Modal para preview de imagem -->
                    <div class="modal fade" id="imagePreviewModal" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content bg-transparent border-0">
                                <div class="modal-body p-0 text-center">
                                    <img id="previewImage" class="img-fluid rounded" style="max-height: 80vh;">
                                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

            window.openImagePreview = function (src) {
                document.getElementById('previewImage').src = src;
                const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
                modal.show();
            };

            const modal = new bootstrap.Modal(document.getElementById('modalDetalhesCliente'));
            modal.show();
                } catch (error) {
                    console.error('Erro ao carregar detalhes do cliente:', error);
                }
            });
        });
    } catch (error) {
        console.error('Erro na função carregarClientes:', error);
    }
}

// Evento DOM load e toggle do botão
document.addEventListener('DOMContentLoaded', () => {
    const btnClientesToggle = document.getElementById('btn-clientes-toggle');
    if (btnClientesToggle) {
        btnClientesToggle.addEventListener('click', () => {
            mostrarTodosClientes = !mostrarTodosClientes;
            carregarClientes(periodoAtual, mostrarTodosClientes);
            btnClientesToggle.innerHTML = mostrarTodosClientes
                ? '<i class="fas fa-external-link-alt me-1"></i>Ver menos'
                : '<i class="fas fa-external-link-alt me-1"></i>Ver todos';
        });
    }
    carregarClientes(periodoAtual, mostrarTodosClientes);

    // Event listeners para comparativo geral
    const filtroColaborador = document.getElementById('filtroColaborador');
    if (filtroColaborador) {
        filtroColaborador.addEventListener('change', function() {
            const colaboradorSelecionado = this.value || null;
            carregarComparativoGeral(currentPeriod, colaboradorSelecionado);
        });
    }

    // Event listener para botão atualizar comparativo
    const btnAtualizarComparativo = document.getElementById('btnAtualizarComparativo');
    if (btnAtualizarComparativo) {
        btnAtualizarComparativo.addEventListener('click', function() {
            const filtroColaborador = document.getElementById('filtroColaborador')?.value || null;
            carregarComparativoGeral(currentPeriod, filtroColaborador);
        });
    }

    // Carregar dados iniciais do comparativo geral
    try {
        if (typeof carregarColaboradoresFiltro === 'function') {
            carregarColaboradoresFiltro();
        }
        if (typeof carregarComparativoGeral === 'function') {
            carregarComparativoGeral('30dias');
        }
    } catch (error) {
        console.error('Erro ao carregar dados iniciais:', error);
    }
});

// Função global para formatar moeda
function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(value);
}

// Funções globais para comparativo geral
async function carregarComparativoGeral(periodo = '30dias', colaborador = null) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/estatisticas/comparativo_geral.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                periodo: periodo,
                colaborador: colaborador
            })
        });

        if (!response.ok) {
            throw new Error('Erro ao carregar dados do comparativo');
        }

        const data = await response.json();
        
        if (data.success) {
            atualizarComparativoGeral(data.dados);
        } else {
            throw new Error(data.message || 'Erro ao carregar comparativo');
        }
    } catch (error) {
        console.error("Erro ao carregar comparativo geral:", error);
        if (typeof mostrarNotificacao === 'function') {
            mostrarNotificacao('Erro ao carregar dados do comparativo', 'error');
        }
    }
}

// Função para atualizar a interface do comparativo geral
function atualizarComparativoGeral(dados) {
    // Atualizar cards de resumo
    const totalColaboradoresEl = document.getElementById('totalColaboradoresComparativo');
    const totalVendasEl = document.getElementById('totalVendasComparativo');
    const receitaTotalEl = document.getElementById('receitaTotalComparativo');
    const ticketMedioEl = document.getElementById('ticketMedioComparativo');
    
    if (totalColaboradoresEl) totalColaboradoresEl.textContent = dados.total_colaboradores || 0;
    if (totalVendasEl) totalVendasEl.textContent = dados.total_vendas || 0;
    if (receitaTotalEl) receitaTotalEl.textContent = formatCurrency(dados.receita_total || 0);
    if (ticketMedioEl) ticketMedioEl.textContent = formatCurrency(dados.ticket_medio || 0);

    // Atualizar tabela de vendas por colaborador
    const tbody = document.getElementById('tabelaVendasColaborador');
    if (tbody) {
        tbody.innerHTML = '';
        
        if (dados.vendas_por_colaborador && dados.vendas_por_colaborador.length > 0) {
            dados.vendas_por_colaborador.forEach((colaborador, index) => {
                const row = document.createElement('tr');
                const performance = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '📊';
                
                row.innerHTML = `
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar me-2">
                                <i class="fas fa-user-circle fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">${colaborador.nome_vendedor || 'N/A'}</div>
                                <small class="text-muted">Vendedor</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-primary">${colaborador.total_vendas || 0}</span>
                    </td>
                    <td>${formatCurrency(colaborador.receita_total || 0)}</td>
                    <td>${formatCurrency(colaborador.ticket_medio || 0)}</td>
                    <td>
                        <span class="fs-5">${performance}</span>
                    </td>
                `;
                tbody.appendChild(row);
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Nenhum dado disponível</td></tr>';
        }
    }
}

// Função para carregar lista de colaboradores no filtro
async function carregarColaboradoresFiltro() {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dados_graficos.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ acao: 'listar_colaboradores' })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        
        if (data.status === 'success') {
            const select = document.getElementById('filtroColaborador');
            if (select) {
                // Limpar opções existentes (exceto a primeira)
                select.innerHTML = '<option value="">Todos os Colaboradores</option>';
                
                // Adicionar colaboradores
                data.colaboradores.forEach(colaborador => {
                    const option = document.createElement('option');
                    option.value = colaborador.id;
                    option.textContent = colaborador.nome;
                    select.appendChild(option);
                });
            }
        }
    } catch (error) {
        console.error('Erro ao carregar colaboradores para filtro:', error);
    }
}
