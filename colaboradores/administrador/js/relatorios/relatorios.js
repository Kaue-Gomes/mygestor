// Função para exibir mensagens de erro de forma amigável
function showError(message) {
    Swal.fire({
        title: 'Erro',
        text: message,
        icon: 'error',
        confirmButtonText: 'OK'
    });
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
// Função auxiliar para atualizar a % nos elementos
function updatePercent(element, value) {
    try {
        if (element && value !== undefined && value !== null) {
            const signal = value >= 0 ? '+' : '';
            element.innerText = `${signal}${value}% vs período anterior`;
            
            // Remove apenas a classe text-danger (já que text-success foi removida)
            element.classList.remove('text-danger');
            
            // Adiciona classe apenas para valores negativos
            if (value < 0) {
                element.classList.add('text-danger');
            }
        } else {
            if (element) {
                element.innerText = 'Sem dados anteriores';
                element.classList.remove('text-danger');
            }
        }
    } catch (error) {
        console.error('Erro ao atualizar porcentagem:', error);
    }
}

// Função para carregar filtros dinamicamente
async function carregarFiltros() {
    const vendedorSelect = document.getElementById('vendedorFilter');
    const categoriaSelect = document.getElementById('categoriaFilter');
    const periodFilter = document.getElementById('periodFilter');

    if (!vendedorSelect || !categoriaSelect) {
        console.warn('Selects de filtros não encontrados no DOM.');
        return;
    }

    // Configurar filtro de período personalizado
    if (periodFilter) {
        periodFilter.addEventListener('change', function() {
            const customPeriodFilter = document.getElementById('customPeriodFilter');
            if (this.value === 'custom') {
                customPeriodFilter.style.display = 'block';
                // Definir datas padrão (último mês)
                const hoje = new Date();
                const umMesAtras = new Date();
                umMesAtras.setMonth(hoje.getMonth() - 1);
                
                document.getElementById('dataInicial').value = umMesAtras.toISOString().split('T')[0];
                document.getElementById('dataFinal').value = hoje.toISOString().split('T')[0];
            } else {
                customPeriodFilter.style.display = 'none';
            }
        });
    }

    try {
        // Mostrar loading nos selects
        vendedorSelect.disabled = true;
        categoriaSelect.disabled = true;
        
        const loadingOptionVendedor = document.createElement('option');
        loadingOptionVendedor.value = '';
        loadingOptionVendedor.textContent = 'Carregando vendedores...';
        vendedorSelect.appendChild(loadingOptionVendedor);
        
        const loadingOptionCategoria = document.createElement('option');
        loadingOptionCategoria.value = '';
        loadingOptionCategoria.textContent = 'Carregando categorias...';
        categoriaSelect.appendChild(loadingOptionCategoria);

        const res = await fetch('https://mygestorexample.codesky.com.br/back/administrador/relatorios/filtros_util.php');
        if (!res.ok) throw new Error('Erro ao buscar filtros');

        const data = await res.json();

      

        // Limpar options de loading
        vendedorSelect.innerHTML = '<option value="all">Todos os vendedores</option>';
        categoriaSelect.innerHTML = '<option value="all">Todas as categorias</option>';

        // Preencher vendedores
        if (Array.isArray(data.vendedores)) {
            data.vendedores.forEach(vendedor => {
                const option = document.createElement('option');
                option.value = vendedor.id;
                option.textContent = vendedor.nome;
                vendedorSelect.appendChild(option);
            });
        } else {
            console.warn('Dados de vendedores não estão no formato esperado');
        }

        // Preencher categorias
        if (Array.isArray(data.categorias)) {
            data.categorias.forEach(categoria => {
                const option = document.createElement('option');
                option.value = categoria;
                option.textContent = categoria.charAt(0).toUpperCase() + categoria.slice(1);
                categoriaSelect.appendChild(option);
            });
        } else {
            console.warn('Dados de categorias não estão no formato esperado');
        }

        // Verificar se há apenas uma opção além do "Todos"
        if (vendedorSelect.options.length === 2) {
            vendedorSelect.selectedIndex = 1; // Seleciona automaticamente o único vendedor
        }

        if (categoriaSelect.options.length === 2) {
            categoriaSelect.selectedIndex = 1; // Seleciona automaticamente a única categoria
        }

    } catch (err) {
        console.error('Erro ao carregar filtros:', err);
        
        // Restaurar opções padrão em caso de erro
        vendedorSelect.innerHTML = '<option value="all">Todos os vendedores</option>';
        categoriaSelect.innerHTML = '<option value="all">Todas as categorias</option>';
        
        showError('Falha ao carregar filtros. Tente recarregar a página.');
    } finally {
        vendedorSelect.disabled = false;
        categoriaSelect.disabled = false;
    }
}

// Chamar a função para carregar os filtros quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    carregarFiltros();
    
    // Configurar evento do botão aplicar filtros
    document.getElementById('aplicarFiltros').addEventListener('click', function() {
        aplicarFiltros();
        inicializarGraficos();
    });
});

async function aplicarFiltros() {
    const periodFilter = document.getElementById('periodFilter');
    const vendedorFilter = document.getElementById('vendedorFilter');
    const categoriaFilter = document.getElementById('categoriaFilter');
    const dataInicial = document.getElementById('dataInicial');
    const dataFinal = document.getElementById('dataFinal');

    // Validar período personalizado
    if (periodFilter.value === 'custom') {
        if (!dataInicial.value || !dataFinal.value) {
            showError('Por favor, selecione as datas inicial e final para o período personalizado.');
            return;
        }
        
        if (new Date(dataInicial.value) > new Date(dataFinal.value)) {
            showError('A data inicial não pode ser maior que a data final.');
            return;
        }
    }

    const filtros = {
        periodo: periodFilter.value,
        vendedor: vendedorFilter.value,
        categoria: categoriaFilter.value,
        dataInicial: dataInicial.value,
        dataFinal: dataFinal.value
    };

    try {
        // Mostrar loading
        const btnAplicar = document.getElementById('aplicarFiltros');
        const originalText = btnAplicar.innerHTML;
        btnAplicar.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Aplicando...';
        btnAplicar.disabled = true;

        // Carregar dados com filtros
        await carregarDadosComFiltros(filtros);

        // Restaurar botão
        btnAplicar.innerHTML = originalText;
        btnAplicar.disabled = false;

        showSuccess('Filtros aplicados com sucesso!');

    } catch (error) {
        console.error('Erro ao aplicar filtros:', error);
        showError('Erro ao aplicar filtros. Tente novamente.');
        
        // Restaurar botão em caso de erro
        const btnAplicar = document.getElementById('aplicarFiltros');
        btnAplicar.innerHTML = '<i class="fas fa-filter me-2"></i>Aplicar Filtros';
        btnAplicar.disabled = false;
    }
}

async function carregarDadosComFiltros(filtros) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/relatorios/get_dados_filtrados.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(filtros)
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (data.success) {
            // Atualizar cards com dados filtrados
            atualizarCardsComDados(data.dados);
            
            // Atualizar gráficos com dados filtrados
            await atualizarGraficosComDados(data.dados);
            
            // Atualizar tabela com dados filtrados
            await carregarTabelaVendasComFiltros(filtros);
        } else {
            throw new Error(data.message || 'Erro ao carregar dados filtrados');
        }

    } catch (error) {
        console.error('Erro ao carregar dados com filtros:', error);
        throw error;
    }
}

// Função auxiliar para formatar valores monetários (remover formatação do backend)
function formatCurrency(value) {
    if (typeof value === 'string') {
        // Remove pontos de milhar e substitui vírgula decimal por ponto
        return parseFloat(value.replace(/\./g, '').replace(',', '.')).toFixed(2);
    }
    return parseFloat(value).toFixed(2);
}

// Inicialização dos gráficos
// Variáveis globais para os gráficos
let salesChart;
let categoryChart;
let cashFlowChart;
let costAnalysisChart;

async function inicializarGraficos() {
    const periodo = document.getElementById('periodFilter')?.value || 30;
    const vendedor = document.getElementById('vendedorFilter')?.value || 'all';
    const categoria = document.getElementById('categoriaFilter')?.value || 'all';

    try {
        const res = await fetch('https://mygestorexample.codesky.com.br/back/administrador/relatorios/get_chart_data.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ periodo, vendedor, categoria })
        });

        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }

        const data = await res.json();

        // Elementos canvas
        const salesCanvas = document.getElementById('salesChart');
        const categoryCanvas = document.getElementById('categoryChart');
        const cashFlowCanvas = document.getElementById('cashFlowChart');
        const costAnalysisCanvas = document.getElementById('costAnalysisChart');

        // Destrói gráficos existentes
        if (salesChart) salesChart.destroy();
        if (categoryChart) categoryChart.destroy();
        if (cashFlowChart) cashFlowChart.destroy();
        if (costAnalysisChart) costAnalysisChart.destroy();

        // Gráfico de Vendas/Receita
        if (salesCanvas) {
            salesChart = new Chart(salesCanvas, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Vendas',
                        data: data.vendas,
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // Gráfico de Categorias
        if (categoryCanvas) {
            categoryChart = new Chart(categoryCanvas, {
                type: 'doughnut',
                data: {
                    labels: data.categorias,
                    datasets: [{
                        label: 'Vendas por Categoria',
                        data: data.valoresCategoria,
                        backgroundColor: ['#667eea', '#764ba2', '#f093fb', '#43e97b'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '70%'
                }
            });
        }

        // Gráfico de Fluxo de Caixa
        if (cashFlowCanvas && data.fluxoReceita && data.fluxoCusto) {
            cashFlowChart = new Chart(cashFlowCanvas, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Receita',
                            data: data.fluxoReceita,
                            backgroundColor: '#4CAF50',
                            borderRadius: 4
                        },
                        {
                            label: 'Custo',
                            data: data.fluxoCusto,
                            backgroundColor: '#F44336',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        // Gráfico de Análise de Custos
        if (costAnalysisCanvas && data.custoCategorias && data.valoresCusto) {
            costAnalysisChart = new Chart(costAnalysisCanvas, {
                type: 'doughnut',
                data: {
                    labels: data.custoCategorias,
                    datasets: [{
                        label: 'Custos por Categoria',
                        data: data.valoresCusto,
                        backgroundColor: ['#2196F3', '#FF9800', '#9C27B0', '#009688', '#795548'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15
                            }
                        }
                    }
                }
            });
        }

        // Alternar entre Vendas e Receita
        document.querySelectorAll('input[name="chartType"]').forEach(radio => {
            radio.addEventListener('change', function() {
                if (!salesChart) return;
                
                if (this.id === 'receita') {
                    salesChart.data.datasets[0].label = 'Receita';
                    salesChart.data.datasets[0].data = data.receita;
                } else {
                    salesChart.data.datasets[0].label = 'Vendas';
                    salesChart.data.datasets[0].data = data.vendas;
                }
                salesChart.update();
            });
        });

    } catch (error) {
        console.error('Erro ao inicializar gráficos:', error);
        showError('Falha ao carregar dados dos gráficos. Tente recarregar a página.');
    }
}

// Função para redimensionar gráficos quando a janela muda de tamanho
window.addEventListener('resize', function() {
    [salesChart, categoryChart, cashFlowChart, costAnalysisChart].forEach(chart => {
        chart?.resize();
    });
});

document.addEventListener('DOMContentLoaded', inicializarGraficos);
document.getElementById('aplicarFiltros').addEventListener('click', () => {
    aplicarFiltros();
    inicializarGraficos(); // atualiza gráficos com novos filtros
});


// Event Listeners quando o DOM estiver pronto
// Variáveis globais para controle
let isExporting = false;
let exportProgress = null;

// Função melhorada para exportar relatório
async function exportarRelatorio(tipo) {
    if (isExporting) {
        showWarning('Aguarde, uma exportação já está em andamento.');
        return;
    }

    const periodo = document.getElementById('periodFilter')?.value || 30;
    const vendedor = document.getElementById('vendedorFilter')?.value || 'all';
    const categoria = document.getElementById('categoriaFilter')?.value || 'all';

    // Configurações para cada tipo de exportação
    const exportConfig = {
        pdf: { icon: 'fas fa-file-pdf', color: '#dc2626', name: 'PDF' },
        xls: { icon: 'fas fa-file-excel', color: '#16a34a', name: 'Excel' },
        png: { icon: 'fas fa-file-image', color: '#7c3aed', name: 'PNG' },
        jpg: { icon: 'fas fa-file-image', color: '#ea580c', name: 'JPG' },
        csv: { icon: 'fas fa-file-csv', color: '#0891b2', name: 'CSV' }
    };

    const config = exportConfig[tipo];
    if (!config) {
        showError('Tipo de exportação não suportado.');
        return;
    }

    isExporting = true;
    
    try {
        // Mostrar progresso da exportação
        exportProgress = Swal.fire({
            title: `Exportando ${config.name}`,
            html: `
                <div class="text-center">
                    <i class="${config.icon}" style="font-size: 3rem; color: ${config.color}; margin-bottom: 1rem;"></i>
                    <p>Preparando dados para exportação...</p>
                    <div class="progress mt-3">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             style="width: 0%; background-color: ${config.color};" 
                             id="exportProgressBar"></div>
                    </div>
                    <small class="text-muted mt-2 d-block" id="exportStatus">Iniciando...</small>
                </div>
            `,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                simulateProgress();
            }
        });

        // Chamada para API
        const res = await fetch('https://mygestorexample.codesky.com.br/back/administrador/relatorios/exportar_vendas.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                periodo, 
                vendedor, 
                categoria, 
                tipo,
                timestamp: new Date().getTime() // Para evitar cache
            })
        });

        if (!res.ok) {
            throw new Error(`Erro ${res.status}: ${res.statusText}`);
        }

        const blob = await res.blob();
        
        // Verificar se o blob tem conteúdo
        if (blob.size === 0) {
            throw new Error('Arquivo vazio recebido do servidor.');
        }

        // Criar URL e fazer download
        const url = window.URL.createObjectURL(blob);
        const timestamp = new Date().toISOString().slice(0, 10);
        const filename = `relatorio_vendas_${timestamp}.${tipo}`;

        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.style.display = 'none';
        document.body.appendChild(a);
        a.click();
        
        // Cleanup
        setTimeout(() => {
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }, 100);

        // Sucesso
        Swal.close();
        showSuccess(`Arquivo ${config.name} exportado com sucesso!`, `${filename} foi baixado para seu dispositivo.`);

    } catch (error) {
        console.error('Erro na exportação:', error);
        Swal.close();
        
        let errorMessage = 'Erro desconhecido ao exportar arquivo.';
        if (error.message.includes('Failed to fetch')) {
            errorMessage = 'Erro de conexão. Verifique sua internet e tente novamente.';
        } else if (error.message.includes('404')) {
            errorMessage = 'Serviço de exportação não encontrado.';
        } else if (error.message.includes('500')) {
            errorMessage = 'Erro interno do servidor. Tente novamente mais tarde.';
        } else {
            errorMessage = error.message;
        }
        
        showError('Erro na Exportação', errorMessage);
    } finally {
        isExporting = false;
        exportProgress = null;
    }
}

// Simular progresso da exportação
function simulateProgress() {
    const progressBar = document.getElementById('exportProgressBar');
    const statusText = document.getElementById('exportStatus');
    
    if (!progressBar || !statusText) return;
    
    const steps = [
        { progress: 20, text: 'Coletando dados...' },
        { progress: 40, text: 'Processando informações...' },
        { progress: 60, text: 'Formatando arquivo...' },
        { progress: 80, text: 'Preparando download...' },
        { progress: 100, text: 'Concluído!' }
    ];
    
    let currentStep = 0;
    const interval = setInterval(() => {
        if (currentStep < steps.length && progressBar) {
            const step = steps[currentStep];
            progressBar.style.width = `${step.progress}%`;
            statusText.textContent = step.text;
            currentStep++;
        } else {
            clearInterval(interval);
        }
    }, 800);
}

// Botão exportar com interface melhorada
const exportarBtn = document.getElementById('exportarVendas');
if (exportarBtn) {
    exportarBtn.addEventListener('click', () => {
        Swal.fire({
            title: 'Exportar Relatório',
            html: `
                <div class="text-center mb-3">
                    <p class="text-muted">Escolha o formato desejado para exportar seu relatório</p>
                </div>
                <div class="row g-2">
                    <div class="col-4">
                        <button class="btn btn-outline-danger w-100 export-option" data-type="pdf">
                            <i class="fas fa-file-pdf d-block mb-1"></i>
                            PDF
                        </button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-outline-success w-100 export-option" data-type="xls">
                            <i class="fas fa-file-excel d-block mb-1"></i>
                            Excel
                        </button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-outline-info w-100 export-option" data-type="csv">
                            <i class="fas fa-file-csv d-block mb-1"></i>
                            CSV
                        </button>
                    </div>
                    <div class="col-6">
                        <button class="btn btn-outline-purple w-100 export-option" data-type="png">
                            <i class="fas fa-file-image d-block mb-1"></i>
                            PNG
                        </button>
                    </div>
                    <div class="col-6">
                        <button class="btn btn-outline-warning w-100 export-option" data-type="jpg">
                            <i class="fas fa-file-image d-block mb-1"></i>
                            JPG
                        </button>
                    </div>
                </div>
            `,
            showCancelButton: true,
            showConfirmButton: false,
            cancelButtonText: 'Cancelar',
            didOpen: () => {
                // Adicionar evento aos botões de exportação
                document.querySelectorAll('.export-option').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const tipo = e.currentTarget.dataset.type;
                        Swal.close();
                        exportarRelatorio(tipo);
                    });
                });
            }
        });
    });
}

// Event listeners melhorados
document.addEventListener('DOMContentLoaded', () => {
    // Carregar dados inicial
    carregarTabelaVendas();

    // Filtros com debounce para melhor performance
    const debounce = (func, wait) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    };

    const debouncedCarregar = debounce(carregarTabelaVendas, 300);

    // Event listeners para filtros
    document.getElementById('periodFilter')?.addEventListener('change', debouncedCarregar);
    document.getElementById('vendedorFilter')?.addEventListener('change', debouncedCarregar);
    document.getElementById('categoriaFilter')?.addEventListener('change', debouncedCarregar);
});

// Função melhorada para carregar tabela
async function carregarTabelaVendas() {
    const periodo = document.getElementById('periodFilter')?.value || 30;
    const vendedor = document.getElementById('vendedorFilter')?.value || 'all';
    const categoria = document.getElementById('categoriaFilter')?.value || 'all';

    // Mostrar loading
    const tbody = document.getElementById('salesTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="10" class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
                <p class="mt-2 text-muted">Carregando dados...</p>
            </td>
        </tr>
    `;

    try {
        const res = await fetch('https://mygestorexample.codesky.com.br/back/administrador/relatorios/listar_vendas.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                periodo, 
                vendedor, 
                categoria,
                timestamp: new Date().getTime()
            })
        });

        if (!res.ok) {
            throw new Error(`Erro ${res.status}: ${res.statusText}`);
        }

        const dados = await res.json();
        tbody.innerHTML = '';

        if (!dados || !Array.isArray(dados) || dados.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-search fa-2x mb-3"></i>
                            <p class="mb-0">Nenhuma venda encontrada</p>
                            <small>Tente ajustar os filtros de pesquisa</small>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        // Processar e renderizar dados
        dados.forEach((item, index) => {
            const tr = document.createElement('tr');
            tr.style.animationDelay = `${index * 0.1}s`;
            tr.classList.add('fade-in');
            
            // Formatar valores monetários
            const valorVenda = parseFloat(item.valor_venda || 0);
            const valorCompra = parseFloat(item.valor_compra || 0);
            const lucro = parseFloat(item.lucro || 0);
            const margem = parseFloat(item.margem || 0);

            // Determinar classe de cor para lucro
            let lucroClass = lucro > 0 ? 'text-success' : 'text-danger';
            let margemClass = margem > 15 ? 'text-success' : margem > 5 ? 'text-warning' : 'text-danger';

            tr.innerHTML = `
                <td>
                    <i class="fas fa-calendar-alt text-muted me-2"></i>
                    ${item.data || 'N/A'}
                </td>
                <td>
                    <strong>${item.veiculo || 'N/A'}</strong>
                </td>
                <td>
                    <i class="fas fa-user text-muted me-2"></i>
                    ${item.clientes || 'N/A'}
                </td>
                <td>
                    <i class="fas fa-user-tie text-muted me-2"></i>
                    ${item.vendedor || 'N/A'}
                </td>
                <td>
                    <strong class="text-primary">
                        R$ ${valorVenda.toLocaleString('pt-BR', {minimumFractionDigits: 2})}
                    </strong>
                </td>
                <td>
                    R$ ${valorCompra.toLocaleString('pt-BR', {minimumFractionDigits: 2})}
                </td>
                <td>
                    <strong class="${lucroClass}">
                        R$ ${lucro.toLocaleString('pt-BR', {minimumFractionDigits: 2})}
                    </strong>
                </td>
                <td>
                    <strong class="${margemClass}">
                        ${margem.toFixed(1)}%
                    </strong>
                </td>
                <td>
                    <span class="badge ${item.status === 'concluido' ? 'bg-success' : 'bg-warning'}">
                        <i class="fas fa-${item.status === 'concluido' ? 'check' : 'clock'} me-1"></i>
                        ${item.status || 'N/A'}
                    </span>
                </td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary" 
                            onclick="detalharVenda(${item.id_venda})"
                            title="Ver detalhes">
                        <i class="fas fa-eye"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
        });

        // Mostrar notificação de sucesso
       

    } catch (error) {
        console.error('Erro ao carregar vendas:', error);
        
        let errorMessage = 'Erro ao carregar os dados.';
        if (error.message.includes('Failed to fetch')) {
            errorMessage = 'Erro de conexão. Verifique sua internet.';
        } else if (error.message.includes('404')) {
            errorMessage = 'Serviço não encontrado.';
        } else if (error.message.includes('500')) {
            errorMessage = 'Erro interno do servidor.';
        }
        
        tbody.innerHTML = `
            <tr>
                <td colspan="10" class="text-center py-5">
                    <div class="text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                        <p class="mb-0">${errorMessage}</p>
                        <button class="btn btn-sm btn-outline-primary mt-2" onclick="carregarTabelaVendas()">
                            <i class="fas fa-redo me-1"></i>
                            Tentar novamente
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }
}

// Função melhorada para detalhar venda
async function detalharVenda(id) {
    if (!id) {
        showError('ID da venda inválido.');
        return;
    }

    try {
        // Mostrar modal com loading
        const modalBody = document.getElementById('modalDetalhesConteudo');
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Carregando...</span>
                </div>
                <p class="text-muted">Carregando detalhes da venda...</p>
            </div>
        `;

        const modal = new bootstrap.Modal(document.getElementById('modalDetalhesVenda'));
        modal.show();

        // Fazer requisição
        const res = await fetch('https://mygestorexample.codesky.com.br/back/administrador/relatorios/detalhar_venda.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                id,
                timestamp: new Date().getTime()
            })
        });

        if (!res.ok) {
            throw new Error(`Erro ${res.status}: ${res.statusText}`);
        }

        const resposta = await res.json();

        if (!resposta.sucesso || !resposta.dados) {
            throw new Error(resposta.mensagem || 'Dados não encontrados');
        }

        const d = resposta.dados;
        
        // Calcular lucro e margem
        const valorVenda = parseFloat(d.valor_venda || 0);
        const valorCompra = parseFloat(d.valor_compra || 0);
        const lucro = valorVenda - valorCompra;
        const margem = valorVenda > 0 ? (lucro / valorVenda) * 100 : 0;

        modalBody.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Informações da Venda
                            </h6>
                        </div>
                        <div class="card-body">
                            <dl class="row">
                                <dt class="col-sm-4">Data:</dt>
                                <dd class="col-sm-8">${d.data_venda || 'N/A'}</dd>
                                
                                <dt class="col-sm-4">Status:</dt>
                                <dd class="col-sm-8">
                                    <span class="badge ${d.status_venda === 'concluido' ? 'bg-success' : 'bg-warning'}">
                                        ${d.status_venda || 'N/A'}
                                    </span>
                                </dd>
                                
                                <dt class="col-sm-4">Comentário:</dt>
                                <dd class="col-sm-8">${d.comentario || 'Nenhum comentário'}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-user me-2"></i>
                                Dados do Cliente
                            </h6>
                        </div>
                        <div class="card-body">
                            <dl class="row">
                                <dt class="col-sm-4">Nome:</dt>
                                <dd class="col-sm-8">${d.cliente_nome || 'N/A'}</dd>
                                
                                <dt class="col-sm-4">CPF:</dt>
                                <dd class="col-sm-8">${d.cpf || 'N/A'}</dd>
                                
                                <dt class="col-sm-4">RG:</dt>
                                <dd class="col-sm-8">${d.rg || 'N/A'}</dd>
                                
                                <dt class="col-sm-4">Email:</dt>
                                <dd class="col-sm-8">
                                    ${d.email ? `<a href="mailto:${d.email}">${d.email}</a>` : 'N/A'}
                                </dd>
                                
                                <dt class="col-sm-4">Telefone:</dt>
                                <dd class="col-sm-8">
                                    ${d.numero ? `<a href="tel:${d.numero}">${d.numero}</a>` : 'N/A'}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-car me-2"></i>
                                Dados do Veículo
                            </h6>
                        </div>
                        <div class="card-body">
                            <dl class="row">
                                <dt class="col-sm-3">Veículo:</dt>
                                <dd class="col-sm-9">
                                    <strong>${d.marca || 'N/A'} ${d.modelo || 'N/A'} ${d.ano || 'N/A'}</strong>
                                </dd>
                                
                                <dt class="col-sm-3">Cor:</dt>
                                <dd class="col-sm-9">${d.cor || 'N/A'}</dd>
                                
                                <dt class="col-sm-3">Combustível:</dt>
                                <dd class="col-sm-9">${d.combustivel || 'N/A'}</dd>
                                
                                <dt class="col-sm-3">Placa:</dt>
                                <dd class="col-sm-9"><code>${d.placa || 'N/A'}</code></dd>
                            </dl>
                        </div>
                    </div>
                    
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>
                                Valores Financeiros
                            </h6>
                        </div>
                        <div class="card-body">
                            <dl class="row">
                                <dt class="col-sm-4">Valor Compra:</dt>
                                <dd class="col-sm-8">
                                    <strong>R$ ${valorCompra.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</strong>
                                </dd>
                                
                            </dl>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-image me-2"></i>
                                Foto do Veículo
                            </h6>
                        </div>
                        <div class="card-body text-center">
                            ${d.foto ? `
                                <img src="${d.foto}" 
                                     class="img-fluid rounded shadow-sm" 
                                     alt="Foto do veículo"
                                     style="max-height: 200px; cursor: pointer;"
                                     onclick="window.open('${d.foto}', '_blank')">
                                <small class="text-muted d-block mt-2">Clique para ampliar</small>
                            ` : `
                                <div class="text-muted">
                                    <i class="fas fa-image fa-3x mb-2"></i>
                                    <p class="mb-0">Nenhuma foto disponível</p>
                                </div>
                            `}
                        </div>
                    </div>
                </div>
            </div>
        `;

    } catch (error) {
        console.error('Erro ao carregar detalhes da venda:', error);
        
        let errorMessage = 'Erro ao carregar os detalhes da venda.';
        if (error.message.includes('Failed to fetch')) {
            errorMessage = 'Erro de conexão. Verifique sua internet.';
        } else if (error.message.includes('404')) {
            errorMessage = 'Venda não encontrada.';
        } else if (error.message) {
            errorMessage = error.message;
        }
        
        document.getElementById('modalDetalhesConteudo').innerHTML = `
            <div class="text-center py-4">
                <div class="text-danger">
                    <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                    <p class="mb-0">${errorMessage}</p>
                    <button class="btn btn-sm btn-outline-primary mt-3" onclick="detalharVenda(${id})">
                        <i class="fas fa-redo me-1"></i>
                        Tentar novamente
                    </button>
                </div>
            </div>
        `;
    }
}

// Funções auxiliares para notificações
function showSuccess(title, text = '') {
    Swal.fire({
        icon: 'success',
        title: title,
        text: text,
        timer: 3000,
        showConfirmButton: false
    });
}

function showError(title, text = '') {
    Swal.fire({
        icon: 'error',
        title: title,
        text: text,
        confirmButtonText: 'Entendi'
    });
}

function showWarning(text) {
    Swal.fire({
        icon: 'warning',
        title: 'Atenção',
        text: text,
        confirmButtonText: 'OK'
    });
}

function showToast(type, message) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    Toast.fire({
        icon: type,
        title: message
    });
}

// Adicionar estilos CSS para animações
const style = document.createElement('style');
style.textContent = `
    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .btn-outline-purple {
        color: #7c3aed;
        border-color: #7c3aed;
    }
    
    .btn-outline-purple:hover {
        background-color: #7c3aed;
        border-color: #7c3aed;
        color: white;
    }
    
    .export-option {
        transition: all 0.3s ease;
    }
    
    .export-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
`;
document.head.appendChild(style);

function atualizarCardsComDados(dados) {
    const estatisticas = dados.estatisticas;
    
    // Atualizar cards principais
    const cards = document.querySelectorAll('.stats-card');
    cards.forEach(card => {
        try {
            const title = card.querySelector('h6')?.innerText?.trim();
            const valueElement = card.querySelector('h3');
            const percentElement = card.querySelector('small');

            if (!title || !valueElement) return;

            switch (title) {
                case 'Total de Vendas':
                    valueElement.innerText = estatisticas.total_vendas ?? 'N/A';
                    break;
                case 'Receita Total':
                    valueElement.innerText = estatisticas.receita_total ? formatCurrencyBR(estatisticas.receita_total) : 'R$ N/A';
                    break;
                case 'Lucro Bruto':
                    valueElement.innerText = estatisticas.lucro_bruto ? formatCurrencyBR(estatisticas.lucro_bruto) : 'R$ N/A';
                    break;
                case 'Ticket Médio':
                    valueElement.innerText = estatisticas.ticket_medio ? formatCurrencyBR(estatisticas.ticket_medio) : 'R$ N/A';
                    break;
            }
        } catch (error) {
            console.error(`Erro ao atualizar card ${title}:`, error);
        }
    });

    // Atualizar cards de Análise Financeira
    document.querySelectorAll('.financial-card').forEach(card => {
        try {
            const title = card.querySelector('h6')?.innerText?.trim();
            const valueElement = card.querySelector('h4');
            const percentElement = card.querySelector('small');

            if (!title || !valueElement) return;

            switch (title) {
                case 'Receita Bruta':
                    valueElement.innerText = formatCurrencyBR(estatisticas.receita_total ?? 0);
                    break;
                case 'Lucro Líquido':
                    valueElement.innerText = formatCurrencyBR(estatisticas.lucro_liquido ?? 0);
                    break;
                case 'Custos Totais':
                    valueElement.innerText = formatCurrencyBR(estatisticas.custos_totais ?? 0);
                    break;
                case 'Margem de Lucro':
                    valueElement.innerText = `${estatisticas.margem_lucro ?? 'N/A'}%`;
                    break;
            }
        } catch (error) {
            console.error(`Erro ao atualizar financial card ${title}:`, error);
        }
    });
}

// Função para formatar moeda brasileira
function formatCurrencyBR(value) {
    if (value === null || value === undefined || isNaN(value)) {
        return 'R$ 0,00';
    }
    
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(value);
}

async function atualizarGraficosComDados(dados) {
    // Atualizar gráfico de vendas por período
    if (dados.graficos && dados.graficos.length > 0) {
        const ctx = document.getElementById('vendasChart');
        if (ctx && window.vendasChart) {
            const labels = dados.graficos.map(item => {
                const data = new Date(item.data);
                return data.toLocaleDateString('pt-BR');
            });
            const vendas = dados.graficos.map(item => item.vendas_dia);
            const receitas = dados.graficos.map(item => item.receita_dia);
            
            window.vendasChart.data.labels = labels;
            window.vendasChart.data.datasets[0].data = vendas;
            window.vendasChart.data.datasets[1].data = receitas;
            window.vendasChart.update();
        }
    }
    
    // Atualizar gráfico de vendedores
    if (dados.vendedores && dados.vendedores.length > 0) {
        const ctx = document.getElementById('vendedoresChart');
        if (ctx && window.vendedoresChart) {
            const labels = dados.vendedores.map(item => item.vendedor);
            const vendas = dados.vendedores.map(item => item.vendas);
            
            window.vendedoresChart.data.labels = labels;
            window.vendedoresChart.data.datasets[0].data = vendas;
            window.vendedoresChart.update();
        }
    }
    
    // Atualizar gráfico de categorias
    if (dados.categorias && dados.categorias.length > 0) {
        const ctx = document.getElementById('categoriasChart');
        if (ctx && window.categoriasChart) {
            const labels = dados.categorias.map(item => item.categoria);
            const vendas = dados.categorias.map(item => item.vendas);
            
            window.categoriasChart.data.labels = labels;
            window.categoriasChart.data.datasets[0].data = vendas;
            window.categoriasChart.update();
        }
    }
}

async function carregarTabelaVendasComFiltros(filtros) {
    try {
        const response = await fetch('https://mygestorexample.codesky.com.br/back/administrador/relatorios/get_vendas_filtradas.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(filtros)
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (data.success) {
            atualizarTabelaVendas(data.vendas);
        } else {
            throw new Error(data.message || 'Erro ao carregar vendas filtradas');
        }

    } catch (error) {
        console.error('Erro ao carregar tabela de vendas com filtros:', error);
        throw error;
    }
}



