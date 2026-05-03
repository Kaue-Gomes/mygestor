// Variável global de período
let periodoSelecionado = '30dias';

// Função para formatar valores em BRL
function formatBR(value) {
  return parseFloat(value || 0).toFixed(2).replace('.', ',').replace(/(\d)(?=(\d{3})+\,)/g, '$1.');
}

// Carrega dados do comparativo geral
async function carregarComparativo(periodo) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/comparativo_geral.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ periodo })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const json = await response.json();
        if (json.status && json.status !== 'success') throw new Error(json.message || 'Erro desconhecido');

        // Atualiza os elementos da UI
        const updateIfExists = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        };

        updateIfExists('colaboradores-count', json.colaboradores || 0);
        updateIfExists('vendas-count', json.vendas || 0);
        updateIfExists('receita-total', `R$ ${Number(json.receita || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`);
        updateIfExists('media-vendas', json.media || 0);

        // Atualiza o texto do período
        const descricao = {
            hoje: 'de hoje',
            '7dias': 'dos últimos 7 dias',
            '30dias': 'dos últimos 30 dias',
            ano: 'do ano'
        };

        const descricaoElemento = document.getElementById('period-description');
        if (descricaoElemento) {
            descricaoElemento.textContent = `Performance consolidada ${descricao[periodo] || ''}`;
        }
    } catch (e) {
        console.error('Erro ao carregar comparativo:', e);
        // Pode adicionar notificação de erro na UI aqui
    }
}

// Função principal para carregar KPIs
async function carregarKPIs(periodo) {
    try {
        const resp = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dashboard_kpis.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ periodo })
        });

        if (!resp.ok) throw new Error(`Erro HTTP: ${resp.status}`);

        const responseText = await resp.text();
        let kpis;
        
        try {
            kpis = JSON.parse(responseText);
        } catch (parseError) {
            console.error('Erro ao parsear JSON:', parseError);
    
            throw new Error('Resposta inválida do servidor');
        }

        atualizarUIKPIs(kpis, periodo);

    } catch (e) {
        console.error('Erro ao carregar KPIs:', e);
        const kpisMock = getMockData();
        atualizarUIKPIs(kpisMock, periodo);
    }
}

// Retorna dados mockados para fallback
function getMockData() {
    return {
        top: { 
            name: "N/A", 
            sales: 0, 
            periodo_texto: "no período", 
            revenue: 0, 
            tenure_str: "0 anos", 
            pct: 0 
        },
        senior: { 
            name: "N/A", 
            tenure_str: "0 anos", 

            pct: 0 
        },
        ticket_avg: { 
            name: "N/A", 
            value: 0, 
            pct: 0, 
            meta: "" 
        },
        growth: { 
            name: "N/A", 
            from: 0, 
            to: 0, 
            pct_increase: 0 
        },
        new_hires: { 
            count: 0, 
            breakdown: "N/A", 
            pct: 0 
        },
        sale_time: { 
            avg_days: 0, 
            trend_text: "N/A", 
            trend_icon: "", 
            pct: 0, 
            meta: "" 
        }
    };
}

// Atualiza a UI com os KPIs
function atualizarUIKPIs(kpis, periodo) {
    const updateKPI = (selector, config) => {
        const element = document.querySelector(selector);
        if (!element) return;

        if (config.value) element.querySelector('.metric-value').textContent = config.value;
        if (config.trend) element.querySelector('.metric-trend').innerHTML = config.trend;
        if (config.progress) element.querySelector('.progress-bar').style.width = `${config.progress}%`;
        if (config.meta) element.querySelector('.kpi-meta').textContent = config.meta;
    };

    // Top Performer
    updateKPI('#kpi-top-performer', {
        value: kpis.top.name,
        trend: `<i class="fas fa-arrow-up me-1"></i>${kpis.top.sales} vendas ${kpis.top.periodo_texto}`,
        progress: kpis.top.pct,
        meta: `R$ ${formatBR(kpis.top.revenue)} em vendas | ${kpis.top.tenure_str}`
    });

    // Colaborador Senior
    updateKPI('#kpi-senior', {
        value: kpis.senior.name,
        trend: `<i class="fas fa-calendar me-1"></i>${kpis.senior.tenure_str}`,
        progress: kpis.senior.pct,
       
    });

    // Ticket Médio
    updateKPI('#kpi-ticket', {
        value: `R$ ${formatBR(kpis.ticket_avg.value)}`,
        trend: `<i class="fas fa-arrow-up me-1"></i>${kpis.ticket_avg.name}`,
        progress: kpis.ticket_avg.pct,
        meta: kpis.ticket_avg.meta
    });

    // Crescimento
    updateKPI('#kpi-growth', {
        value: `+${kpis.growth.pct_increase}%`,
        trend: `<i class="fas fa-arrow-up me-1"></i>${kpis.growth.name}`,
        progress: 100,
        meta: `De ${kpis.growth.from} para ${kpis.growth.to} vendas/${periodo}`
    });

    // Novos Colaboradores
    updateKPI('#kpi-new-hires', {
        value: kpis.new_hires.count,
        trend: `<i class="fas fa-calendar me-1"></i>Últimos ${periodo}`,
        progress: kpis.new_hires.pct,
        meta: kpis.new_hires.breakdown
    });

    // Tempo médio de venda
    const saleTimeElement = document.querySelector('#kpi-sale-time');
    if (saleTimeElement) {
        saleTimeElement.querySelector('.metric-value').innerHTML = 
            `${(kpis.sale_time.avg_days || 0).toFixed(1)} <small class="fs-6">dias</small>`;
        saleTimeElement.querySelector('.metric-trend').innerHTML =
            `${kpis.sale_time.trend_icon || ''} ${kpis.sale_time.trend_text || 'N/A'}`;
        saleTimeElement.querySelector('.progress-bar').style.width = `${kpis.sale_time.pct || 0}%`;
        if (saleTimeElement.querySelector('.kpi-meta')) {
            saleTimeElement.querySelector('.kpi-meta').textContent = kpis.sale_time.meta || '';
        }
    }
}

// Carrega os top vendedores
async function loadTopSellers(periodo) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/top_vendedores.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ periodo })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const vendedores = await response.json();
        const container = document.getElementById('topSellers');
        if (!container) return;

        
        const sorted = (vendedores || []).sort((a, b) => {
            const revenueA = parseFloat(a.revenue) || 0;
            const revenueB = parseFloat(b.revenue) || 0;
            return revenueB - revenueA;
        });

        container.innerHTML = sorted.slice(0, 10).map((v, i) => {
            const revenue = parseFloat(v.revenue) || 0;
            return `
                <div class="performance-item">
                    <div class="d-flex align-items-center">
                        <div class="performance-rank rank-${i < 3 ? i + 1 : 'other'} me-3">${i + 1}</div>
                        <div class="performance-info">
                            <h6>${v.name || 'N/A'}</h6>
                            <small>${v.position || ''}</small>
                        </div>
                    </div>
                    <div class="performance-stats">
                        <div class="metric">R$ ${revenue.toLocaleString('pt-BR', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        })}</div>
                        <small>arrecadado</small>
                    </div>
                </div>
            `;
        }).join('');

    } catch (e) {
        console.error('Erro ao carregar top vendedores:', e);
        const container = document.getElementById('topSellers');
        if (container) {
            container.innerHTML = '<p class="text-muted">Erro ao carregar dados dos vendedores</p>';
        }
    }
}
// Carrega tabela de colaboradores
async function loadCollaboratorsTable(periodo) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/lista_colaboradores.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ periodo })
        });

        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const colaboradores = await response.json();
        const tableBody = document.getElementById('collaboratorsTable');
        if (!tableBody) return;

        tableBody.innerHTML = (colaboradores || []).map(c => `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">${c.name || 'N/A'}</h6>
                            <small class="text-muted">ID: ${c.id || '--'}</small>
                        </div>
                    </div>
                </td>
                <td>--</td>
                <td>${c.tenure || '--'}</td>
                <td>${c.sales || 0}</td>
                <td>R$ ${c.revenue ? (c.revenue / 1000).toFixed(1) + 'K' : '0'}</td>
                <td>R$ ${c.avgTicket ? Number(c.avgTicket).toLocaleString() : '0'}</td>
                <td>
                    <span class="badge-status status-${c.status || 'inativo'}">
                        ${c.status === 'ativo' ? 'Ativo' : c.status === 'ferias' ? 'Férias' : 'Inativo'}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="verDetalhesColaborador(${c.id})" title="Ver detalhes"><i class="fas fa-eye"></i></button>
                    <button class="btn btn-sm btn-outline-secondary ms-1" onclick="editarColaborador(${c.id})" title="Editar"><i class="fas fa-edit"></i></button>
                </td>
            </tr>
        `).join('');
    } catch (e) {
        console.error('Erro ao carregar tabela de colaboradores:', e);
        const tableBody = document.getElementById('collaboratorsTable');
        if (tableBody) tableBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Erro ao carregar dados</td></tr>';
    }
}




// Inicializa gráficos de performance e evolução da equipe
async function initCharts(periodo) {
    try {
        // Fetch principal: gráfico de performance por colaborador
        const response = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dados_graficos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ periodo })
        });

        const data = await response.json();


        if (!data.performance || data.performance.length === 0) {
            throw new Error('Nenhum dado encontrado para o período selecionado');
        }

        updateTeamPerformanceChart(data);

        // Fetch secundário: evolução da equipe + tempo de casa
        const temporalResponse = await fetch('https://mygestorexample.codesky.com.br/back/boss/colaboradores/dados_temporais.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ periodo })
        });

        const temporalData = await temporalResponse.json();


        // Atualiza gráfico de evolução da equipe
       if (temporalData.temporal_data && temporalData.temporal_data.length > 0) {
    updateTeamEvolutionChart(temporalData.temporal_data);



        } else {
            console.warn('Sem dados para evolução da equipe.');
        }

        // Atualiza gráfico de desempenho por tempo de casa
        if (temporalData.tenure_performance && temporalData.tenure_performance.length > 0) {
            updateTenurePerformanceChart(temporalData.tenure_performance);
        } else {
            console.warn('Sem dados para desempenho por tempo de casa.');
        }

    } catch (e) {
        console.error('Erro ao carregar gráficos:', e);
        alert(`Erro ao carregar dados: ${e.message}`);
    }
}


function updateTeamPerformanceChart(data) {
    const ctx = document.getElementById('teamPerformanceChart');

    if (!data.performance || data.performance.length === 0) {
        ctx.closest('.chart-container').innerHTML = `
            <div class="alert alert-warning">
                Nenhum dado disponível para o período selecionado
            </div>
        `;
        return;
    }

    if (window.teamPerformanceChart instanceof Chart) {
        window.teamPerformanceChart.destroy();
    }

    const labels = data.performance.map(item => item.nome);
    const salesData = data.performance.map(item => item.vendas);
    const goalsData = data.performance.map(item => item.meta);

    window.teamPerformanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Meta',
                    data: goalsData,
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Vendas',
                    data: salesData,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Quantidade'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Colaboradores'
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            label += context.parsed.y;

                            if (context.datasetIndex === 1) {
                                const meta = goalsData[context.dataIndex];
                                const percent = meta > 0 ? Math.round((context.parsed.y / meta) * 100) : 0;
                                label += ` (${percent}% da meta)`;
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
}

function updateTeamEvolutionChart(data) {
    const ctx = document.getElementById('teamEvolutionChart').getContext('2d');

    if (!data || !Array.isArray(data) || data.length === 0) {
        console.warn("Sem dados para evolução da equipe.");
        return;
    }

    const mesesEmPortugues = {
        Jan: 'Jan', Feb: 'Fev', Mar: 'Mar', Apr: 'Abr',
        May: 'Mai', Jun: 'Jun', Jul: 'Jul', Aug: 'Ago',
        Sep: 'Set', Oct: 'Out', Nov: 'Nov', Dec: 'Dez'
    };

    const labels = data.map(item => {
        // Se "periodo" for um nome de mês (ex: 'Jan'), traduz
        return mesesEmPortugues[item.periodo] || item.periodo;
    });

    const values = data.map(item => item.total);

    if (window.teamEvolutionChartInstance) {
        window.teamEvolutionChartInstance.destroy();
    }

    window.teamEvolutionChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Evolução da Equipe (Receita)',
                data: values,
                fill: false,
                borderColor: '#36A2EB',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR');
                        }
                    }
                }
            }
        }
    });
}



function updateTenurePerformanceChart(data) {
    const ctx = document.getElementById('tenurePerformanceChart');

    if (!data || data.length === 0) {
        console.warn('Sem dados para desempenho por tempo de casa.');
        return;
    }

    const labels = data.map(item => item.tempo);
    const valores = data.map(item => item.total);

    if (window.tenurePerformanceChart instanceof Chart) {
        window.tenurePerformanceChart.destroy();
    }

    window.tenurePerformanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Desempenho por Tempo de Casa',
                data: valores,
                backgroundColor: 'rgba(255, 206, 86, 0.7)',
                borderColor: 'rgba(255, 206, 86, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Total' }
                },
                x: {
                    title: { display: true, text: 'Tempo de Casa' }
                }
            }
        }
    });
}


// Configura o dropdown de período
function setupPeriodDropdown() {
    const dropdownItems = document.querySelectorAll('[data-period]');
    if (!dropdownItems.length) return;

    dropdownItems.forEach(item => {
        item.addEventListener('click', e => {
            e.preventDefault();
            periodoSelecionado = item.getAttribute('data-period');

            const dropdownButton = document.getElementById('periodDropdown');
            if (dropdownButton) {
                dropdownButton.innerHTML = `<i class="fas fa-calendar-alt me-1"></i> ${item.innerText.trim()}`;
            }

            dropdownItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');

            // Atualiza todos os componentes com o novo período
            carregarComparativo(periodoSelecionado);
            carregarKPIs(periodoSelecionado);
            loadTopSellers(periodoSelecionado);
            loadCollaboratorsTable(periodoSelecionado);
            initCharts(periodoSelecionado);
        });
    });
}


// Inicialização geral quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    setupPeriodDropdown();
    
    // Carrega todos os componentes com o período padrão
    carregarComparativo(periodoSelecionado);
    carregarKPIs(periodoSelecionado);
    loadTopSellers(periodoSelecionado);
    loadCollaboratorsTable(periodoSelecionado);
    initCharts(periodoSelecionado);
    inicializarEventosColaboradores();
});

// Funções para modais de colaboradores
function verDetalhesColaborador(id) {
    fetch(`../back/boss/colaboradores/get_colaborador_detalhes.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const colaborador = data.colaborador;
                const modalContent = document.getElementById('modalColaboradorContent');
                
                modalContent.innerHTML = `
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img src="${colaborador.foto || '../assets/img/default-avatar.png'}" 
                                 alt="${colaborador.nome}" 
                                 class="rounded-circle mb-3" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            <h5 class="mb-1">${colaborador.nome}</h5>
                            <p class="text-muted mb-0">${colaborador.departamento}</p>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>E-mail:</strong><br>
                                    <span class="text-muted">${colaborador.email}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Telefone:</strong><br>
                                    <span class="text-muted">${colaborador.telefone}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Data de Nascimento:</strong><br>
                                    <span class="text-muted">${colaborador.data_nascimento}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Data de Admissão:</strong><br>
                                    <span class="text-muted">${colaborador.tempo_empresa}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>RG:</strong><br>
                                    <span class="text-muted">${colaborador.rg || 'Não informado'}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>CPF:</strong><br>
                                    <span class="text-muted">${colaborador.cpf}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Status:</strong><br>
                                    <span class="badge bg-${colaborador.status === 'Ativo' ? 'success' : 'warning'}">${colaborador.status}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Tempo de Casa:</strong><br>
                                    <span class="text-muted">${colaborador.tempo_casa || 'N/A'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('btnEditarColaborador').setAttribute('data-colaborador-id', id);
                
                const modal = new bootstrap.Modal(document.getElementById('modalDetalhesColaborador'));
                modal.show();
            } else {
                alert('Erro ao carregar detalhes do colaborador');
            }
        })
        .catch(error => {
            console.error('Erro ao carregar detalhes:', error);
            alert('Erro ao carregar detalhes do colaborador');
        });
}

function editarColaborador(id) {
    fetch(`../back/boss/colaboradores/get_colaborador_detalhes.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const colaborador = data.colaborador;
                preencherFormularioColaborador(colaborador);
                
                document.getElementById('modalColaboradorTitle').textContent = 'Editar Colaborador';
                document.getElementById('btnSalvarColaborador').setAttribute('data-colaborador-id', id);
                
                const modal = new bootstrap.Modal(document.getElementById('modalColaborador'));
                modal.show();
            }
        })
        .catch(error => {
            console.error('Erro ao carregar dados para edição:', error);
            alert('Erro ao carregar dados do colaborador');
        });
}

function preencherFormularioColaborador(colaborador) {
    document.getElementById('nome').value = colaborador.nome || '';
    document.getElementById('email').value = colaborador.email || '';
    document.getElementById('telefone').value = colaborador.telefone || '';
    document.getElementById('departamento').value = colaborador.departamento || '';
    document.getElementById('dataNascimento').value = colaborador.data_nascimento || '';
    document.getElementById('tempoEmpresa').value = colaborador.tempo_empresa || '';
    document.getElementById('rg').value = colaborador.rg || '';
    document.getElementById('cpf').value = colaborador.cpf || '';
    document.getElementById('status').value = colaborador.status || 'Ativo';
    document.getElementById('senha').value = '';
}

function inicializarEventosColaboradores() {
    // Botão adicionar colaborador
    const btnNovoColaborador = document.querySelector('button[class*="btn-primary-custom"]');
    if (btnNovoColaborador) {
        btnNovoColaborador.addEventListener('click', function() {
            document.getElementById('modalColaboradorTitle').textContent = 'Adicionar Novo Colaborador';
            document.getElementById('formColaborador').reset();
            document.getElementById('btnSalvarColaborador').removeAttribute('data-colaborador-id');
            
            const modal = new bootstrap.Modal(document.getElementById('modalColaborador'));
            modal.show();
        });
    }

    // Botão salvar colaborador
    document.getElementById('btnSalvarColaborador').addEventListener('click', function() {
        salvarColaborador();
    });

    // Botão editar do modal de detalhes
    document.getElementById('btnEditarColaborador').addEventListener('click', function() {
        const colaboradorId = this.getAttribute('data-colaborador-id');
        if (colaboradorId) {
            bootstrap.Modal.getInstance(document.getElementById('modalDetalhesColaborador')).hide();
            editarColaborador(colaboradorId);
        }
    });
}

function salvarColaborador() {
    const form = document.getElementById('formColaborador');
    const formData = new FormData(form);
    
    const colaboradorId = document.getElementById('btnSalvarColaborador').getAttribute('data-colaborador-id');
    if (colaboradorId) {
        formData.append('id', colaboradorId);
    }

    fetch('../back/boss/colaboradores/save_colaborador.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(colaboradorId ? 'Colaborador atualizado com sucesso' : 'Colaborador adicionado com sucesso');
            bootstrap.Modal.getInstance(document.getElementById('modalColaborador')).hide();
            loadCollaboratorsTable(periodoSelecionado);
        } else {
            alert(data.message || 'Erro ao salvar colaborador');
        }
    })
    .catch(error => {
        console.error('Erro ao salvar colaborador:', error);
        alert('Erro ao salvar colaborador');
    });
}
