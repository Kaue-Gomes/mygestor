// Estoque JavaScript - Versão Completa com Modais Funcionais

let isLoading = false;
let retryCount = 0;
const maxRetries = 3;
let graficosInicializados = false;
let veiculosOriginais = [];
let filtroAtual = 'todos';
let veiculoEditando = null;

// URLs corretas para os endpoints (seguindo o padrão)
const API_BASE_URL = 'https://mygestorexample.codesky.com.br';
const ESTOQUE_ENDPOINTS = {
    getData: '/back/boss/estoque/get_estoque_data.php',
    deleteVeiculo: '/back/boss/estoque/delete_veiculo.php',
    saveVeiculo: '/back/boss/estoque/save_veiculo.php',
    getDetalhes: '/back/boss/estoque/get_veiculo_detalhes.php'
};

document.addEventListener('DOMContentLoaded', function() {
    
    // Inicializar toggle mobile
    inicializarToggleMobile();
    
    // Inicializar filtros dinâmicos
    inicializarFiltros();
    
    // Inicializar modais
    inicializarModais();
    
    // Aguardar um pouco antes de carregar para evitar conflitos
    setTimeout(() => {
        if (!isLoading) {
            carregarDadosEstoque();
        }
    }, 500);
});

// Inicializar toggle mobile
function inicializarToggleMobile() {
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    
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
}

// Inicializar filtros dinâmicos
function inicializarFiltros() {
    const filterDropdown = document.getElementById('filterDropdown');
    const filterItems = document.querySelectorAll('[data-filter]');
    
    if (filterDropdown) {
        // Atualizar texto do dropdown
        filterDropdown.innerHTML = '<i class="fas fa-filter me-1"></i> Filtros';
    }
    
    // Adicionar eventos aos filtros
    filterItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const filtro = this.getAttribute('data-filter');
            aplicarFiltro(filtro);
            
            // Atualizar texto do dropdown
            if (filterDropdown) {
                const texto = this.textContent.trim();
                filterDropdown.innerHTML = `<i class="fas fa-filter me-1"></i> ${texto}`;
            }
        });
    });
}

// Inicializar modais
function inicializarModais() {
    // Botão para adicionar veículo
    const btnAdicionarVeiculo = document.getElementById('btnAdicionarVeiculo');
    if (btnAdicionarVeiculo) {
        btnAdicionarVeiculo.addEventListener('click', function() {
            abrirModalVeiculo();
        });
    }
    
    // Botão para filtros avançados
    const btnFiltrosAvancados = document.getElementById('btnFiltrosAvancados');
    if (btnFiltrosAvancados) {
        btnFiltrosAvancados.addEventListener('click', function() {
            toggleFiltrosAvancados();
        });
    }
    
    // Botão para aplicar filtros avançados
    const btnAplicarFiltros = document.getElementById('btnAplicarFiltros');
    if (btnAplicarFiltros) {
        btnAplicarFiltros.addEventListener('click', function() {
            aplicarFiltrosAvancados();
        });
    }
    
    // Botão para limpar filtros avançados
    const btnLimparFiltros = document.getElementById('btnLimparFiltros');
    if (btnLimparFiltros) {
        btnLimparFiltros.addEventListener('click', function() {
            limparFiltrosAvancados();
        });
    }
    
    // Campo de pesquisa manual
    const pesquisaVeiculo = document.getElementById('pesquisaVeiculo');
    if (pesquisaVeiculo) {
        pesquisaVeiculo.addEventListener('input', function() {
            pesquisarVeiculo(this.value);
        });
        
        // Pesquisa ao pressionar Enter
        pesquisaVeiculo.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                pesquisarVeiculo(this.value);
            }
        });
    }
    
    // Botão de pesquisa
    const btnPesquisar = document.getElementById('btnPesquisar');
    if (btnPesquisar) {
        btnPesquisar.addEventListener('click', function() {
            const valor = document.getElementById('pesquisaVeiculo').value;
            pesquisarVeiculo(valor);
        });
    }
    
    // Botão para salvar veículo
    const btnSalvarVeiculo = document.getElementById('btnSalvarVeiculo');
    if (btnSalvarVeiculo) {
        btnSalvarVeiculo.addEventListener('click', function() {
            salvarVeiculo();
        });
    }
    
    // Carregar opções dos filtros avançados
    carregarOpcoesFiltrosAvancados();
}

// Aplicar filtro
function aplicarFiltro(filtro) {
    
    filtroAtual = filtro;
    
    if (!veiculosOriginais || veiculosOriginais.length === 0) {
        return;
    }
    
    let veiculosFiltrados = [];
    
    switch (filtro) {
        case 'todos':
            veiculosFiltrados = veiculosOriginais;
            break;
        case 'carros':
            veiculosFiltrados = veiculosOriginais.filter(v => v.tipo === 'carro');
            break;
        case 'motos':
            veiculosFiltrados = veiculosOriginais.filter(v => v.tipo === 'moto');
            break;
        case 'vendidos':
            veiculosFiltrados = veiculosOriginais.filter(v => v.status === 'VENDIDO');
            break;
        case 'disponiveis':
            veiculosFiltrados = veiculosOriginais.filter(v => v.status === 'NAO VENDIDO');
            break;
        default:
            veiculosFiltrados = veiculosOriginais;
    }
    
    carregarTabelaEstoque(veiculosFiltrados);
    atualizarEstatisticasFiltradas(veiculosFiltrados);
}

// Atualizar estatísticas baseadas no filtro
function atualizarEstatisticasFiltradas(veiculos) {
    const totalEl = document.getElementById('totalVeiculos');
    const disponiveisEl = document.getElementById('disponiveis');
    const vendidosEl = document.getElementById('vendidos');
    const valorTotalEl = document.getElementById('valorTotal');

    const total = veiculos.length;
    const disponiveis = veiculos.filter(v => v.status === 'NAO VENDIDO').length;
    const vendidos = veiculos.filter(v => v.status === 'VENDIDO').length;
    const valorTotal = veiculos.reduce((sum, v) => sum + (parseFloat(v.valor_compra) || 0), 0);

    if (totalEl) totalEl.textContent = total;
    if (disponiveisEl) disponiveisEl.textContent = disponiveis;
    if (vendidosEl) vendidosEl.textContent = vendidos;
    if (valorTotalEl) valorTotalEl.textContent = formatarMoeda(valorTotal);
}

// Função para carregar dados do estoque
function carregarDadosEstoque() {
    if (isLoading) {
        return;
    }
    
    isLoading = true;
    
    // Usar o endpoint correto seguindo o padrão
    fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.getData)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            isLoading = false;
            retryCount = 0;
            
            if (data.success) {
                // Armazenar veículos originais para filtros
                veiculosOriginais = data.veiculos || [];
                
                atualizarEstatisticas(data);
                aplicarFiltro(filtroAtual); // Aplicar filtro atual
                
                // Carregar opções de filtros avançados
                carregarOpcoesFiltrosAvancados();
                
                // Inicializar gráficos apenas uma vez e depois atualizar
                if (!graficosInicializados) {
                    inicializarGraficos();
                    graficosInicializados = true;
                }
                atualizarGraficos(data);
            } else {
                mostrarMensagem('Erro ao carregar dados: ' + data.message, 'error');
            }
        })
        .catch(error => {
            isLoading = false;
            
            if (retryCount < maxRetries) {
                retryCount++;
                setTimeout(carregarDadosEstoque, 2000);
            } else {
                mostrarMensagem('Erro ao carregar dados após ' + maxRetries + ' tentativas', 'error');
                retryCount = 0;
            }
        });
}

// Atualizar estatísticas
function atualizarEstatisticas(data) {
    const totalEl = document.getElementById('totalVeiculos');
    const disponiveisEl = document.getElementById('disponiveis');
    const vendidosEl = document.getElementById('vendidos');
    const valorTotalEl = document.getElementById('valorTotal');

    if (totalEl) totalEl.textContent = data.total || 0;
    if (disponiveisEl) disponiveisEl.textContent = data.disponiveis || 0;
    if (vendidosEl) vendidosEl.textContent = data.vendidos || 0;
    if (valorTotalEl) valorTotalEl.textContent = formatarMoeda(data.valorTotal || 0);
}

// Carregar tabela de estoque com imagens corrigidas
function carregarTabelaEstoque(veiculos) {
    const tbody = document.getElementById('estoqueTable');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (!veiculos || veiculos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted">Nenhum veículo encontrado</td></tr>';
        return;
    }

    veiculos.forEach(veiculo => {
        const row = document.createElement('tr');
        
        // Carregar imagem exatamente como está salva no banco de dados
        let imagemUrl = '';
        if (veiculo.foto && veiculo.foto.trim() !== '') {
            imagemUrl = veiculo.foto;
        } else {
            // Imagem padrão apenas se não houver foto no banco
            imagemUrl = `${API_BASE_URL}/assets/img/default-vehicle.jpg`;
        }
        
        row.innerHTML = `
            <td>
                <div class="d-flex align-items-center">
                    <img src="${imagemUrl}" 
                         alt="${veiculo.marca} ${veiculo.modelo}" 
                         class="rounded me-2" 
                         style="width: 40px; height: 40px; object-fit: cover;"
                         onerror="this.src='${API_BASE_URL}/assets/img/default-vehicle.jpg'">
                    <div>
                        <div class="fw-semibold">${veiculo.marca} ${veiculo.modelo}</div>
                        <small class="text-muted">${veiculo.placa || 'Sem placa'}</small>
                    </div>
                </div>
            </td>
            <td>${veiculo.marca} ${veiculo.modelo}</td>
            <td>${veiculo.ano || 'N/A'}</td>
            <td>${formatarKM(veiculo.km)}</td>
            <td>${formatarMoeda(veiculo.valor_compra)}</td>
            <td>${formatarMoeda(veiculo.valor_venda)}</td>
            <td>
                <span class="status-badge ${veiculo.status === 'NAO VENDIDO' ? 'status-disponivel' : 'status-vendido'}">
                    ${veiculo.status === 'NAO VENDIDO' ? 'Disponível' : 'Vendido'}
                </span>
            </td>
            <td>${calcularTempoEstoque(veiculo.data_cadastro)}</td>
            <td>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-action btn-primary me-1" 
                            onclick="verDetalhesVeiculo(${veiculo.id})" 
                            title="Ver detalhes">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="btn btn-action btn-warning me-1" 
                            onclick="editarVeiculo(${veiculo.id})" 
                            title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-action btn-danger" 
                            onclick="excluirVeiculo(${veiculo.id})" 
                            title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Inicializar gráficos (apenas uma vez)
function inicializarGraficos() {
    
    // Verificar se Chart.js está disponível
    if (typeof Chart === 'undefined') {
        return;
    }

    // Gráfico de distribuição por tipo
    const ctxTipo = document.getElementById('tipoVeiculosChart');
    if (ctxTipo) {
        const context = ctxTipo.getContext('2d');
        window.tipoVeiculosChart = new Chart(context, {
            type: 'doughnut',
            data: {
                labels: ['Carros', 'Motos'],
                datasets: [{
                    data: [0, 0],
                    backgroundColor: ['#3b82f6', '#10b981'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Gráfico de valor por marca
    const ctxMarca = document.getElementById('valorMarcaChart');
    if (ctxMarca) {
        const context = ctxMarca.getContext('2d');
        window.valorMarcaChart = new Chart(context, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Valor Total',
                    data: [],
                    backgroundColor: '#3b82f6',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'R$ ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
}

// Atualizar gráficos (apenas dados, não recriar)
function atualizarGraficos(data) {
    
    if (window.tipoVeiculosChart && data.distribuicaoTipo) {
        window.tipoVeiculosChart.data.datasets[0].data = [
            data.distribuicaoTipo.carros || 0,
            data.distribuicaoTipo.motos || 0
        ];
        window.tipoVeiculosChart.update('none'); // Atualizar sem animação
    }

    if (window.valorMarcaChart && data.valorPorMarca) {
        window.valorMarcaChart.data.labels = data.valorPorMarca.labels || [];
        window.valorMarcaChart.data.datasets[0].data = data.valorPorMarca.data || [];
        window.valorMarcaChart.update('none'); // Atualizar sem animação
    }
}

// Funções auxiliares
function formatarMoeda(valor) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(valor);
}

function formatarKM(km) {
    if (!km || km === 0) return 'N/A';
    return new Intl.NumberFormat('pt-BR').format(km) + ' km';
}

function calcularTempoEstoque(dataCadastro) {
    if (!dataCadastro || dataCadastro === '0000-00-00') return 'N/A';
    
    const data = new Date(dataCadastro);
    const hoje = new Date();
    const diffTime = Math.abs(hoje - data);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays + ' dias';
}

function mostrarMensagem(mensagem, tipo) {
    if (typeof Swal !== 'undefined') {
        // Usar SweetAlert se disponível
        Swal.fire({
            title: tipo === 'success' ? 'Sucesso!' : tipo === 'error' ? 'Erro!' : 'Aviso',
            text: mensagem,
            icon: tipo,
            confirmButtonColor: tipo === 'success' ? '#28a745' : tipo === 'error' ? '#dc3545' : '#007bff'
        });
    } else {
        // Fallback para alert simples
        alert(mensagem);
    }
}

// Funções para modais
function abrirModalVeiculo(veiculo = null) {
    const modal = new bootstrap.Modal(document.getElementById('modalVeiculo'));
    const modalTitle = document.getElementById('modalVeiculoTitle');
    const form = document.getElementById('formVeiculo');
    
    if (veiculo) {
        // Modo edição
        modalTitle.textContent = 'Editar Veículo';
        preencherFormularioVeiculo(veiculo);
        veiculoEditando = veiculo;
    } else {
        // Modo adição
        modalTitle.textContent = 'Adicionar Novo Veículo';
        limparFormularioVeiculo();
        veiculoEditando = null;
    }
    
    modal.show();
}

function preencherFormularioVeiculo(veiculo) {
    document.getElementById('marca').value = veiculo.marca || '';
    document.getElementById('modelo').value = veiculo.modelo || '';
    document.getElementById('tipo').value = veiculo.tipo || '';
    document.getElementById('ano').value = veiculo.ano || '';
    document.getElementById('cor').value = veiculo.cor || '';
    document.getElementById('km').value = veiculo.km || '';
    document.getElementById('combustivel').value = veiculo.combustivel || '';
    document.getElementById('valorCompra').value = veiculo.valor_compra || '';
    document.getElementById('valorVenda').value = veiculo.valor_venda || '';
    document.getElementById('placa').value = veiculo.placa || '';
    document.getElementById('categoria').value = veiculo.categoria || '';
    document.getElementById('comentario').value = veiculo.comentario || '';
}

function limparFormularioVeiculo() {
    document.getElementById('formVeiculo').reset();
}

function salvarVeiculo() {
    const form = document.getElementById('formVeiculo');
    if (!form) {
        mostrarMensagem('Erro: Formulário não encontrado', 'error');
        return;
    }
    
    const formData = new FormData(form);
    
    // Adicionar dados do veículo
    const dadosVeiculo = {
        marca: formData.get('marca'),
        modelo: formData.get('modelo'),
        tipo: formData.get('tipo'),
        ano: formData.get('ano'),
        cor: formData.get('cor'),
        km: formData.get('km'),
        combustivel: formData.get('combustivel'),
        valor_compra: formData.get('valorCompra'),
        valor_venda: formData.get('valorVenda'),
        placa: formData.get('placa'),
        categoria: formData.get('categoria'),
        comentario: formData.get('comentario'),
        status: 'NAO VENDIDO'
    };
    
    // Se estiver editando, adicionar ID
    if (veiculoEditando) {
        dadosVeiculo.id = veiculoEditando.id;
    }
    
    fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.saveVeiculo, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(dadosVeiculo)
    })
    .then(response => {
        return response.json();
    })
    .then(data => {
        if (data.success) {
            mostrarMensagem('Veículo salvo com sucesso!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalVeiculo')).hide();
            carregarDadosEstoque(); // Recarregar dados
        } else {
            mostrarMensagem('Erro ao salvar veículo: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Erro na requisição:', error);
        mostrarMensagem('Erro ao salvar veículo', 'error');
    });
}

function abrirModalFiltrosAvancados() {
    const modal = new bootstrap.Modal(document.getElementById('modalFiltrosAvancados'));
    modal.show();
}

// Funções para ações dos veículos
function verDetalhesVeiculo(id) {
    
    fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.getDetalhes + '?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                abrirModalDetalhes(data.veiculo);
            } else {
                mostrarMensagem('Erro ao buscar detalhes: ' + data.message, 'error');
            }
        })
        .catch(error => {
            mostrarMensagem('Erro ao buscar detalhes do veículo', 'error');
        });
}

function abrirModalDetalhes(veiculo) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetalhesVeiculo'));
    const modalContent = document.getElementById('modalVeiculoContent');
    
    // Carregar imagem exatamente como está salva no banco de dados
    let imagemUrl = '';
    if (veiculo.foto && veiculo.foto.trim() !== '') {
        imagemUrl = veiculo.foto;
    } else {
        // Imagem padrão apenas se não houver foto no banco
        imagemUrl = `${API_BASE_URL}/assets/img/default-vehicle.jpg`;
    }
    
    modalContent.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <img src="${imagemUrl}" class="img-fluid rounded" alt="${veiculo.marca} ${veiculo.modelo}" 
                     onerror="this.src='${API_BASE_URL}/assets/img/default-vehicle.jpg'">
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold">Informações do Veículo</h6>
                <div class="mb-3">
                    <strong>Marca/Modelo:</strong> ${veiculo.marca} ${veiculo.modelo}
                </div>
                <div class="mb-3">
                    <strong>Tipo:</strong> ${veiculo.tipo || 'N/A'}
                </div>
                <div class="mb-3">
                    <strong>Ano:</strong> ${veiculo.ano || 'N/A'}
                </div>
                <div class="mb-3">
                    <strong>Cor:</strong> ${veiculo.cor || 'N/A'}
                </div>
                <div class="mb-3">
                    <strong>KM:</strong> ${formatarKM(veiculo.km)}
                </div>
                <div class="mb-3">
                    <strong>Combustível:</strong> ${veiculo.combustivel || 'N/A'}
                </div>
                <div class="mb-3">
                    <strong>Placa:</strong> ${veiculo.placa || 'N/A'}
                </div>
                <div class="mb-3">
                    <strong>Valor de Compra:</strong> ${formatarMoeda(veiculo.valor_compra)}
                </div>
                <div class="mb-3">
                    <strong>Valor de Venda:</strong> ${formatarMoeda(veiculo.valor_venda)}
                </div>
                <div class="mb-3">
                    <strong>Status:</strong> 
                    <span class="status-badge ${veiculo.status === 'NAO VENDIDO' ? 'status-disponivel' : 'status-vendido'}">
                        ${veiculo.status === 'NAO VENDIDO' ? 'Disponível' : 'Vendido'}
                    </span>
                </div>
                <div class="mb-3">
                    <strong>Comentários:</strong> ${veiculo.comentario || 'Nenhum comentário'}
                </div>
            </div>
        </div>
    `;
    
    // Armazenar veículo para edição
    window.veiculoAtual = veiculo;
    
    modal.show();
}

function editarVeiculo(id) {
    
    fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.getDetalhes + '?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                abrirModalVeiculo(data.veiculo);
            } else {
                mostrarMensagem('Erro ao buscar dados do veículo: ' + data.message, 'error');
            }
        })
        .catch(error => {
            mostrarMensagem('Erro ao buscar dados do veículo', 'error');
        });
}

function editarVeiculoDoModal() {
    if (window.veiculoAtual) {
        abrirModalVeiculo(window.veiculoAtual);
        bootstrap.Modal.getInstance(document.getElementById('modalDetalhesVeiculo')).hide();
    }
}

function excluirVeiculo(id) {
    
    if (confirm('Tem certeza que deseja excluir este veículo?')) {
        fetch(API_BASE_URL + ESTOQUE_ENDPOINTS.deleteVeiculo, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarMensagem('Veículo excluído com sucesso!', 'success');
                carregarDadosEstoque(); // Recarregar dados
            } else {
                mostrarMensagem('Erro ao excluir: ' + data.message, 'error');
            }
        })
        .catch(error => {
            mostrarMensagem('Erro ao excluir veículo', 'error');
        });
    }
}

// Aplicar filtros avançados
function aplicarFiltrosAvancados() {
    const form = document.getElementById('formFiltrosAvancados');
    const formData = new FormData(form);
    
    const filtros = {
        marca: formData.get('filtroMarca'),
        tipo: formData.get('filtroTipo'),
        status: formData.get('filtroStatus'),
        combustivel: formData.get('filtroCombustivel'),
        anoMin: formData.get('filtroAnoMin'),
        anoMax: formData.get('filtroAnoMax'),
        valorMin: formData.get('filtroValorMin'),
        valorMax: formData.get('filtroValorMax'),
        km: formData.get('filtroKM'),
        cor: formData.get('filtroCor')
    };
    
    if (!veiculosOriginais || veiculosOriginais.length === 0) {
        return;
    }
    
    let veiculosFiltrados = veiculosOriginais.filter(veiculo => {
        // Filtro por marca
        if (filtros.marca && veiculo.marca !== filtros.marca) return false;
        
        // Filtro por tipo
        if (filtros.tipo && veiculo.tipo !== filtros.tipo) return false;
        
        // Filtro por status
        if (filtros.status && veiculo.status !== filtros.status) return false;
        
        // Filtro por combustível
        if (filtros.combustivel && veiculo.combustivel !== filtros.combustivel) return false;
        
        // Filtro por ano
        if (filtros.anoMin && veiculo.ano < parseInt(filtros.anoMin)) return false;
        if (filtros.anoMax && veiculo.ano > parseInt(filtros.anoMax)) return false;
        
        // Filtro por valor
        if (filtros.valorMin && parseFloat(veiculo.valor_compra) < parseFloat(filtros.valorMin)) return false;
        if (filtros.valorMax && parseFloat(veiculo.valor_compra) > parseFloat(filtros.valorMax)) return false;
        
        // Filtro por quilometragem
        if (filtros.km && veiculo.km > parseInt(filtros.km)) return false;
        
        // Filtro por cor
        if (filtros.cor && !veiculo.cor.toLowerCase().includes(filtros.cor.toLowerCase())) return false;
        
        return true;
    });
    
    carregarTabelaEstoque(veiculosFiltrados);
    atualizarEstatisticasFiltradas(veiculosFiltrados);
    
    // Fechar modal
    bootstrap.Modal.getInstance(document.getElementById('modalFiltrosAvancados')).hide();
    
    // Mostrar mensagem
    mostrarMensagem(`Filtros aplicados: ${veiculosFiltrados.length} veículos encontrados`, 'success');
}

// Limpar filtros avançados
function limparFiltrosAvancados() {
    const form = document.getElementById('formFiltrosAvancados');
    form.reset();
    
    // Voltar para todos os veículos
    aplicarFiltro('todos');
    
    mostrarMensagem('Filtros limpos', 'info');
}

// Carregar opções de filtros avançados
async function carregarOpcoesFiltrosAvancados() {
    try {
        const response = await fetch(`${API_BASE_URL}/back/boss/estoque/get_filtros_opcoes.php`);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            // Preencher opções de marca
            const filtroMarca = document.getElementById('filtroMarca');
            if (filtroMarca && data.marcas) {
                filtroMarca.innerHTML = '<option value="">Todas as marcas</option>';
                data.marcas.forEach(marca => {
                    filtroMarca.innerHTML += `<option value="${marca}">${marca}</option>`;
                });
            }
            
            // Preencher opções de modelo
            const filtroModelo = document.getElementById('filtroModelo');
            if (filtroModelo && data.modelos) {
                filtroModelo.innerHTML = '<option value="">Todos os modelos</option>';
                data.modelos.forEach(modelo => {
                    filtroModelo.innerHTML += `<option value="${modelo}">${modelo}</option>`;
                });
            }
            
            // Configurar dependência entre marca e modelo
            if (filtroMarca && filtroModelo) {
                filtroMarca.addEventListener('change', function() {
                    const marcaSelecionada = this.value;
                    if (marcaSelecionada && data.modelosPorMarca && data.modelosPorMarca[marcaSelecionada]) {
                        filtroModelo.innerHTML = '<option value="">Todos os modelos</option>';
                        data.modelosPorMarca[marcaSelecionada].forEach(modelo => {
                            filtroModelo.innerHTML += `<option value="${modelo}">${modelo}</option>`;
                        });
                    } else {
                        filtroModelo.innerHTML = '<option value="">Todos os modelos</option>';
                    }
                });
            }
        }
    } catch (error) {
        console.error('Erro ao carregar opções dos filtros:', error);
    }
}

// Toggle filtros avançados
function toggleFiltrosAvancados() {
    const filtrosAvancados = document.getElementById('filtrosAvancados');
    const btnFiltrosAvancados = document.getElementById('btnFiltrosAvancados');
    
    if (filtrosAvancados) {
        const isVisible = filtrosAvancados.style.display !== 'none';
        
        if (isVisible) {
            filtrosAvancados.style.display = 'none';
            btnFiltrosAvancados.innerHTML = '<i class="fas fa-filter me-1"></i>Filtros Avançados';
        } else {
            filtrosAvancados.style.display = 'block';
            btnFiltrosAvancados.innerHTML = '<i class="fas fa-filter me-1"></i>Ocultar Filtros';
        }
    }
}

// Pesquisar veículo manualmente
function pesquisarVeiculo(termo) {
    if (!termo || termo.trim() === '') {
        // Se o campo estiver vazio, mostrar todos os veículos
        carregarTabelaEstoque(veiculosOriginais);
        return;
    }
    
    const termoLower = termo.toLowerCase().trim();
    const veiculosFiltrados = veiculosOriginais.filter(veiculo => {
        return (
            (veiculo.marca && veiculo.marca.toLowerCase().includes(termoLower)) ||
            (veiculo.modelo && veiculo.modelo.toLowerCase().includes(termoLower)) ||
            (veiculo.placa && veiculo.placa.toLowerCase().includes(termoLower)) ||
            (veiculo.cor && veiculo.cor.toLowerCase().includes(termoLower)) ||
            (veiculo.ano && veiculo.ano.toString().includes(termoLower)) ||
            (veiculo.combustivel && veiculo.combustivel.toLowerCase().includes(termoLower))
        );
    });
    
    carregarTabelaEstoque(veiculosFiltrados);
    
    // Mostrar resultado da pesquisa
    if (veiculosFiltrados.length === 0) {
        mostrarMensagem(`Nenhum veículo encontrado para "${termo}"`, 'warning');
    } else {
        mostrarMensagem(`${veiculosFiltrados.length} veículo(s) encontrado(s) para "${termo}"`, 'success');
    }
}
